<?php
namespace App\Controllers;

use App\Config\RpgDatabase;
use App\Config\RpgAssets;
use PDO;

/**
 * Controlador Principal y Motor API para Madoka Magica: Labyrinth of Kaiten RPG
 */
class RpgController {
    private PDO $db;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->db = RpgDatabase::getConnection();
    }

    /**
     * Renderiza la Interfaz Completa del Juego RPG
     */
    public function index(): void {
        $profile = $this->getOrCreateProfile();

        // Si el usuario viene con sesión iniciada desde el proyecto principal, sincronizar su rol si se solicita
        if (isset($_GET['role'])) {
            $newRole = strtolower(trim($_GET['role']));
            if (in_array($newRole, ['kyubey', 'madoka', 'homura', 'mami', 'sayaka', 'kyoko'], true)) {
                $stmt = $this->db->prepare("UPDATE rpg_profiles SET commander_role = :r WHERE profile_key = 'main_campaign'");
                $stmt->execute([':r' => $newRole]);
                $profile['commander_role'] = $newRole;
            }
        }

        $roleTheme = RpgAssets::getRoleTheme($profile['commander_role']);
        $relicsCatalog = RpgAssets::getRelicsCatalog();
        $campaignActs = RpgAssets::getCampaignActs();
        $roster = $this->buildPlayableRoster((int)$profile['squad_level']);
        $chronicles = $this->getRecentChronicles();
        $assetSlots = RpgAssets::scanSlots(RpgAssets::getAssetSlots(array_column($roster, 'id')));
        $savedState = null;
        if (!empty($profile['party_state_json'])) {
            $savedState = json_decode($profile['party_state_json'], true);
        }

        // Emblemas vectoriales (Cutie Marks) listos para incrustar en la interfaz
        $emblems = [];
        foreach (array_keys($relicsCatalog) as $key) {
            $emblems[$key] = RpgAssets::renderEmblemSvg($key, 44);
        }
        foreach ($campaignActs as $act) {
            if (!isset($emblems[$act['boss_emblem']])) {
                $emblems[$act['boss_emblem']] = RpgAssets::renderEmblemSvg($act['boss_emblem'], 44);
            }
        }

        $bootData = [
            'profile'    => [
                'level' => (int)$profile['squad_level'],
                'exp'   => (int)$profile['squad_exp'],
                'kp'    => (int)$profile['karmic_shards'],
                'seeds' => (int)$profile['grief_seeds'],
                'loop'  => (int)$profile['timeline_loop'],
                'act'   => (int)$profile['current_act'],
                'role'  => $profile['commander_role'],
            ],
            'saved'      => $savedState,
            'roster'     => $roster,
            'relics'     => $relicsCatalog,
            'acts'       => array_values($campaignActs),
            'slots'      => $assetSlots,
            'emblems'    => $emblems,
            'chronicles' => $chronicles,
            'theme'      => $roleTheme,
        ];

        require dirname(__DIR__) . '/views/rpg_main.php';
    }

    /**
     * Endpoint JSON para guardar combates, subir de nivel, usar Grief Seeds o pactar con Kyubey
     */
    public function api(): void {
        header('Content-Type: application/json; charset=utf-8');
        $raw = file_get_contents('php://input');
        $input = json_decode($raw ?: '{}', true) ?: $_POST;
        $op = $_GET['op'] ?? ($input['op'] ?? '');

        $profile = $this->getOrCreateProfile();

        switch ($op) {
            case 'assets':
                $roster = $this->buildPlayableRoster((int)$profile['squad_level']);
                echo json_encode(['ok' => true, 'slots' => RpgAssets::scanSlots(RpgAssets::getAssetSlots(array_column($roster, 'id')))]);
                return;

            case 'upload_asset':
            case 'delete_asset':
                $this->handleAssetOperation($op, $input, (int)$profile['squad_level']);
                return;

            case 'save':
                $st = is_array($input['state'] ?? null) ? $input['state'] : [];
                $level = max(1, min(99, (int)($st['level'] ?? $profile['squad_level'])));
                $exp   = max(0, (int)($st['exp'] ?? 0));
                $kp    = max(0, (int)($st['kp'] ?? $profile['karmic_shards']));
                $seeds = max(0, (int)($st['items']['seed'] ?? $profile['grief_seeds']));
                $loop  = max(1, (int)($st['loop'] ?? $profile['timeline_loop']));
                $act   = max(1, min(5, (int)($st['act'] ?? $profile['current_act'])));
                $json  = json_encode($st, JSON_UNESCAPED_UNICODE);
                if ($json === false || strlen($json) > 60000) {
                    echo json_encode(['ok' => false, 'message' => 'Datos de partida inválidos.']);
                    return;
                }
                $upd = $this->db->prepare("
                    UPDATE rpg_profiles
                    SET squad_level = :lvl, squad_exp = :exp, karmic_shards = :kp, grief_seeds = :seeds,
                        timeline_loop = :loop, current_act = :act, party_state_json = :json
                    WHERE profile_key = 'main_campaign'
                ");
                $upd->execute([':lvl' => $level, ':exp' => $exp, ':kp' => $kp, ':seeds' => $seeds, ':loop' => $loop, ':act' => $act, ':json' => $json]);
                echo json_encode(['ok' => true, 'message' => 'Partida guardada en el Punto de Guardado.']);
                return;

            case 'new_game':
                $this->db->exec("
                    UPDATE rpg_profiles
                    SET squad_level = 5, squad_exp = 0, karmic_shards = 800, grief_seeds = 3,
                        timeline_loop = 1, current_act = 1, party_state_json = NULL
                    WHERE profile_key = 'main_campaign'
                ");
                echo json_encode(['ok' => true]);
                return;

            case 'switch_role':
                $role = strtolower(trim($input['role'] ?? 'madoka'));
                if (!in_array($role, ['kyubey', 'madoka', 'homura', 'mami', 'sayaka', 'kyoko'], true)) {
                    $role = 'madoka';
                }
                $stmt = $this->db->prepare("UPDATE rpg_profiles SET commander_role = :r WHERE profile_key = 'main_campaign'");
                $stmt->execute([':r' => $role]);
                $theme = RpgAssets::getRoleTheme($role);
                echo json_encode(['ok' => true, 'role' => $role, 'theme' => $theme]);
                return;

            case 'victory':
                $actNum = max(1, min(5, (int)($input['act'] ?? 1)));
                $actName = trim($input['act_name'] ?? 'Barrera del Laberinto');
                $witchName = trim($input['witch_name'] ?? 'Bruja del Laberinto');
                $turns = max(1, (int)($input['turns'] ?? 3));
                $mvp = trim($input['mvp'] ?? 'Madoka Kaname');
                $rewardKp = max(100, (int)($input['reward_kp'] ?? 650));

                $nextAct = max((int)$profile['current_act'], min(5, $actNum + 1));
                $upd = $this->db->prepare("UPDATE rpg_profiles SET current_act = :act WHERE profile_key = 'main_campaign'");
                $upd->execute([':act' => $nextAct]);

                $ins = $this->db->prepare("
                    INSERT INTO rpg_chronicles (act_name, witch_defeated, turns_taken, commander_role, mvp_puella, reward_kp)
                    VALUES (:act, :witch, :turns, :role, :mvp, :kp)
                ");
                $ins->execute([
                    ':act'   => $actName,
                    ':witch' => $witchName,
                    ':turns' => $turns,
                    ':role'  => $profile['commander_role'],
                    ':mvp'   => $mvp,
                    ':kp'    => $rewardKp
                ]);

                echo json_encode(['ok' => true, 'current_act' => $nextAct]);
                return;

            default:
                echo json_encode(['ok' => true, 'profile' => $profile]);
                return;
        }
    }

    /**
     * Sube / elimina archivos de assets personalizados dentro de assets/custom/<categoria>/<slot>.<ext>
     */
    private function handleAssetOperation(string $op, array $input, int $level): void {
        $roster = $this->buildPlayableRoster($level);
        $slots = RpgAssets::getAssetSlots(array_column($roster, 'id'));
        $slotId = preg_replace('/[^a-z0-9_]/i', '', (string)($_POST['slot'] ?? ($input['slot'] ?? '')));
        $slot = null;
        foreach ($slots as $s) {
            if ($s['id'] === $slotId) {
                $slot = $s;
                break;
            }
        }
        if (!$slot) {
            echo json_encode(['ok' => false, 'message' => 'Ranura de asset desconocida.']);
            return;
        }

        $dir = RpgAssets::customDir($slot['category']);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $allowed = RpgAssets::allowedExtensions($slot['category']);

        // Limpia versiones previas del mismo slot
        $clear = function () use ($dir, $slot, $allowed): void {
            foreach ($allowed as $ext) {
                $f = $dir . '/' . $slot['id'] . '.' . $ext;
                if (is_file($f)) {
                    @unlink($f);
                }
            }
        };

        if ($op === 'delete_asset') {
            $clear();
            echo json_encode(['ok' => true, 'message' => 'Asset restablecido al valor por defecto.']);
            return;
        }

        if (empty($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['ok' => false, 'message' => 'No se recibió ningún archivo válido (revisa upload_max_filesize en php.ini).']);
            return;
        }
        $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed, true)) {
            echo json_encode(['ok' => false, 'message' => 'Formato no permitido. Usa: ' . implode(', ', $allowed)]);
            return;
        }
        $maxBytes = $slot['category'] === 'audio' ? 30 * 1024 * 1024 : 10 * 1024 * 1024;
        if ($_FILES['file']['size'] > $maxBytes) {
            echo json_encode(['ok' => false, 'message' => 'El archivo supera el tamaño máximo permitido.']);
            return;
        }
        $clear();
        $target = $dir . '/' . $slot['id'] . '.' . $ext;
        if (!move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
            echo json_encode(['ok' => false, 'message' => 'No se pudo escribir el archivo en assets/custom.']);
            return;
        }
        echo json_encode([
            'ok'      => true,
            'message' => 'Asset cargado correctamente.',
            'custom'  => 'assets/custom/' . $slot['category'] . '/' . $slot['id'] . '.' . $ext . '?v=' . time()
        ]);
    }

    private function getOrCreateProfile(): array {
        $stmt = $this->db->query("SELECT * FROM rpg_profiles WHERE profile_key = 'main_campaign' LIMIT 1");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            $this->db->exec("
                INSERT INTO rpg_profiles (profile_key, commander_role, squad_level, karmic_shards, grief_seeds, timeline_loop, current_act)
                VALUES ('main_campaign', 'madoka', 5, 2400, 5, 1, 1)
            ");
            $stmt = $this->db->query("SELECT * FROM rpg_profiles WHERE profile_key = 'main_campaign' LIMIT 1");
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return $row;
    }

    /**
     * Construye el plantel de Chicas Mágicas jugables combinando los datos de la tabla `characters`
     * con sus estadísticas y habilidades RPG.
     */
    private function buildPlayableRoster(int $squadLevel): array {
        $lvlBonusHp = $squadLevel * 65;
        $lvlBonusAtk = $squadLevel * 14;

        $presets = [
            'madoka' => [
                'id'           => 'madoka',
                'name'         => 'Madoka Kaname',
                'title'        => 'Luz de la Ley de los Ciclos',
                'element'      => 'Luz Rosada',
                'color'        => '#ff6bb5',
                'avatar'       => '../madoka_magica/assets/img/madoka.svg',
                'emblem'       => 'angel_halo',
                'relic_name'   => '#02 Alas de la Ley',
                'max_hp'       => 980 + $lvlBonusHp,
                'max_mp'       => 100,
                'atk'          => 145 + $lvlBonusAtk,
                'def'          => 92,
                'corruption'   => 10,
                'skill_name'   => 'Pluvia Magica',
                'skill_desc'   => 'Lluvia de flechas estelares que daña a la Bruja y cura +25% HP al escuadrón.',
                'doppel_name'  => 'Flecha de la Ley de los Ciclos',
                'doppel_desc'  => 'Purifica -25% de Impureza grupal e inflige daño masivo de luz sagrada.'
            ],
            'homura' => [
                'id'           => 'homura',
                'name'         => 'Homura Akemi',
                'title'        => 'Viajera del Escudo Temporal',
                'element'      => 'Tiempo / Sombra',
                'color'        => '#c084fc',
                'avatar'       => '../madoka_magica/assets/img/homura.svg',
                'emblem'       => 'celestial_hourglass',
                'relic_name'   => '#19 Reloj Astral',
                'max_hp'       => 920 + $lvlBonusHp,
                'max_mp'       => 100,
                'atk'          => 168 + $lvlBonusAtk,
                'def'          => 86,
                'corruption'   => 32,
                'skill_name'   => 'Chrono Barrage',
                'skill_desc'   => 'Detiene el tiempo por 1 turno y descarga una salva de misiles sobre la Bruja.',
                'doppel_name'  => 'Reescritura de Akuma Homura',
                'doppel_desc'  => 'Desata las alas del Jardín de Plata para causar daño abisal crítico.'
            ],
            'mami' => [
                'id'           => 'mami',
                'name'         => 'Mami Tomoe',
                'title'        => 'Artillera del Listón Dorado',
                'element'      => 'Oro / Fuego',
                'color'        => '#fbbf24',
                'avatar'       => '../madoka_magica/assets/img/mami.svg',
                'emblem'       => 'sweet_cake',
                'relic_name'   => '#18 Salón de Dulces',
                'max_hp'       => 940 + $lvlBonusHp,
                'max_mp'       => 100,
                'atk'          => 162 + $lvlBonusAtk,
                'def'          => 90,
                'corruption'   => 20,
                'skill_name'   => 'Tiro Finale',
                'skill_desc'   => 'Invoca un cañón dorado colosal y ata a los familiares con listones.',
                'doppel_name'  => 'Salón de Té de Candeloro',
                'doppel_desc'  => 'Bombardeo de mosquetes infinitos y escudo protector para todo el equipo.'
            ],
            'sayaka' => [
                'id'           => 'sayaka',
                'name'         => 'Sayaka Miki',
                'title'        => 'Caballera de la Melodía Azul',
                'element'      => 'Agua / Acero',
                'color'        => '#38bdf8',
                'avatar'       => '../madoka_magica/assets/img/sayaka.svg',
                'emblem'       => 'bandaid_heart',
                'relic_name'   => '#13 Corazón Vendado',
                'max_hp'       => 1120 + $lvlBonusHp,
                'max_mp'       => 100,
                'atk'          => 150 + $lvlBonusAtk,
                'def'          => 108,
                'corruption'   => 38,
                'skill_name'   => 'Fortissimo Scherzo',
                'skill_desc'   => 'Danza de sables armónicos que regenera su propio HP y protege a sus aliadas.',
                'doppel_name'  => 'Concierto de Oktavia',
                'doppel_desc'  => 'Invoca la rueda de concierto y espadas gigantes contra la barrera.'
            ],
            'kyoko' => [
                'id'           => 'kyoko',
                'name'         => 'Kyoko Sakura',
                'title'        => 'Lanza del Vitral Carmesí',
                'element'      => 'Fuego Carmesí',
                'color'        => '#f43f5e',
                'avatar'       => '../madoka_magica/assets/img/kyoko.svg',
                'emblem'       => 'cherry_jam',
                'relic_name'   => '#14 Frasco Carmesí',
                'max_hp'       => 1020 + $lvlBonusHp,
                'max_mp'       => 100,
                'atk'          => 176 + $lvlBonusAtk,
                'def'          => 88,
                'corruption'   => 24,
                'skill_name'   => 'Rosso Fantasma',
                'skill_desc'   => 'Multiplica su imagen con lanzas articuladas de fuego de alto impacto.',
                'doppel_name'  => 'Llamas de Ophelia',
                'doppel_desc'  => 'Catedral de fuego carmesí que incinera el núcleo de la Grief Seed enemiga.'
            ],
            'nagisa' => [
                'id'           => 'nagisa',
                'name'         => 'Nagisa Momoe',
                'title'        => 'Trompetista de la Ley de los Ciclos',
                'element'      => 'Dulce / Ilusión',
                'color'        => '#f59e0b',
                'avatar'       => '../madoka_magica/assets/img/nagisa.svg',
                'emblem'       => 'hypno_poison',
                'relic_name'   => '#20 Veneno Hipnótico',
                'max_hp'       => 960 + $lvlBonusHp,
                'max_mp'       => 100,
                'atk'          => 154 + $lvlBonusAtk,
                'def'          => 95,
                'corruption'   => 18,
                'skill_name'   => 'Burbujas de Trompeta',
                'skill_desc'   => 'Restaura MP a todo el escuadrón y reduce el ataque de la Bruja.',
                'doppel_name'  => 'Banquete de Charlotte',
                'doppel_desc'  => 'Mordisco colosal de Bebe que drena la vitalidad del jefe del laberinto.'
            ]
        ];

        foreach ($presets as &$p) {
            $p['base_hp'] = $p['max_hp'] - $lvlBonusHp;
            $p['base_atk'] = $p['atk'] - $lvlBonusAtk;
        }
        unset($p);

        return array_values($presets);
    }

    private function getRecentChronicles(): array {
        $stmt = $this->db->query("SELECT * FROM rpg_chronicles ORDER BY id DESC LIMIT 6");
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
}
