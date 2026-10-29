<?php
namespace App\Config;

/**
 * Configuración Global y Paletas Visuales de Soul Gems
 * Proyecto: Mahou Shoujo Madoka Magica // Walpurgisnacht: Rising (MVC)
 */
class Config {
    public const DB_HOST = 'localhost';
    public const DB_USER = 'root';
    public const DB_PASS = '';
    public const DB_NAME = 'madoka_magica';
    public const DB_CHARSET = 'utf8mb4';

    public const APP_NAME = 'PUELLA MAGI // KAITEN';
    public const APP_VERSION = 'Walpurgisnacht: Rising MVC';
    public const BASE_URL = 'http://localhost/madoka_magica/index.php';

    /**
     * Lista oficial de colores de Soul Gem soportados
     */
    public static function getSoulGemColors(): array {
        return [
            'Pink',
            'Dark Purple',
            'Gold',
            'Sapphire Blue',
            'Crimson Red',
            'Cheese Yellow',
            'Void Black',
            'Pure White',
            'Rose Pink',
            'Emerald Green'
        ];
    }

    /**
     * Lista oficial de Arcos / Eras de la franquicia
     */
    public static function getArcsList(): array {
        return [
            'Walpurgisnacht: Rising',
            'The Rebellion Story',
            'Serie Original (TV)',
            'Magia Record (Kamihama)'
        ];
    }

    /**
     * Devuelve los estilos cromáticos y luminosos según el color de la Soul Gem
     */
    public static function getSoulGemStyle(?string $color): array {
        switch (strtolower(trim($color ?? ''))) {
            case 'pink':
                return [
                    'hex' => '#ff6bb5',
                    'border' => '#ff85c2',
                    'glow' => 'rgba(255, 107, 181, 0.55)',
                    'badge_bg' => 'linear-gradient(135deg, #be185d, #ff6bb5)',
                    'text' => '#ffffff',
                    'gem_core' => '#ff99cc',
                    'label' => 'Rosa Estelar (Madoka)'
                ];
            case 'dark purple':
                return [
                    'hex' => '#c084fc',
                    'border' => '#a855f7',
                    'glow' => 'rgba(168, 85, 247, 0.65)',
                    'badge_bg' => 'linear-gradient(135deg, #2e1065, #9333ea, #e11d48)',
                    'text' => '#ffffff',
                    'gem_core' => '#d8b4fe',
                    'label' => 'Violeta Abisal (Homura)'
                ];
            case 'gold':
                return [
                    'hex' => '#fbbf24',
                    'border' => '#fcd34d',
                    'glow' => 'rgba(251, 191, 36, 0.55)',
                    'badge_bg' => 'linear-gradient(135deg, #b45309, #fbbf24)',
                    'text' => '#1e1002',
                    'gem_core' => '#fef08a',
                    'label' => 'Ámbar Dorado (Mami)'
                ];
            case 'sapphire blue':
                return [
                    'hex' => '#38bdf8',
                    'border' => '#60a5fa',
                    'glow' => 'rgba(56, 189, 248, 0.55)',
                    'badge_bg' => 'linear-gradient(135deg, #0369a1, #38bdf8)',
                    'text' => '#ffffff',
                    'gem_core' => '#bae6fd',
                    'label' => 'Azul Zafiro (Sayaka)'
                ];
            case 'crimson red':
                return [
                    'hex' => '#fb7185',
                    'border' => '#f43f5e',
                    'glow' => 'rgba(244, 63, 94, 0.6)',
                    'badge_bg' => 'linear-gradient(135deg, #9f1239, #f43f5e)',
                    'text' => '#ffffff',
                    'gem_core' => '#fecdd3',
                    'label' => 'Rojo Carmesí (Kyoko)'
                ];
            case 'cheese yellow':
                return [
                    'hex' => '#f59e0b',
                    'border' => '#fbbf24',
                    'glow' => 'rgba(245, 158, 11, 0.55)',
                    'badge_bg' => 'linear-gradient(135deg, #d97706, #ec4899)',
                    'text' => '#ffffff',
                    'gem_core' => '#fde68a',
                    'label' => 'Caramelo Dulce (Nagisa)'
                ];
            case 'void black':
                return [
                    'hex' => '#e11d48',
                    'border' => '#f43f5e',
                    'glow' => 'rgba(225, 29, 72, 0.65)',
                    'badge_bg' => 'linear-gradient(135deg, #090514, #881337)',
                    'text' => '#fda4af',
                    'gem_core' => '#4c0519',
                    'label' => 'Grief Seed Abisal (Walpurgis)'
                ];
            case 'pure white':
                return [
                    'hex' => '#f8fafc',
                    'border' => '#cbd5e1',
                    'glow' => 'rgba(248, 250, 252, 0.5)',
                    'badge_bg' => 'linear-gradient(135deg, #475569, #f8fafc)',
                    'text' => '#0f172a',
                    'gem_core' => '#ffffff',
                    'label' => 'Blanco Entrópico (Incubador)'
                ];
            case 'rose pink':
                return [
                    'hex' => '#f472b6',
                    'border' => '#f9a8d4',
                    'glow' => 'rgba(244, 114, 182, 0.55)',
                    'badge_bg' => 'linear-gradient(135deg, #9d174d, #f472b6)',
                    'text' => '#ffffff',
                    'gem_core' => '#fbcfe8',
                    'label' => 'Rosa Cuarzo (Kamihama)'
                ];
            case 'emerald green':
            default:
                return [
                    'hex' => '#34d399',
                    'border' => '#6ee7b7',
                    'glow' => 'rgba(52, 211, 153, 0.55)',
                    'badge_bg' => 'linear-gradient(135deg, #065f46, #10b981)',
                    'text' => '#ffffff',
                    'gem_core' => '#a7f3d0',
                    'label' => 'Verde Oráculo'
                ];
        }
    }

