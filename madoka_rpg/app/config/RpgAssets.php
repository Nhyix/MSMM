<?php
namespace App\Config;

/**
 * Catálogo de Insignias (Cutie Marks), Paletas por Rol, Actos del Laberinto y SVGs del RPG
 */
class RpgAssets {

    /**
     * Paletas cromáticas según el Rol / Comandante activo
     */
    public static function getRoleTheme(string $roleKey): array {
        switch (strtolower(trim($roleKey))) {
            case 'kyubey':
                return [
                    'key'          => 'kyubey',
                    'name'         => 'Kyubey (Incubador)',
                    'title'        => 'TERMINAL DEL INCUBADOR // KYUBEY RPG',
                    'palette_desc' => 'Blanco Perlado, Rosa Pastel y Azul Celeste',
                    'swatches'     => ['#ffffff', '#ff6bb5', '#38bdf8'],
                    'emblem'       => 'lunar_phases',
                    'quote'        => '«Tus batallas entre la esperanza y la desesperación generan la energía que preserva el universo.»'
                ];
            case 'homura':
                return [
                    'key'          => 'homura',
                    'name'         => 'Homura Akemi',
                    'title'        => 'CRÓNICAS DEL ESCUDO TEMPORAL // HOMURA RPG',
                    'palette_desc' => 'Violeta Abisal, Plata Relojería y Carmesí',
                    'swatches'     => ['#9333ea', '#cbd5e1', '#e11d48'],
                    'emblem'       => 'celestial_hourglass',
                    'quote'        => '«Repetiré este combate cien veces hasta encontrar la línea temporal donde Madoka sobreviva.»'
                ];
            case 'mami':
                return [
                    'key'          => 'mami',
                    'name'         => 'Mami Tomoe',
                    'title'        => 'ORDEN DEL LISTÓN DORADO // MAMI RPG',
                    'palette_desc' => 'Ámbar Dorado, Crema Vainilla y Caramelo',
                    'swatches'     => ['#fbbf24', '#fef3c7', '#b45309'],
                    'emblem'       => 'sweet_cake',
                    'quote'        => '«Como tu veterana, abriré el camino a través de este laberinto con mi Tiro Finale.»'
                ];
            case 'sayaka':
                return [
                    'key'          => 'sayaka',
                    'name'         => 'Sayaka Miki',
                    'title'        => 'SINFONÍA DE ESPADAS // SAYAKA RPG',
                    'palette_desc' => 'Azul Zafiro, Celeste Cristalino y Blanco',
                    'swatches'     => ['#0284c7', '#67e8f9', '#f0f9ff'],
                    'emblem'       => 'bandaid_heart',
                    'quote'        => '«¡Mientras mi Soul Gem siga brillando, ningún familiar tocará a mis amigas!»'
                ];
            case 'kyoko':
                return [
                    'key'          => 'kyoko',
                    'name'         => 'Kyoko Sakura',
                    'title'        => 'LANZA DEL VITRAL CARMESÍ // KYOKO RPG',
                    'palette_desc' => 'Rojo Carmesí, Rubí y Fuego Ámbar',
                    'swatches'     => ['#e11d48', '#fb7185', '#fb923c'],
                    'emblem'       => 'cherry_jam',
                    'quote'        => '«¡No desperdicies tu deseo! Si vamos a caer, hagámoslo peleando juntas hasta el final.»'
                ];
            case 'madoka':
            default:
                return [
                    'key'          => 'madoka',
                    'name'         => 'Madoka Kaname',
                    'title'        => 'LEY DE LOS CICLOS // MADOKA MAGICA RPG',
                    'palette_desc' => 'Rosa Sakura, Blanco Perlado y Dorado',
                    'swatches'     => ['#ff6bb5', '#fdf2f8', '#ffd166'],
                    'emblem'       => 'angel_halo',
                    'quote'        => '«Si alguna vez te pierdes en la oscuridad del laberinto, mi flecha llevará luz hasta tu corazón.»'
                ];
        }
    }