    /**
     * Devuelve metadatos visuales para el estado existencial del personaje
     */
    public static function getStatusStyle(?string $status): array {
        switch ($status) {
            case 'Law of Cycles':
                return [
                    'label' => 'Ley de los Ciclos (Divinidad)',
                    'icon' => 'fa-infinity',
                    'color' => '#ff85c2',
                    'bg' => 'rgba(255, 107, 181, 0.18)',
                    'border' => '#ff6bb5'
                ];
            case 'Ascended Demon':
                return [
                    'label' => 'Demonio Ascendido (Akuma)',
                    'icon' => 'fa-feather-pointed',
                    'color' => '#e879f9',
                    'bg' => 'rgba(192, 38, 211, 0.22)',
                    'border' => '#c026d3'
                ];
            case 'Witch Form':
                return [
                    'label' => 'Forma de Bruja (Laberinto Activo)',
                    'icon' => 'fa-skull-crossbones',
                    'color' => '#fb7185',
                    'bg' => 'rgba(225, 29, 72, 0.22)',
                    'border' => '#e11d48'
                ];
            case 'Subjugated':
                return [
                    'label' => 'Subyugado en el Jardín de Plata',
                    'icon' => 'fa-link',
                    'color' => '#cbd5e1',
                    'bg' => 'rgba(148, 163, 184, 0.18)',
                    'border' => '#94a3b8'
                ];
            case 'Missing in Kaiten':
                return [
                    'label' => 'Anomalía // Walpurgisnacht: Rising',
                    'icon' => 'fa-clock-rotate-left',
                    'color' => '#fcd34d',
                    'bg' => 'rgba(245, 158, 11, 0.2)',
                    'border' => '#f59e0b'
                ];
            case 'Active':
            default:
                return [
                    'label' => 'Puella Magi Activa',
                    'icon' => 'fa-wand-magic-sparkles',
                    'color' => '#6ee7b7',
                    'bg' => 'rgba(16, 185, 129, 0.18)',
                    'border' => '#10b981'
                ];
        }
    }

    /**
     * Determina el Tema Visual y Paleta de Colores Predominantes según el Rol / Usuario en sesión.
     * - Kyubey: Blanco, Rosa y Azul Celeste
     * - Madoka: Rosa Estelar, Blanco Perlado y Oro
     * - Homura: Violeta Abisal, Plata Relojería y Carmesí
     * - Mami: Ámbar Dorado, Vainilla y Caramelo
     * - Sayaka: Azul Zafiro, Celeste Cristalino y Blanco
     * - Kyoko: Rojo Carmesí, Rubí y Fuego Ámbar
     */
    public static function getRoleTheme(?array $user): array {
        $uname = strtolower(trim($user['username'] ?? ''));
        $roleTitle = strtolower(trim($user['role_title'] ?? ''));
        $soulColor = strtolower(trim($user['soul_color'] ?? 'pink'));

        if ($uname === 'kyubey' || strpos($uname, 'kyubey') !== false || strpos($roleTitle, 'incubador') !== false || strpos($roleTitle, 'contrato') !== false || $soulColor === 'pure white') {
            return [
                'role_key'         => 'kyubey',
                'role_label'       => 'Kyubey // Incubador',
                'palette_name'     => 'Blanco Perlado, Rosa y Azul Celeste',
                'colors_preview'   => ['#ffffff', '#ff6bb5', '#38bdf8'],
                'emblem_key'       => 'lunar_phases',
                'witch_emblem_key' => 'hypno_poison',
                'gem_color'        => 'Pure White',
                'sanctuary_title'  => 'ARCHIVO DEL INCUBADOR // KYUBEY',
                'sanctuary_tag'    => 'BLANCO • ROSA • AZUL',
                'witch_title'      => 'COSECHA ENTRÓPICA // LABERINTO DE KYUBEY',
                'witch_tag'        => 'BLANCO CLÍNICO • ROSA • AZUL CELESTE',
                'quote'            => '«¿Harás un contrato conmigo? Tus emociones entre la esperanza y la desesperación sostienen la energía del universo.»',
                'witch_quote'      => '«Desde la perspectiva de los Incubadores, cada transformación en Bruja libera la cuota óptima de energía contra la entropía.»'
            ];
        }

        if ($uname === 'homura' || strpos($uname, 'homura') !== false || strpos($roleTitle, 'jardín de plata') !== false || $soulColor === 'dark purple' || $soulColor === 'void black') {
            return [
                'role_key'         => 'homura',
                'role_label'       => 'Homura Akemi // Viajera del Tiempo',
                'palette_name'     => 'Violeta Abisal, Plata y Carmesí',
                'colors_preview'   => ['#9333ea', '#cbd5e1', '#e11d48'],
                'emblem_key'       => 'celestial_hourglass',
                'witch_emblem_key' => 'dripping_cleaver',
                'gem_color'        => 'Dark Purple',
                'sanctuary_title'  => 'EL JARDÍN DE PLATA // HOMURA',
                'sanctuary_tag'    => 'VIOLETA • PLATA • CARMESÍ',
                'witch_title'      => 'PROCESIÓN DE HOMULILLY // SEPULCRO TEMPORAL',
                'witch_tag'        => 'VIOLETA ABISAL • PLATA • CARMESÍ',
                'quote'            => '«Repetiré este tiempo cuantas veces sea necesario. Aunque el mundo me llame demonio, solo deseo proteger a Madoka.»',
                'witch_quote'      => '«He visto este laberinto cien veces... Cada bruja es el destino del que juré salvar a Madoka.»'
            ];
        }

        if ($uname === 'mami' || strpos($uname, 'mami') !== false || $soulColor === 'gold' || $soulColor === 'cheese yellow') {
            return [
                'role_key'         => 'mami',
                'role_label'       => 'Mami Tomoe // Salón de Té Dorado',
                'palette_name'     => 'Ámbar Dorado, Crema y Caramelo',
                'colors_preview'   => ['#fbbf24', '#fef3c7', '#b45309'],
                'emblem_key'       => 'sweet_cake',
                'witch_emblem_key' => 'witch_hat_skull',
                'gem_color'        => 'Gold',
                'sanctuary_title'  => 'SALÓN DE GALA // MAMI TOMOE',
                'sanctuary_tag'    => 'ORO • CREMA • ÁMBAR',
                'witch_title'      => 'SALÓN DE TÉ DE CANDELORO // SOLEDAD DORADA',
                'witch_tag'        => 'ÁMBAR MARCHITO • MARFIL • ORO VIEJO',
                'quote'            => '«Ya no estoy sola. Mientras compartamos una taza de té, mis listones dorados protegerán Mitakihara.»',
                'witch_quote'      => '«Detrás de una sonrisa elegante siempre existió el terror a morir en soledad dentro de una barrera.»'
            ];
        }

        if ($uname === 'sayaka' || strpos($uname, 'sayaka') !== false || $soulColor === 'sapphire blue' || $soulColor === 'emerald green') {
            return [
                'role_key'         => 'sayaka',
                'role_label'       => 'Sayaka Miki // Caballera Azul',
                'palette_name'     => 'Azul Zafiro, Celeste y Blanco',
                'colors_preview'   => ['#0284c7', '#67e8f9', '#f0f9ff'],
                'emblem_key'       => 'bandaid_heart',
                'witch_emblem_key' => 'spades_crown',
                'gem_color'        => 'Sapphire Blue',
                'sanctuary_title'  => 'SINFONÍA DE ZAFIRO // SAYAKA',
                'sanctuary_tag'    => 'AZUL ZAFIRO • CELESTE • BLANCO',
                'witch_title'      => 'RÉQUIEM DE OKTAVIA // TEATRO SUMERGIDO',
                'witch_tag'        => 'AZUL ABISAL • CELESTE LÁGRIMA • PLATA',
                'quote'            => '«¡Lucharé para que nadie llore en vano! Mi música y mis sables siempre defenderán lo que es justo.»',
                'witch_quote'      => '«Curé la mano de quien amaba, pero olvidé salvar mi propio corazón... Yo era tan tonta.»'
            ];
        }

        if ($uname === 'kyoko' || strpos($uname, 'kyoko') !== false || $soulColor === 'crimson red') {
            return [
                'role_key'         => 'kyoko',
                'role_label'       => 'Kyoko Sakura // Lanza Carmesí',
                'palette_name'     => 'Rojo Carmesí, Rubí y Fuego Ámbar',
                'colors_preview'   => ['#e11d48', '#fb7185', '#fb923c'],
                'emblem_key'       => 'cherry_jam',
                'witch_emblem_key' => 'pixel_hearts',
                'gem_color'        => 'Crimson Red',
                'sanctuary_title'  => 'VITRAL CARMESÍ // KYOKO SAKURA',
                'sanctuary_tag'    => 'CARMESÍ • RUBÍ • ÁMBAR',
                'witch_title'      => 'CATEDRAL DE OPHELIA // CENIZA CARMESÍ',
                'witch_tag'        => 'ROJO SANGRE • RUBÍ • FUEGO APAGADO',
                'quote'            => '«No te preocupes, no dejaré que estés sola. Creeré hasta el final en el milagro por el que luchamos.»',
                'witch_quote'      => '«Cuando un deseo altruista destruye a los que amas, solo queda caminar bajo la lluvia.»'
            ];
        }

        // Default: Madoka Kaname (Rosa Estelar, Blanco y Dorado)
        return [
            'role_key'         => 'madoka',
            'role_label'       => 'Madoka Kaname // Ley de los Ciclos',
            'palette_name'     => 'Rosa Sakura, Blanco Perlado y Dorado',
            'colors_preview'   => ['#ff6bb5', '#fdf2f8', '#ffd166'],
            'emblem_key'       => 'angel_halo',
            'witch_emblem_key' => 'tentacle_orb',
            'gem_color'        => 'Pink',
            'sanctuary_title'  => 'SANTUARIO DE LA LEY DE LOS CICLOS',
            'sanctuary_tag'    => 'ROSA • BLANCO • ORO',
            'witch_title'      => ' ECLIPSE DE KRIEMHILD GRETCHEN // BRUJAS',
            'witch_tag'        => 'ROSA MARCHITO • BLANCO CENIZA • ORO',
            'quote'            => '«Si alguien me dice que tener esperanza es un error, responderé una y otra vez que no es verdad.»',
            'witch_quote'      => '«No quiero que ninguna chica mágica que creyó en la esperanza termine llorando sola al final.»'
        ];
    }

    /**
     * Genera un icono SVG dinámico de Soul Gem o Grief Seed según color e impureza
     */
    public static function renderSoulGemSvg(?string $color, int $corruption = 0, int $size = 42): string {
        $style = self::getSoulGemStyle($color);
        $isGriefSeed = $corruption >= 85 || $color === 'Void Black';
        $darkOverlayOpacity = round(min(max($corruption / 115, 0), 0.82), 2);
        $uid = substr(md5($color . $corruption . mt_rand()), 0, 6);

        if ($isGriefSeed) {
            return <<<SVG
            <svg width="{$size}" height="{$size}" viewBox="0 0 64 64" class="soulgem-svg griefseed-pulse" style="filter: drop-shadow(0 0 8px {$style['glow']});">
                <defs>
                    <radialGradient id="gs_{$uid}" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="{$style['hex']}"/>
                        <stop offset="55%" stop-color="#1e0528"/>
                        <stop offset="100%" stop-color="#05020a"/>
                    </radialGradient>
                </defs>
                <circle cx="32" cy="32" r="28" fill="none" stroke="{$style['border']}" stroke-width="1.5" stroke-dasharray="4 3"/>
                <path d="M32 4 L38 18 L52 12 L44 26 L58 32 L44 38 L52 52 L38 46 L32 60 L26 46 L12 52 L20 38 L6 32 L20 26 L12 12 L26 18 Z" fill="url(#gs_{$uid})" stroke="{$style['border']}" stroke-width="1.8"/>
                <circle cx="32" cy="32" r="9" fill="#09030e" stroke="{$style['hex']}" stroke-width="1.5"/>
                <circle cx="32" cy="32" r="3.5" fill="{$style['hex']}"/>
            </svg>
SVG;
        }

        return <<<SVG
        <svg width="{$size}" height="{$size}" viewBox="0 0 64 64" class="soulgem-svg" style="filter: drop-shadow(0 0 8px {$style['glow']});">
            <defs>
                <radialGradient id="sg_{$uid}" cx="40%" cy="35%" r="65%">
                    <stop offset="0%" stop-color="#ffffff"/>
                    <stop offset="35%" stop-color="{$style['gem_core']}"/>
                    <stop offset="80%" stop-color="{$style['hex']}"/>
                    <stop offset="100%" stop-color="#1a0926"/>
                </radialGradient>
            </defs>
            <!-- Marco de Filigrana Dorada -->
            <path d="M32 3 L42 13 L32 8 L22 13 Z" fill="#fbbf24"/>
            <ellipse cx="32" cy="34" rx="20" ry="25" fill="none" stroke="#fbbf24" stroke-width="2.5"/>
            <!-- Cuerpo de la Gema -->
            <ellipse cx="32" cy="34" rx="17" ry="22" fill="url(#sg_{$uid})"/>
            <!-- Impureza / Sombra de Desesperación -->
            <ellipse cx="32" cy="34" rx="17" ry="22" fill="#09020f" opacity="{$darkOverlayOpacity}"/>
            <!-- Facetas de Cristal -->
            <polygon points="32,14 43,26 32,52 21,26" fill="none" stroke="rgba(255,255,255,0.55)" stroke-width="1.2"/>
            <ellipse cx="26" cy="24" rx="4" ry="7" transform="rotate(-20 26 24)" fill="rgba(255,255,255,0.65)"/>
            <path d="M24 56 L32 62 L40 56" fill="none" stroke="#fbbf24" stroke-width="2.5" stroke-linecap="round"/>
        </svg>
SVG;
    }