    /**
     * Catálogo de Insignias del Alma (Cutie Marks) Equipables en el RPG
     */
    public static function getRelicsCatalog(): array {
        return [
            'angel_halo' => [
                'num'   => '2',
                'name'  => 'Alas de la Ley',
                'bonus' => '+25% Curación & Purificación',
                'atk'   => 18,
                'def'   => 25,
                'mp'    => 30
            ],
            'crystal_wand' => [
                'num'   => '24',
                'name'  => 'Cetro de Cristal',
                'bonus' => '+25% Daño de Magia Arcana',
                'atk'   => 32,
                'def'   => 14,
                'mp'    => 25
            ],
            'celestial_hourglass' => [
                'num'   => '19',
                'name'  => 'Reloj Astral',
                'bonus' => '+20% Evasión & Giro Temporal',
                'atk'   => 26,
                'def'   => 22,
                'mp'    => 35
            ],
            'bandaid_heart' => [
                'num'   => '13',
                'name'  => 'Corazón Vendado',
                'bonus' => 'Regenera +12% HP por turno',
                'atk'   => 20,
                'def'   => 30,
                'mp'    => 20
            ],
            'sweet_cake' => [
                'num'   => '18',
                'name'  => 'Salón de Dulces',
                'bonus' => '+28% Escudo de Listones',
                'atk'   => 24,
                'def'   => 28,
                'mp'    => 20
            ],
            'cherry_jam' => [
                'num'   => '14',
                'name'  => 'Frasco Carmesí',
                'bonus' => '+32% Ataque Crítico de Lanza',
                'atk'   => 36,
                'def'   => 15,
                'mp'    => 15
            ],
            'dripping_cleaver' => [
                'num'   => '1',
                'name'  => 'Filo del Lamento',
                'bonus' => '+45% Daño en Estado Doppel',
                'atk'   => 48,
                'def'   => 8,
                'mp'    => 20
            ],
            'spider_moon' => [
                'num'   => '4',
                'name'  => 'Luna de Telaraña',
                'bonus' => '+35% Daño contra Brujas',
                'atk'   => 40,
                'def'   => 18,
                'mp'    => 25
            ],
            'tentacle_orb' => [
                'num'   => '5',
                'name'  => 'Orbe del Abismo',
                'bonus' => '+42% Poder de Sombra Akuma',
                'atk'   => 44,
                'def'   => 16,
                'mp'    => 35
            ],
            'pixel_hearts' => [
                'num'   => '7',
                'name'  => 'Corazón Vaciado',
                'bonus' => 'Absorbe 20% del daño como HP',
                'atk'   => 30,
                'def'   => 20,
                'mp'    => 25
            ],
            'lunar_phases' => [
                'num'   => '8',
                'name'  => 'Ciclo de Kyubey',
                'bonus' => '+35% Recompensa de KP y Semillas',
                'atk'   => 25,
                'def'   => 25,
                'mp'    => 40
            ],
            'hypno_poison' => [
                'num'   => '20',
                'name'  => 'Veneno Hipnótico',
                'bonus' => 'Debilita el ataque de la Bruja',
                'atk'   => 34,
                'def'   => 22,
                'mp'    => 28
            ],
            'spades_crown' => [
                'num'   => '21',
                'name'  => 'Picas del Concierto',
                'bonus' => '+30% Daño en Combo de 3 Discos',
                'atk'   => 38,
                'def'   => 20,
                'mp'    => 22
            ],
            'witch_hat_skull' => [
                'num'   => '25',
                'name'  => 'Velo Fúnebre',
                'bonus' => '-30% Impureza recibida en el Laberinto',
                'atk'   => 28,
                'def'   => 34,
                'mp'    => 30
            ],
        ];
    }