    /**
     * Determina automáticamente qué emblema estilo "Cutie Mark" (Kawaii / Yami-Kawaii)
     * corresponde a cada personaje o bruja según su nombre, color o naturaleza.
     */
    public static function getEmblemKeyForCharacter(string $title, string $entityType = 'puella_magi', string $color = 'Pink'): string {
        $t = strtolower($title);
        if (strpos($t, 'madoka') !== false || strpos($t, 'ley de los ciclos') !== false) {
            return 'angel_halo';
        }
        if (strpos($t, 'akuma') !== false || strpos($t, 'demonio') !== false || strpos($t, 'gretchen') !== false) {
            return 'tentacle_orb';
        }
        if (strpos($t, 'homulilly') !== false || strpos($t, 'ophelia') !== false) {
            return 'dripping_cleaver';
        }
        if (strpos($t, 'homura') !== false) {
            return 'celestial_hourglass';
        }
        if (strpos($t, 'sayaka') !== false) {
            return 'bandaid_heart';
        }
        if (strpos($t, 'oktavia') !== false) {
            return 'spades_crown';
        }
        if (strpos($t, 'mami') !== false || strpos($t, 'nagisa') !== false) {
            return 'sweet_cake';
        }
        if (strpos($t, 'charlotte') !== false) {
            return 'hypno_poison';
        }
        if (strpos($t, 'kyoko') !== false) {
            return 'cherry_jam';
        }
        if (strpos($t, 'walpurgis') !== false) {
            return 'spider_moon';
        }
        if (strpos($t, 'candeloro') !== false || strpos($t, 'gertrud') !== false) {
            return 'witch_hat_skull';
        }
        if (strpos($t, 'iroha') !== false) {
            return 'butterfly_moon';
        }

        if ($entityType === 'witch') {
            $witchDefaults = ['spider_moon', 'pixel_hearts', 'witch_hat_skull', 'dripping_cleaver', 'hypno_poison', 'spades_crown'];
            return $witchDefaults[abs(crc32($title)) % count($witchDefaults)];
        }

        $puellaDefaults = ['crystal_wand', 'angel_halo', 'butterfly_moon', 'bandaid_heart', 'celestial_hourglass', 'sweet_cake'];
        return $puellaDefaults[abs(crc32($title)) % count($puellaDefaults)];
    }

    /**
     * Genera los emblemas vectoriales estilo "Cutie Mark" (Kawaii Pastel para Puella Magi /
     * Yami-Kawaii Gótico para Brujas) inspirados directamente en la hoja de diseño.
     */
    public static function renderCutieEmblemSvg(string $key, int $size = 56, string $extraClass = ''): string {
        switch ($key) {
            // #2: Alas de Ángel con Halo Dorado y Anillo Estelar (Madoka / Esperanza)
            case 'angel_halo':
                return <<<SVG
                <svg width="{$size}" height="{$size}" viewBox="0 0 100 100" class="cutie-emblem-svg {$extraClass}">
                    <circle cx="50" cy="52" r="36" fill="none" stroke="#fde047" stroke-width="3.2"/>
                    <ellipse cx="50" cy="36" rx="14" ry="4.5" fill="none" stroke="#fde047" stroke-width="3.5"/>
                    <!-- Ala Izquierda -->
                    <path d="M44 54 C28 54, 12 40, 14 28 C16 20, 26 24, 30 32 C24 36, 20 44, 28 48 C24 52, 30 58, 42 56 Z" fill="#e0f2fe" stroke="#bae6fd" stroke-width="2"/>
                    <path d="M18 32 C10 38, 12 52, 26 54 C24 60, 34 64, 46 58 Z" fill="#f0f9ff" stroke="#bae6fd" stroke-width="2"/>
                    <!-- Ala Derecha -->
                    <path d="M56 54 C72 54, 88 40, 86 28 C84 20, 74 24, 70 32 C76 36, 80 44, 72 48 C76 52, 70 58, 58 56 Z" fill="#e0f2fe" stroke="#bae6fd" stroke-width="2"/>
                    <path d="M82 32 C90 38, 88 52, 74 54 C76 60, 66 64, 54 58 Z" fill="#f0f9ff" stroke="#bae6fd" stroke-width="2"/>
                    <!-- Estrella Central y Gotas -->
                    <polygon points="50,44 53,51 61,52 55,57 57,64 50,60 43,64 45,57 39,52 47,51" fill="#fde047" stroke="#f59e0b" stroke-width="1.2"/>
                    <circle cx="50" cy="70" r="2.2" fill="#fde047"/>
                    <circle cx="50" cy="76" r="1.5" fill="#fde047"/>
                </svg>
SVG;

            // #1: Cuchilla Goteante Rosa/Carmesí (Yami-Kawaii / Homulilly / Ophelia / Tragedia)
            case 'dripping_cleaver':
                return <<<SVG
                <svg width="{$size}" height="{$size}" viewBox="0 0 100 100" class="cutie-emblem-svg {$extraClass}">
                    <!-- Fluido Rosa/Sangre Goteando -->
                    <path d="M18 42 C18 62, 16 74, 22 76 C28 78, 26 62, 30 62 C34 62, 32 86, 39 86 C46 86, 44 66, 50 64 C54 62, 56 72, 61 70 C65 68, 62 52, 56 44 Z" fill="#f472b6" stroke="#be185d" stroke-width="2"/>
                    <!-- Mango Carmesí -->
                    <path d="M58 54 L76 84 C79 88, 85 84, 82 78 L66 48 Z" fill="#be185d" stroke="#4c0519" stroke-width="2.2"/>
                    <circle cx="76" cy="77" r="2.5" fill="#f9a8d4"/>
                    <!-- Hoja de la Cuchilla -->
                    <polygon points="16,32 46,14 68,50 38,68" fill="#e2e8f0" stroke="#334155" stroke-width="2.4"/>
                    <polygon points="34,62 64,44 68,50 38,68" fill="#fda4af" opacity="0.65"/>
                    <circle cx="43" cy="23" r="3.2" fill="#0f172a"/>
                    <!-- Destellos Yami -->
                    <path d="M14 22 L20 28 M12 28 L20 26" stroke="#f9a8d4" stroke-width="2.2" stroke-linecap="round"/>
                </svg>
SVG;

            // #4: Luna Carmesí con Telaraña, Nubes Negras y Araña Colgante (Laberinto / Walpurgis)
            case 'spider_moon':
                return <<<SVG
                <svg width="{$size}" height="{$size}" viewBox="0 0 100 100" class="cutie-emblem-svg {$extraClass}">
                    <!-- Nube Oscura Trasera -->
                    <path d="M12 56 Q20 44 34 48 Q44 36 58 44 Q72 42 78 54 Z" fill="#27272a" stroke="#be123c" stroke-width="2.2"/>
                    <!-- Luna Carmesí con Telaraña -->
                    <circle cx="50" cy="48" r="24" fill="#e11d48" stroke="#881337" stroke-width="2.5"/>
                    <!-- Líneas de Telaraña -->
                    <line x1="26" y1="48" x2="74" y2="48" stroke="#4c0519" stroke-width="1.6"/>
                    <line x1="50" y1="24" x2="50" y2="72" stroke="#4c0519" stroke-width="1.6"/>
                    <line x1="33" y1="31" x2="67" y2="65" stroke="#4c0519" stroke-width="1.6"/>
                    <line x1="67" y1="31" x2="33" y2="65" stroke="#4c0519" stroke-width="1.6"/>
                    <circle cx="50" cy="48" r="9" fill="none" stroke="#4c0519" stroke-width="1.5"/>
                    <circle cx="50" cy="48" r="17" fill="none" stroke="#4c0519" stroke-width="1.5"/>
                    <!-- Nube Oscura Delantera -->
                    <path d="M42 74 Q48 62 60 66 Q68 54 78 64 Q88 64 90 74 Z" fill="#18181b" stroke="#e11d48" stroke-width="2.2"/>
                    <!-- Hilo y Araña Colgante -->
                    <line x1="32" y1="56" x2="32" y2="82" stroke="#94a3b8" stroke-width="1.4"/>
                    <circle cx="32" cy="84" r="3.5" fill="#27272a" stroke="#fda4af" stroke-width="1.2"/>
                    <path d="M26 82 L38 86 M26 86 L38 82" stroke="#fda4af" stroke-width="1.3"/>
                </svg>
SVG;

            // #5: Orbe Místico con Luna Violeta y Tentáculos del Abismo (Akuma Homura / Maldición)
            case 'tentacle_orb':
                return <<<SVG
                <svg width="{$size}" height="{$size}" viewBox="0 0 100 100" class="cutie-emblem-svg {$extraClass}">
                    <!-- Tentáculos Oscuros Traseros -->
                    <path d="M28 76 C12 60, 18 32, 38 26 C48 22, 46 12, 36 14" fill="none" stroke="#581c87" stroke-width="6" stroke-linecap="round"/>
                    <path d="M72 74 C88 58, 84 30, 62 24 C52 20, 58 10, 68 14" fill="none" stroke="#be185d" stroke-width="5.5" stroke-linecap="round"/>
                    <!-- Base del Orbe -->
                    <path d="M30 74 L70 74 L64 86 L36 86 Z" fill="#3b0764" stroke="#a855f7" stroke-width="2"/>
                    <!-- Esfera de Cristal -->
                    <circle cx="50" cy="54" r="24" fill="#faf5ff" stroke="#9333ea" stroke-width="2.5"/>
                    <!-- Creciente Lunar Interna y Estrella -->
                    <path d="M36 48 A15 15 0 1 0 64 48 A12 12 0 1 1 36 48 Z" fill="#6b21a8"/>
                    <polygon points="50,36 53,43 60,45 53,47 50,54 47,47 40,45 47,43" fill="#e11d48"/>
                    <!-- Destellos -->
                    <circle cx="22" cy="64" r="2.2" fill="#fde047"/>
                    <circle cx="78" cy="24" r="2.5" fill="#fde047"/>
                </svg>
SVG;

            // #7: Corazones Pixelados Drenándose a Gris Ceniza (Grief Seed / Desesperación)
            case 'pixel_hearts':
                return <<<SVG
                <svg width="{$size}" height="{$size}" viewBox="0 0 100 100" class="cutie-emblem-svg {$extraClass}">
                    <!-- Corazón Izquierdo (Rojo Sangre) -->
                    <path d="M12 26 h12 v6 h6 v-6 h12 v6 h6 v12 h-6 v6 h-6 v6 h-6 v6 h-6 v-6 h-6 v-6 h-6 v-6 h-6 v-12 h6 z" fill="#e11d48" stroke="#4c0519" stroke-width="2"/>
                    <!-- Corazón Derecho (Mitad Gris Vacío, Mitad Rojo) -->
                    <path d="M58 26 h12 v6 h6 v-6 h12 v6 h6 v12 h-6 v6 h-6 v6 h-6 v6 h-6 v-6 h-6 v-6 h-6 v-6 h-6 v-12 h6 z" fill="#475569" stroke="#1e293b" stroke-width="2"/>
                    <path d="M58 44 h30 v6 h-6 v6 h-6 v6 h-6 v-6 h-6 v-6 h-6 z" fill="#e11d48"/>
                    <!-- Corazón Inferior (Totalmente Gris y Apagado) -->
                    <path d="M35 54 h12 v6 h6 v-6 h12 v6 h6 v12 h-6 v6 h-6 v6 h-6 v6 h-6 v-6 h-6 v-6 h-6 v-6 h-6 v-12 h6 z" fill="#64748b" stroke="#1e293b" stroke-width="2"/>
                    <!-- Gotas de Sangre y Ceniza Cayendo -->
                    <ellipse cx="20" cy="68" rx="2.5" ry="5" transform="rotate(-15 20 68)" fill="#e11d48"/>
                    <ellipse cx="26" cy="76" rx="2" ry="4" transform="rotate(10 26 76)" fill="#9f1239"/>
                    <ellipse cx="78" cy="68" rx="2.5" ry="5" transform="rotate(15 78 68)" fill="#334155"/>
                </svg>
SVG;

            // #8: Ciclo de Fases Lunares y Eclipse (Ciclo Kármico / Réquiem)
            case 'lunar_phases':
                return <<<SVG
                <svg width="{$size}" height="{$size}" viewBox="0 0 100 100" class="cutie-emblem-svg {$extraClass}">
                    <circle cx="50" cy="50" r="32" fill="none" stroke="#fbbf24" stroke-width="2.2"/>
                    <!-- 6 Lunas del Ciclo -->
                    <circle cx="50" cy="18" r="9" fill="#ffffff" stroke="#cbd5e1" stroke-width="1.5"/>
                    <circle cx="78" cy="34" r="9" fill="#334155" stroke="#cbd5e1" stroke-width="1.5"/>
                    <path d="M78 25 A9 9 0 0 1 78 43 Z" fill="#ffffff"/>
                    <circle cx="78" cy="66" r="9" fill="#334155" stroke="#cbd5e1" stroke-width="1.5"/>
                    <circle cx="50" cy="82" r="9" fill="#1e293b" stroke="#64748b" stroke-width="1.5"/>
                    <circle cx="22" cy="66" r="9" fill="#334155" stroke="#cbd5e1" stroke-width="1.5"/>
                    <circle cx="22" cy="34" r="9" fill="#334155" stroke="#cbd5e1" stroke-width="1.5"/>
                    <path d="M22 25 A9 9 0 0 0 22 43 Z" fill="#ffffff"/>
                    <!-- Estrella Central -->
                    <polygon points="50,38 53,47 62,50 53,53 50,62 47,53 38,50 47,47" fill="#fbbf24"/>
                </svg>
SVG;

            // #12: Luna Creciente con Ala de Mariposa y Estrellas Colgantes (Sueños / Kamihama)
            case 'butterfly_moon':
                return <<<SVG
                <svg width="{$size}" height="{$size}" viewBox="0 0 100 100" class="cutie-emblem-svg {$extraClass}">
                    <!-- Cadenas de Estrellas Colgantes -->
                    <line x1="28" y1="24" x2="28" y2="48" stroke="#fde047" stroke-width="1.5" stroke-dasharray="2 2"/>
                    <line x1="36" y1="20" x2="36" y2="42" stroke="#fde047" stroke-width="1.5" stroke-dasharray="2 2"/>
                    <circle cx="28" cy="50" r="3.2" fill="#fde047"/>
                    <circle cx="36" cy="44" r="3.2" fill="#fde047"/>
                    <!-- Ala de Hada/Mariposa Derecha -->
                    <path d="M58 42 C76 18, 92 24, 86 46 C82 54, 72 56, 64 54 C78 58, 84 74, 72 80 C62 84, 56 68, 56 58 Z" fill="#f9a8d4" stroke="#f472b6" stroke-width="2"/>
                    <path d="M62 54 C74 58, 78 72, 70 76 C64 78, 58 66, 58 58 Z" fill="#fef08a" opacity="0.8"/>
                    <!-- Luna Creciente Blanca/Rosa -->
                    <path d="M30 22 A32 32 0 1 1 26 78 A24 24 0 1 0 30 22 Z" fill="#fff1f2" stroke="#f472b6" stroke-width="2.4"/>
                    <circle cx="48" cy="68" r="2.5" fill="#fbcfe8"/>
                </svg>
SVG;

            // #13: Corazón Alado con Curitas Cruzadas y Costuras (Sayaka / Deseo Herido)
            case 'bandaid_heart':
                return <<<SVG
                <svg width="{$size}" height="{$size}" viewBox="0 0 100 100" class="cutie-emblem-svg {$extraClass}">
                    <!-- Alitas Blancas -->
                    <path d="M22 44 C8 34, 6 22, 16 22 C22 22, 26 30, 28 36" fill="#fff1f2" stroke="#fbcfe8" stroke-width="2.2"/>
                    <path d="M78 44 C92 34, 94 22, 84 22 C78 22, 74 30, 72 36" fill="#fff1f2" stroke="#fbcfe8" stroke-width="2.2"/>
                    <!-- Corazón Rosa Principal -->
                    <path d="M50 82 C50 82, 18 62, 18 38 C18 24, 34 20, 50 34 C66 20, 82 24, 82 38 C82 62, 50 82, 50 82 Z" fill="#f472b6" stroke="#db2777" stroke-width="2.4"/>
                    <!-- Línea de Costura -->
                    <line x1="36" y1="26" x2="54" y2="78" stroke="#fff1f2" stroke-width="1.8" stroke-dasharray="4 3"/>
                    <!-- Curitas Cruzadas (Band-Aids) -->
                    <rect x="32" y="45" width="36" height="11" rx="5" transform="rotate(-24 50 50)" fill="#ffe4e6" stroke="#f9a8d4" stroke-width="1.8"/>
                    <rect x="32" y="45" width="36" height="11" rx="5" transform="rotate(24 50 50)" fill="#fecdd3" stroke="#f9a8d4" stroke-width="1.8"/>
                    <!-- Estrellita Central -->
                    <polygon points="50,43 52,48 57,49 53,52 54,57 50,54 46,57 47,52 43,49 48,48" fill="#fde047"/>
                </svg>
SVG;

            // #14: Frasco de Mermelada Carmesí con Cerezas (Kyoko Sakura)
            case 'cherry_jam':
                return <<<SVG
                <svg width="{$size}" height="{$size}" viewBox="0 0 100 100" class="cutie-emblem-svg {$extraClass}">
                    <!-- Hojas Verdes -->
                    <path d="M22 76 C10 70, 12 56, 24 62 C16 50, 26 42, 32 54" fill="#34d399" stroke="#059669" stroke-width="2"/>
                    <!-- Frasco de Mermelada -->
                    <rect x="26" y="32" width="46" height="46" rx="14" fill="#e11d48" stroke="#fda4af" stroke-width="2.5"/>
                    <path d="M30 48 Q48 38 68 54" fill="none" stroke="#fb7185" stroke-width="5" stroke-linecap="round"/>
                    <path d="M30 62 Q48 52 68 68" fill="none" stroke="#9f1239" stroke-width="5" stroke-linecap="round"/>
                    <!-- Tapa de Tela -->
                    <rect x="28" y="22" width="42" height="12" rx="5" fill="#fde68a" stroke="#b45309" stroke-width="2"/>
                    <!-- Cerezas Gemelas -->
                    <path d="M68 68 Q74 50 72 42 M78 66 Q80 50 72 42" fill="none" stroke="#059669" stroke-width="2.2"/>
                    <circle cx="66" cy="72" r="7.5" fill="#be123c" stroke="#4c0519" stroke-width="1.8"/>
                    <circle cx="80" cy="70" r="7.5" fill="#e11d48" stroke="#4c0519" stroke-width="1.8"/>
                </svg>
SVG;

            // #18: Pastel Dulce con Nube y Sol (Mami Tomoe & Nagisa / Salón de Té)
            case 'sweet_cake':
                return <<<SVG
                <svg width="{$size}" height="{$size}" viewBox="0 0 100 100" class="cutie-emblem-svg {$extraClass}">
                    <!-- Sol Dorado -->
                    <circle cx="70" cy="64" r="13" fill="#fde047" stroke="#f59e0b" stroke-width="2"/>
                    <!-- Rebanada de Pastel -->
                    <polygon points="18,46 62,30 62,68 18,76" fill="#fbcfe8" stroke="#f472b6" stroke-width="2"/>
                    <polygon points="18,54 62,40 62,50 18,62" fill="#fde047"/>
                    <polygon points="18,62 62,50 62,60 18,70" fill="#bae6fd"/>
                    <!-- Glaseado Blanco y Crema -->
                    <path d="M16 46 Q26 36 40 34 Q52 28 64 30 Q64 42 54 40 Q44 46 34 42 Q24 50 16 46 Z" fill="#ffffff" stroke="#e2e8f0" stroke-width="1.8"/>
                    <circle cx="52" cy="26" r="8" fill="#f9a8d4"/>
                    <circle cx="48" cy="22" r="3" fill="#6366f1"/>
                    <circle cx="55" cy="23" r="3" fill="#4f46e5"/>
                    <!-- Nube Rizada Delantera -->
                    <path d="M36 80 Q42 68 54 70 Q62 60 72 68 Q82 68 84 80 Z" fill="#ffffff" stroke="#f9a8d4" stroke-width="2"/>
                </svg>
SVG;

            // #19: Reloj de Arena Celestial con Planetas (Homura Akemi / Escudo Temporal)
            case 'celestial_hourglass':
                return <<<SVG
                <svg width="{$size}" height="{$size}" viewBox="0 0 100 100" class="cutie-emblem-svg {$extraClass}">
                    <!-- Anillo de Constelación y Planetas -->
                    <ellipse cx="50" cy="54" rx="38" ry="14" fill="none" stroke="#fde047" stroke-width="1.8"/>
                    <circle cx="18" cy="50" r="6" fill="#c084fc"/>
                    <circle cx="80" cy="46" r="7.5" fill="#d8b4fe"/>
                    <!-- Bases Doradas del Reloj -->
                    <rect x="28" y="18" width="44" height="8" rx="4" fill="#fde68a" stroke="#d97706" stroke-width="2"/>
                    <rect x="28" y="78" width="44" height="8" rx="4" fill="#fde68a" stroke="#d97706" stroke-width="2"/>
                    <!-- Bulbos de Cristal y Arena Violeta -->
                    <path d="M32 26 C32 44, 46 48, 50 52 C54 48, 68 44, 68 26 Z" fill="#faf5ff" stroke="#e9d5ff" stroke-width="2"/>
                    <path d="M36 34 C38 44, 46 47, 50 50 C54 47, 62 44, 64 34 Z" fill="#c084fc"/>
                    <path d="M50 52 C46 56, 32 60, 32 78 L68 78 C68 60, 54 56, 50 52 Z" fill="#faf5ff" stroke="#e9d5ff" stroke-width="2"/>
                    <path d="M35 78 C38 68, 46 66, 50 64 C54 66, 62 68, 65 78 Z" fill="#e9d5ff"/>
                    <polygon points="50,8 52,14 58,16 52,18 50,22 48,18 42,16 48,14" fill="#fde047"/>
                </svg>
SVG;

            // #20: Espiral Hipnótica B/N con Poción y Hongo (Alucinación del Laberinto / Charlotte)
            case 'hypno_poison':
                return <<<SVG
                <svg width="{$size}" height="{$size}" viewBox="0 0 100 100" class="cutie-emblem-svg {$extraClass}">
                    <!-- Disco Hipnótico Blanco y Negro -->
                    <circle cx="62" cy="46" r="26" fill="#18181b" stroke="#cbd5e1" stroke-width="2"/>
                    <circle cx="62" cy="46" r="20" fill="none" stroke="#f8fafc" stroke-width="3.5"/>
                    <circle cx="62" cy="46" r="12" fill="none" stroke="#f8fafc" stroke-width="3.5"/>
                    <circle cx="62" cy="46" r="5" fill="#f8fafc"/>
                    <!-- Botella de Poción Azul -->
                    <path d="M46 32 L54 32 L54 44 L66 74 C68 80, 62 84, 50 84 C38 84, 32 80, 34 74 L46 44 Z" fill="#38bdf8" stroke="#e0f2fe" stroke-width="2.2"/>
                    <rect x="47" y="26" width="6" height="6" fill="#a16207"/>
                    <!-- Hongo Azul Moteado -->
                    <path d="M26 56 L22 80 C22 84, 30 84, 30 80 L28 56 Z" fill="#bae6fd" stroke="#0284c7" stroke-width="1.8"/>
                    <path d="M10 56 C10 38, 44 38, 44 56 Z" fill="#60a5fa" stroke="#0284c7" stroke-width="2"/>
                    <circle cx="22" cy="46" r="3" fill="#e0f2fe"/>
                    <circle cx="32" cy="50" r="2.5" fill="#e0f2fe"/>
                </svg>
SVG;

            // #21: Cartas de Picas y Corona Real (Oktavia / Cortejo del Teatro)
            case 'spades_crown':
                return <<<SVG
                <svg width="{$size}" height="{$size}" viewBox="0 0 100 100" class="cutie-emblem-svg {$extraClass}">
                    <!-- Cartas de Picas Traseras -->
                    <rect x="14" y="30" width="32" height="46" rx="4" transform="rotate(-22 30 53)" fill="#e2e8f0" stroke="#475569" stroke-width="2"/>
                    <rect x="54" y="30" width="32" height="46" rx="4" transform="rotate(22 70 53)" fill="#e2e8f0" stroke="#475569" stroke-width="2"/>
                    <!-- Gran Pica Negra Central -->
                    <path d="M50 34 C50 34, 24 54, 24 68 C24 78, 36 82, 44 74 L40 88 L60 88 L56 74 C64 82, 76 78, 76 68 C76 54, 50 34, 50 34 Z" fill="#1e293b" stroke="#94a3b8" stroke-width="2.2"/>
                    <!-- Corona Real -->
                    <polygon points="34,38 38,20 46,30 50,18 54,30 62,20 66,38" fill="#fbbf24" stroke="#9f1239" stroke-width="2"/>
                    <ellipse cx="50" cy="31" rx="3" ry="4.5" fill="#e11d48"/>
                </svg>
SVG;

            // #25: Sombrero de Bruja con Rosas Blancas y Calavera Fantasma (Bruja / Luto)
            case 'witch_hat_skull':
                return <<<SVG
                <svg width="{$size}" height="{$size}" viewBox="0 0 100 100" class="cutie-emblem-svg {$extraClass}">
                    <!-- Calavera Fantasma Flotante -->
                    <path d="M28 46 C22 36, 22 20, 34 20 C44 20, 44 34, 36 42 Z" fill="#f1f5f9" stroke="#94a3b8" stroke-width="1.8"/>
                    <circle cx="30" cy="28" r="2.5" fill="#1e293b"/>
                    <circle cx="37" cy="26" r="2.5" fill="#1e293b"/>
                    <!-- Copa y Ala del Sombrero de Bruja -->
                    <ellipse cx="52" cy="72" rx="38" ry="14" transform="rotate(8 52 72)" fill="#4c1d95" stroke="#31102f" stroke-width="2.4"/>
                    <path d="M28 66 L58 18 C64 16, 70 22, 66 28 L74 68 Z" fill="#5b21b6" stroke="#31102f" stroke-width="2.4"/>
                    <!-- Cinta Rosa Marchita y Rosas Blancas -->
                    <path d="M30 62 Q52 68 72 64" fill="none" stroke="#f472b6" stroke-width="5"/>
                    <circle cx="56" cy="65" r="7" fill="#f8fafc" stroke="#94a3b8" stroke-width="1.6"/>
                    <circle cx="68" cy="67" r="6.5" fill="#f8fafc" stroke="#94a3b8" stroke-width="1.6"/>
                    <polygon points="76,24 78,29 83,31 78,33 76,38 74,33 69,31 74,29" fill="#fde047"/>
                </svg>
SVG;

            // #24: Cetro de Cristal de Corazón Facetado con Corona y Moño (Puella Magi Default)
            case 'crystal_wand':
            default:
                return <<<SVG
                <svg width="{$size}" height="{$size}" viewBox="0 0 100 100" class="cutie-emblem-svg {$extraClass}">
                    <!-- Bastón Blanco Diagonal -->
                    <line x1="48" y1="54" x2="82" y2="88" stroke="#ffffff" stroke-width="5" stroke-linecap="round"/>
                    <!-- Corazón de Cristal Facetado Rosa -->
                    <path d="M46 64 C46 64, 18 52, 20 32 C22 20, 36 18, 46 30 C56 18, 70 20, 72 32 C74 52, 46 64, 46 64 Z" fill="#f472b6" stroke="#db2777" stroke-width="2.2"/>
                    <!-- Facetas Geométricas Internas -->
                    <polygon points="46,30 32,26 26,40 46,46" fill="#fbcfe8" opacity="0.75"/>
                    <polygon points="46,30 60,26 66,40 46,46" fill="#f9a8d4" opacity="0.6"/>
                    <polygon points="26,40 46,46 46,64" fill="#ec4899" opacity="0.7"/>
                    <!-- Coronita Dorada Inclinada -->
                    <polygon points="18,26 20,14 27,20 32,12 35,22" fill="#fde047" stroke="#d97706" stroke-width="1.5"/>
                    <!-- Moño Pastel en el Bastón -->
                    <path d="M64 70 L52 76 L58 84 Z M64 70 L76 62 L72 74 Z" fill="#fef08a" stroke="#eab308" stroke-width="1.6"/>
                    <circle cx="64" cy="70" r="3.5" fill="#fde047"/>
                </svg>
SVG;
        }
    }
}