    /**
     * Los 5 Actos / Laberintos de la Campaña RPG hasta Walpurgisnacht: Rising
     */
    public static function getCampaignActs(): array {
        return [
            1 => [
                'act'           => 1,
                'title'         => 'Acto I: El Festín que Llegó Tarde',
                'labyrinth'     => 'Barrera del Hospital // Dulces de Ceniza',
                'boss_name'     => 'Charlotte // Bruja de los Postres',
                'boss_subtitle' => 'Naturaleza: La Tenacidad • Quién fue: Nagisa Momoe',
                'boss_hp'       => 2600,
                'boss_atk'      => 115,
                'boss_emblem'   => 'hypno_poison',
                'boss_avatar'   => '../madoka_magica/assets/img/charlotte.svg',
                'familiar_name' => 'Pyotr & Polina (Enfermeras de Cartón)',
                'reward_kp'     => 650,
                'epitaph'       => '«Pedí el postre más delicioso del mundo en lugar de curar a mi madre... Ahora devoro todo en este cuarto vacío.»',
                'whispers'      => [
                    '«Solo quería comer pastel de queso con mamá una vez más...»',
                    '«¿Por qué mamá ya no abre los ojos?»',
                    '«Dulce... todo sabe a ceniza amarga...»'
                ]
            ],
            2 => [
                'act'           => 2,
                'title'         => 'Acto II: Réquiem en la Sala Sumergida',
                'labyrinth'     => 'Auditorio Inundado de Lágrimas',
                'boss_name'     => 'Oktavia von Seckendorff // Bruja Sirena',
                'boss_subtitle' => 'Naturaleza: El Enamoramiento • Quién fue: Sayaka Miki',
                'boss_hp'       => 4200,
                'boss_atk'      => 155,
                'boss_emblem'   => 'spades_crown',
                'boss_avatar'   => '../madoka_magica/assets/img/oktavia.svg',
                'familiar_name' => 'Holger & Klarissa (Orquesta sin Rostro)',
                'reward_kp'     => 1100,
                'epitaph'       => '«Curé su mano para que volviera a tocar el violín, pero él jamás me miró... Yo era tan tonta. Tan, tan tonta.»',
                'whispers'      => [
                    '«Yo era tan tonta... tan, tan tonta...»',
                    '«Con este cuerpo de cadáver ni siquiera puedo abrazarlo...»',
                    '«Que la rueda del concierto aplaste este recuerdo.»'
                ]
            ],
            3 => [
                'act'           => 3,
                'title'         => 'Acto III: El Salón Donde Nadie Regresa',
                'labyrinth'     => 'Mansión de Tazas Rotas y Vitrales en Llamas',
                'boss_name'     => 'Candeloro & Ophelia // Dúo del Espejismo',
                'boss_subtitle' => 'Naturaleza: La Soledad y el Abandono • Mami & Kyoko',
                'boss_hp'       => 6000,
                'boss_atk'      => 195,
                'boss_emblem'   => 'witch_hat_skull',
                'boss_avatar'   => '../madoka_magica/assets/img/candeloro.svg',
                'familiar_name' => 'Recortes de Papel de Invitados que Nunca Vinieron',
                'reward_kp'     => 1650,
                'epitaph'       => '«Tengo tanto miedo de volver a estar sola... Si te ato con mis listones a esta silla de cartón, jamás podrás marcharte.»',
                'whispers'      => [
                    '«Por favor, no cruces esa puerta... quédate a tomar el té...»',
                    '«El deseo por mi padre quemó todo lo que amaba...»',
                    '«Nadie escucha cuando lloras detrás de una sonrisa.»'
                ]
            ],
            4 => [
                'act'           => 4,
                'title'         => 'Acto IV: Marcha Fúnebre hacia la Guillotina',
                'labyrinth'     => 'Sello del Aislamiento // Procesión de las Clara Dolls',
                'boss_name'     => 'Homulilly // Bruja de la Salvación',
                'boss_subtitle' => 'Naturaleza: La Autosuficiencia • Quién fue: Homura Akemi',
                'boss_hp'       => 8800,
                'boss_atk'      => 245,
                'boss_emblem'   => 'dripping_cleaver',
                'boss_avatar'   => '../madoka_magica/assets/img/homulilly.svg',
                'familiar_name' => 'Las 15 Clara Dolls en Luto & Lotte (La Guillotina)',
                'reward_kp'     => 2400,
                'epitaph'       => '«Cien primaveras viendo morir a Madoka entre mis brazos. Mi promesa fue un fracaso; que la guillotina corte mi memoria.»',
                'whispers'      => [
                    '«Inútil... impostora... mentirosa...»',
                    '«¿Para qué repetí este mes tantas veces?»',
                    '«Preferiría morir dentro de mi Soul Gem antes que entregarles a Madoka.»'
                ]
            ],
            5 => [
                'act'           => 5,
                'title'         => 'Acto Final: Walpurgisnacht: Rising (廻天)',
                'labyrinth'     => 'El Telón Invertido del Jardín de Plata',
                'boss_name'     => 'Walpurgisnacht: Kaiten // Engranaje del Apocalipsis',
                'boss_subtitle' => 'Naturaleza: La Impotencia Colectiva • Película IV',
                'boss_hp'       => 13500,
                'boss_atk'      => 310,
                'boss_emblem'   => 'spider_moon',
                'boss_avatar'   => '../madoka_magica/assets/img/walpurgis.svg',
                'familiar_name' => 'Cortejo de Todas las Chicas Mágicas Olvidadas',
                'reward_kp'     => 5000,
                'epitaph'       => '«El teléfono suena en el falso Mitakihara. Todas las esperanzas que terminaron en lágrimas giran juntas en este gran engranaje.»',
                'whispers'      => [
                    '«Ahora, continuemos con la historia...»',
                    '«La esperanza y la desesperación siempre suman cero.»',
                    '«Cuando el telón de cartón cae, ninguna mentira puede sostener el cielo.»'
                ]
            ]
        ];
    }

    /**
     * Renderiza los emblemas vectoriales (Cutie Marks) para el RPG
     */
    public static function renderEmblemSvg(string $key, int $size = 48): string {
        $mainConfig = dirname(__DIR__, 3) . '/madoka_magica/app/config/Config.php';
        if (file_exists($mainConfig)) {
            require_once $mainConfig;
            if (class_exists('\\App\\Config\\Config')) {
                return \App\Config\Config::renderCutieEmblemSvg($key, $size);
            }
        }
        return '';
    }

    /** Extensiones permitidas por categoría de asset */
    public static function allowedExtensions(string $category): array {
        switch ($category) {
            case 'audio':
                return ['mp3', 'ogg', 'wav', 'm4a'];
            case 'sprites':
            case 'backgrounds':
            default:
                return ['png', 'jpg', 'jpeg', 'gif', 'webp', 'svg'];
        }
    }

    /** Carpeta física donde se depositan los assets personalizados */
    public static function customDir(string $category = ''): string {
        $base = dirname(__DIR__, 2) . '/assets/custom';
        return $category === '' ? $base : $base . '/' . $category;
    }

    /**
     * Catálogo de "ranuras" (slots) de assets que el juego sabe cargar.
     * Cada ranura tiene un id único; el archivo personalizado debe llamarse igual (ej. battler_madoka.png).
     */
    public static function getAssetSlots(array $rosterIds): array {
        $img = '../madoka_magica/assets/img/';
        $names = [
            'madoka' => 'Madoka', 'homura' => 'Homura', 'mami' => 'Mami',
            'sayaka' => 'Sayaka', 'kyoko' => 'Kyoko', 'nagisa' => 'Nagisa'
        ];
        $slots = [];
        foreach ($rosterIds as $id) {
            $n = $names[$id] ?? ucfirst($id);
            $slots[] = ['id' => "portrait_$id", 'label' => "Retrato de menú · $n", 'category' => 'sprites', 'default' => $img . $id . '.svg', 'hint' => 'Cuadrado 256×256'];
            $slots[] = ['id' => "battler_$id", 'label' => "Sprite de batalla · $n", 'category' => 'sprites', 'default' => $img . $id . '.svg', 'hint' => 'Vertical, fondo transparente'];
        }
        $bossImg = [1 => 'charlotte', 2 => 'oktavia', 3 => 'candeloro', 4 => 'homulilly', 5 => 'walpurgis'];
        foreach (self::getCampaignActs() as $n => $act) {
            $slots[] = ['id' => "enemy_boss_$n", 'label' => "Jefe · Acto $n", 'category' => 'sprites', 'default' => $img . $bossImg[$n] . '.svg', 'hint' => 'Hasta 512×512'];
            $slots[] = ['id' => "enemy_familiar_$n", 'label' => "Familiar · Acto $n", 'category' => 'sprites', 'default' => null, 'hint' => '128×128'];
            $slots[] = ['id' => "bg_field_$n", 'label' => "Fondo de exploración · Acto $n", 'category' => 'backgrounds', 'default' => null, 'hint' => '1280×720'];
            $slots[] = ['id' => "bg_battle_$n", 'label' => "Fondo de batalla · Acto $n", 'category' => 'backgrounds', 'default' => null, 'hint' => '1280×720'];
        }
        $slots[] = ['id' => 'bg_title', 'label' => 'Fondo de pantalla de título', 'category' => 'backgrounds', 'default' => null, 'hint' => '1920×1080'];
        $slots[] = ['id' => 'bg_hub', 'label' => 'Fondo del mapa / menú principal', 'category' => 'backgrounds', 'default' => null, 'hint' => '1920×1080'];

        $audio = [
            'bgm_title' => 'Música · Título', 'bgm_hub' => 'Música · Mapa / Menú', 'bgm_field' => 'Música · Laberinto',
            'bgm_battle' => 'Música · Batalla', 'bgm_boss' => 'Música · Jefe', 'bgm_victory' => 'Fanfarria de victoria',
            'sfx_cursor' => 'SFX · Cursor', 'sfx_confirm' => 'SFX · Confirmar', 'sfx_cancel' => 'SFX · Cancelar',
            'sfx_hit' => 'SFX · Golpe', 'sfx_magic' => 'SFX · Magia', 'sfx_heal' => 'SFX · Curación',
            'sfx_doppel' => 'SFX · Doppel', 'sfx_levelup' => 'SFX · Subir de nivel',
        ];
        foreach ($audio as $id => $label) {
            $slots[] = ['id' => $id, 'label' => $label, 'category' => 'audio', 'default' => null, 'hint' => 'mp3 / ogg / wav'];
        }
        return $slots;
    }

    /** Rellena `custom` con el archivo encontrado en assets/custom/<categoria>/<id>.<ext> */
    public static function scanSlots(array $slots): array {
        foreach (['sprites', 'backgrounds', 'audio'] as $cat) {
            $dir = self::customDir($cat);
            if (!is_dir($dir)) {
                @mkdir($dir, 0775, true);
            }
        }
        foreach ($slots as &$slot) {
            $slot['custom'] = null;
            foreach (self::allowedExtensions($slot['category']) as $ext) {
                $file = self::customDir($slot['category']) . '/' . $slot['id'] . '.' . $ext;
                if (is_file($file)) {
                    $slot['custom'] = 'assets/custom/' . $slot['category'] . '/' . $slot['id'] . '.' . $ext . '?v=' . filemtime($file);
                    break;
                }
            }
        }
        unset($slot);
        return $slots;
    }
}
