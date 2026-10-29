<?php
use App\Config\Config;
$action = $_GET['action'] ?? 'index';
$currentRealm = $activeRealm ?? ($_SESSION['active_realm'] ?? 'puella_magi');
$isWitchRealm = ($currentRealm === 'witch');
$roleTheme = Config::getRoleTheme($currentUser ?? null);
$roleKey = !empty($currentUser) ? $roleTheme['role_key'] : 'madoka';
?>
<!DOCTYPE html>
<html lang="es" data-section="<?= htmlspecialchars($currentRealm) ?>" data-role="<?= htmlspecialchars($roleKey) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | ' : '' ?><?= $isWitchRealm ? 'EL SEPULCRO DE LAS ESPERANZAS // BRUJAS' : htmlspecialchars($roleTheme['sanctuary_title']) ?></title>
    
    <!-- Google Fonts & Font Awesome Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700;900&family=Cinzel:wght@500;600;700;800&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Mono:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="<?= $isWitchRealm ? 'realm-witch-body' : 'realm-puella-body' ?> role-<?= htmlspecialchars($roleKey) ?>-body">

    <!-- Shared SVG Filters -->
    <svg width="0" height="0" style="position:absolute;pointer-events:none;">
        <defs>
            <filter id="cardboardShadow" x="-20%" y="-20%" width="150%" height="150%">
                <feDropShadow dx="5" dy="8" stdDeviation="4" flood-color="#000000" flood-opacity="0.88"/>
            </filter>
        </defs>
    </svg>

    <!-- Interactive Particle Canvas (Adaptado al Rol y a la Sección) -->
    <canvas id="labyrinthCanvas"></canvas>

    <!-- Viñeta de Claustrofobia y Lluvia Oscura exclusiva para la Sección de Brujas -->
    <?php if ($isWitchRealm): ?>
        <div class="witch-claustrophobia-vignette" aria-hidden="true"></div>
        <div class="witch-whisper-watermark" aria-hidden="true">
            <span class="whisper-line whisper-1">YO ERA TAN TONTA... TAN, TAN TONTA...</span>
            <span class="whisper-line whisper-2">NADIE VENDRÁ A SALVARTE</span>
            <span class="whisper-line whisper-3">TODA ESPERANZA TERMINA EN MALDICIÓN</span>
            <span class="whisper-line whisper-4">ESTÁS COMPLETAMENTE SOLA</span>
        </div>
    <?php endif; ?>

    <!-- Rotating Rune Circle & Walpurgisnacht Gear -->
    <div class="ambient-rune-circle" aria-hidden="true"></div>
    <div class="ambient-walpurgis-gear" aria-hidden="true"></div>

    <!-- ==================================================================
         FIGURAS DE CARTÓN ANIMADAS (Cambia según el Rol y entre Esperanza/Luto)
         ================================================================== -->
    <div class="cardboard-theater-stage" aria-hidden="true">
        <div class="cardboard-top-valance"></div>

        <?php if (!$isWitchRealm): ?>
            <?php if ($roleKey === 'kyubey'): ?>
                <!-- FIGURAS DE CARTÓN ESPECIALES PARA ROL KYUBEY (BLANCO, ROSA Y AZUL) -->
                <div class="hanging-puppet puppet-left">
                    <svg viewBox="0 0 150 290" class="puppet-svg">
                        <g filter="url(#cardboardShadow)">
                            <line x1="75" y1="0" x2="75" y2="65" stroke="#38bdf8" stroke-width="2.5" stroke-dasharray="5 3"/>
                            <polygon points="22,70 128,70 138,230 12,230" fill="#ffffff" stroke="#ff6bb5" stroke-width="4" stroke-dasharray="8 4"/>
                            <!-- Orejas blancas y rosas de Kyubey con anillos flotantes -->
                            <polygon points="45,118 16,78 58,104" fill="#ffffff" stroke="#ff6bb5" stroke-width="2.5"/>
                            <polygon points="105,118 134,78 92,104" fill="#ffffff" stroke="#ff6bb5" stroke-width="2.5"/>
                            <ellipse cx="30" cy="96" rx="12" ry="5" fill="none" stroke="#38bdf8" stroke-width="3"/>
                            <ellipse cx="120" cy="96" rx="12" ry="5" fill="none" stroke="#38bdf8" stroke-width="3"/>
                            <ellipse cx="75" cy="132" rx="34" ry="26" fill="#ffffff" stroke="#38bdf8" stroke-width="3"/>
                            <circle cx="62" cy="129" r="5.5" fill="#ec4899"/>
                            <circle cx="88" cy="129" r="5.5" fill="#ec4899"/>
                            <path d="M68 142 Q75 148 82 142" fill="none" stroke="#ec4899" stroke-width="2.5"/>
                            <polygon points="75,168 92,190 75,212 58,190" fill="#38bdf8" stroke="#ff6bb5" stroke-width="2.5"/>
                            <text x="75" y="255" text-anchor="middle" fill="#0284c7" font-family="serif" font-weight="bold" font-size="11">✦ INCUBADOR ✦</text>
                        </g>
                    </svg>
                </div>

                <div class="hanging-puppet puppet-right">
                    <svg viewBox="0 0 150 290" class="puppet-svg puppet-delay">
                        <g filter="url(#cardboardShadow)">
                            <line x1="75" y1="0" x2="75" y2="68" stroke="#ff6bb5" stroke-width="2.5" stroke-dasharray="5 3"/>
                            <polygon points="75,52 135,105 122,235 28,235 15,105" fill="#f0f9ff" stroke="#38bdf8" stroke-width="4" stroke-dasharray="7 4"/>
                            <circle cx="75" cy="130" r="28" fill="#ffffff" stroke="#ff6bb5" stroke-width="3"/>
                            <polygon points="75,106 94,130 75,154 56,130" fill="#ff6bb5" stroke="#38bdf8" stroke-width="2"/>
                            <circle cx="75" cy="190" r="16" fill="#bae6fd" stroke="#0284c7" stroke-width="2.5"/>
                            <text x="75" y="255" text-anchor="middle" fill="#ec4899" font-family="serif" font-weight="bold" font-size="11">✦ CONTRATO ✦</text>
                        </g>
                    </svg>
                </div>
            <?php else: ?>
                <!-- FIGURAS DE CARTÓN COLGANTES: SECCIÓN CHICAS MÁGICAS -->
                <div class="hanging-puppet puppet-left">
                    <svg viewBox="0 0 150 290" class="puppet-svg">
                        <g filter="url(#cardboardShadow)">
                            <line x1="75" y1="0" x2="75" y2="65" stroke="#fde047" stroke-width="2.5" stroke-dasharray="5 3"/>
                            <polygon points="75,50 135,105 120,235 30,235 15,105" fill="#fdf2f8" stroke="#db2777" stroke-width="4" stroke-dasharray="7 4"/>
                            <path d="M35 120 Q75 75 115 120" fill="none" stroke="#f59e0b" stroke-width="5"/>
                            <circle cx="75" cy="140" r="24" fill="#ff6bb5" stroke="#be185d" stroke-width="3"/>
                            <polygon points="75,120 88,140 75,160 62,140" fill="#ffffff"/>
                            <path d="M48 180 L102 180 L94 215 L56 215 Z" fill="#fef08a" stroke="#b45309" stroke-width="3"/>
                            <path d="M102 186 Q116 195 100 206" fill="none" stroke="#b45309" stroke-width="3"/>
                            <text x="75" y="260" text-anchor="middle" fill="#ffd166" font-family="serif" font-weight="bold" font-size="11">✦ MITAKIHARA ✦</text>
                        </g>
                    </svg>
                </div>

                <div class="hanging-puppet puppet-right">
                    <svg viewBox="0 0 150 290" class="puppet-svg puppet-delay">
                        <g filter="url(#cardboardShadow)">
                            <line x1="75" y1="0" x2="75" y2="70" stroke="#ff85c2" stroke-width="2.5" stroke-dasharray="5 3"/>
                            <polygon points="25,75 125,75 138,225 12,225" fill="#fff1f2" stroke="#f472b6" stroke-width="4" stroke-dasharray="8 4"/>
                            <polygon points="45,120 20,85 58,108" fill="#ffffff" stroke="#be185d" stroke-width="2.5"/>
                            <polygon points="105,120 130,85 92,108" fill="#ffffff" stroke="#be185d" stroke-width="2.5"/>
                            <ellipse cx="75" cy="135" rx="34" ry="26" fill="#ffffff" stroke="#db2777" stroke-width="3"/>
                            <circle cx="62" cy="132" r="5.5" fill="#e11d48"/>
                            <circle cx="88" cy="132" r="5.5" fill="#e11d48"/>
                            <path d="M68 145 Q75 151 82 145" fill="none" stroke="#9d174d" stroke-width="2.5"/>
                            <polygon points="75,172 90,192 75,212 60,192" fill="#38bdf8" stroke="#0369a1" stroke-width="2.5"/>
                            <text x="75" y="255" text-anchor="middle" fill="#ff85c2" font-family="serif" font-weight="bold" font-size="11">✦ ESPERANZA ✦</text>
                        </g>
                    </svg>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <?php if ($roleKey === 'kyubey'): ?>
                <!-- FIGURAS DE CARTÓN FUNERARIAS DE KYUBEY EN SECCIÓN BRUJAS (BLANCO, ROSA Y AZUL CELESTE) -->
                <div class="hanging-puppet puppet-left">
                    <svg viewBox="0 0 160 330" class="puppet-svg witch-mourning-sway">
                        <g filter="url(#cardboardShadow)">
                            <line x1="80" y1="0" x2="74" y2="75" stroke="#38bdf8" stroke-width="2.5" stroke-dasharray="6 2"/>
                            <line x1="84" y1="0" x2="78" y2="75" stroke="#ff6bb5" stroke-width="1.5"/>
                            <polygon points="76,65 138,98 124,258 32,264 18,104" fill="#ffffff" stroke="#38bdf8" stroke-width="3.5" stroke-dasharray="10 5 3 5"/>
                            <!-- Silueta de Kyubey recolectando una Grief Seed rota -->
                            <polygon points="48,112 22,78 60,100" fill="#ffffff" stroke="#ff6bb5" stroke-width="2.5"/>
                            <polygon points="104,112 130,78 92,100" fill="#ffffff" stroke="#ff6bb5" stroke-width="2.5"/>
                            <ellipse cx="34" cy="92" rx="11" ry="4.5" fill="none" stroke="#38bdf8" stroke-width="2.5"/>
                            <ellipse cx="118" cy="92" rx="11" ry="4.5" fill="none" stroke="#38bdf8" stroke-width="2.5"/>
                            <circle cx="76" cy="122" r="24" fill="#f8fafc" stroke="#ff6bb5" stroke-width="2.5"/>
                            <circle cx="67" cy="120" r="4.5" fill="#ec4899"/>
                            <circle cx="85" cy="120" r="4.5" fill="#ec4899"/>
                            <path d="M67 125 L66 142" stroke="#38bdf8" stroke-width="2.2"/>
                            <path d="M85 125 L86 144" stroke="#ff6bb5" stroke-width="2.2"/>
                            <polygon points="76,148 112,222 40,226" fill="#f0f9ff" stroke="#38bdf8" stroke-width="2.5"/>
                            <circle cx="76" cy="186" r="10" fill="#ff6bb5" stroke="#0284c7" stroke-width="2"/>
                            <path d="M76 186 L58 172 M76 186 L94 172 M76 186 L56 196 M76 186 L96 196" stroke="#0284c7" stroke-width="1.8"/>
                            <text x="76" y="284" text-anchor="middle" fill="#0284c7" font-family="serif" font-style="italic" font-weight="bold" font-size="10.5">«Cosecha de Entropía»</text>
                            <text x="76" y="300" text-anchor="middle" fill="#ec4899" font-family="monospace" font-weight="bold" font-size="9.5">CUOTA // 100%</text>
                        </g>
                    </svg>
                </div>

                <div class="hanging-puppet puppet-right">
                    <svg viewBox="0 0 160 330" class="puppet-svg witch-mourning-sway puppet-delay">
                        <g filter="url(#cardboardShadow)">
                            <line x1="80" y1="0" x2="80" y2="75" stroke="#ff6bb5" stroke-width="2.5" stroke-dasharray="4 4"/>
                            <polygon points="24,74 136,70 142,256 18,262" fill="#fff0f7" stroke="#ff6bb5" stroke-width="3.5" stroke-dasharray="12 4 4 4"/>
                            <ellipse cx="80" cy="132" rx="28" ry="36" fill="#ffffff" stroke="#38bdf8" stroke-width="3"/>
                            <polyline points="80,96 72,118 88,134 70,152 82,168" fill="none" stroke="#ec4899" stroke-width="3"/>
                            <circle cx="76" cy="184" r="3.5" fill="#38bdf8"/>
                            <circle cx="82" cy="202" r="4.5" fill="#ffffff" stroke="#ec4899" stroke-width="2"/>
                            <circle cx="78" cy="222" r="3" fill="#0284c7"/>
                            <line x1="42" y1="238" x2="118" y2="238" stroke="#38bdf8" stroke-width="2"/>
                            <text x="80" y="284" text-anchor="middle" fill="#ec4899" font-family="serif" font-style="italic" font-weight="bold" font-size="10.5">«Gema Convertida»</text>
                            <text x="80" y="300" text-anchor="middle" fill="#0284c7" font-family="monospace" font-weight="bold" font-size="9.5">GRIEF SEED // KYUBEY</text>
                        </g>
                    </svg>
                </div>
            <?php else: ?>
                <!-- FIGURAS DE CARTÓN FUNERARIAS SINCRONIZADAS AL COLOR DEL ROL EN SECCIÓN BRUJAS -->
                <div class="hanging-puppet puppet-left">
                    <svg viewBox="0 0 160 330" class="puppet-svg witch-mourning-sway">
                        <g filter="url(#cardboardShadow)">
                            <line x1="80" y1="0" x2="74" y2="75" stroke="var(--accent-purple)" stroke-width="2.5" stroke-dasharray="6 2"/>
                            <line x1="84" y1="0" x2="78" y2="75" stroke="var(--accent-pink)" stroke-width="1.5"/>
                            <polygon points="76,65 138,98 124,258 32,264 18,104" fill="var(--bg-secondary)" stroke="var(--accent-pink)" stroke-width="3" stroke-dasharray="10 5 3 5"/>
                            <circle cx="74" cy="116" r="24" fill="var(--text-main)" stroke="var(--accent-purple)" stroke-width="2.5"/>
                            <ellipse cx="65" cy="114" rx="4" ry="5" fill="#09090b"/>
                            <ellipse cx="83" cy="114" rx="4" ry="5" fill="#09090b"/>
                            <path d="M65 119 L64 138" stroke="var(--accent-cyan)" stroke-width="2.5"/>
                            <path d="M83 119 L84 140" stroke="var(--accent-pink)" stroke-width="2.5"/>
                            <polygon points="74,140 112,222 36,226" fill="var(--bg-deep)" stroke="var(--accent-purple)" stroke-width="2.5"/>
                            <circle cx="74" cy="182" r="9" fill="var(--accent-pink)"/>
                            <path d="M74 182 L56 168 M74 182 L92 168 M74 182 L54 192 M74 182 L94 192" stroke="var(--accent-gold)" stroke-width="1.8"/>
                            <text x="76" y="284" text-anchor="middle" fill="var(--text-muted)" font-family="serif" font-style="italic" font-size="10.5">«Yo era tan tonta...»</text>
                            <text x="76" y="300" text-anchor="middle" fill="var(--accent-pink)" font-family="monospace" font-size="9.5">SIN SALVACIÓN</text>
                        </g>
                    </svg>
                </div>

                <div class="hanging-puppet puppet-right">
                    <svg viewBox="0 0 160 330" class="puppet-svg witch-mourning-sway puppet-delay">
                        <g filter="url(#cardboardShadow)">
                            <line x1="80" y1="0" x2="80" y2="75" stroke="var(--accent-gold)" stroke-width="2.5" stroke-dasharray="4 4"/>
                            <polygon points="24,74 136,70 142,256 18,262" fill="var(--bg-secondary)" stroke="var(--accent-crimson)" stroke-width="3" stroke-dasharray="12 4 4 4"/>
                            <ellipse cx="80" cy="132" rx="28" ry="36" fill="var(--bg-deep)" stroke="var(--accent-pink)" stroke-width="3"/>
                            <polyline points="80,96 72,118 88,134 70,152 82,168" fill="none" stroke="var(--accent-gold)" stroke-width="3"/>
                            <circle cx="76" cy="184" r="3.5" fill="var(--accent-pink)"/>
                            <circle cx="82" cy="202" r="4.5" fill="var(--bg-deep)" stroke="var(--accent-gold)" stroke-width="1.5"/>
                            <circle cx="78" cy="222" r="3" fill="var(--accent-cyan)"/>
                            <line x1="42" y1="238" x2="118" y2="238" stroke="var(--accent-purple)" stroke-width="2"/>
                            <text x="80" y="284" text-anchor="middle" fill="var(--text-muted)" font-family="serif" font-style="italic" font-size="10.5">«Estás completamente sola»</text>
                            <text x="80" y="300" text-anchor="middle" fill="var(--accent-gold)" font-family="monospace" font-size="9.5">GRIEF SEED // 100%</text>
                        </g>
                    </svg>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <!-- Top Navigation Bar (Compacta en una sola fila) -->
    <header class="karmic-nav" id="mainKarmicHeader">
        <div class="container karmic-nav-inner">
            <div class="brand-wrapper">
                <a href="index.php?action=index&realm=<?= htmlspecialchars($currentRealm) ?>" class="brand-link">
                    <div class="soulgem-brand-emblem">
                        <?= Config::renderCutieEmblemSvg($isWitchRealm ? ($roleTheme['witch_emblem_key'] ?? 'witch_hat_skull') : $roleTheme['emblem_key'], 38) ?>
                    </div>
                    <div>
                        <div class="brand-title">
                            <?= $isWitchRealm ? htmlspecialchars($roleTheme['witch_title'] ?? 'SEPULCRO DEL LABERINTO') : htmlspecialchars($roleTheme['sanctuary_title']) ?>
                            <span class="kaiten-tag"><?= $isWitchRealm ? htmlspecialchars($roleTheme['witch_tag'] ?? 'ESPERANZAS MARCHITAS') : htmlspecialchars($roleTheme['sanctuary_tag']) ?></span>
                        </div>
                        <div class="brand-subtitle">
                            <?= $isWitchRealm ? 'PALETA: ' . strtoupper(htmlspecialchars($roleTheme['palette_name'])) : 'SINCRONIZADO CON: ' . strtoupper(htmlspecialchars($roleTheme['palette_name'])) ?>
                        </div>
                    </div>
                </a>
            </div>

            <?php if (!empty($currentUser)): ?>
                <!-- Selector Principal de las Dos Secciones -->
                <div class="realm-section-switcher">
                    <a href="index.php?action=index&realm=puella_magi" 
                       class="realm-switch-pill pill-puella <?= (!$isWitchRealm && $action === 'index') ? 'active' : '' ?>">
                        <i class="fas fa-wand-magic-sparkles"></i>
                        <span>Chicas Mágicas</span>
                    </a>
                    <a href="index.php?action=witches" 
                       class="realm-switch-pill pill-witch <?= ($isWitchRealm && in_array($action, ['index', 'witches'])) ? 'active' : '' ?>">
                        <i class="fas fa-heart-crack"></i>
                        <span>Brujas</span>
                    </a>
                </div>

                <nav>
                    <ul class="nav-links">
                        <li>
                            <a href="index.php?action=create&realm=<?= htmlspecialchars($currentRealm) ?>" class="nav-item-link btn-contract-highlight <?= ($action === 'create') ? 'active' : '' ?>">
                                <i class="fas <?= $isWitchRealm ? 'fa-skull' : 'fa-feather-pointed' ?>"></i>
                                <?= $isWitchRealm ? 'Registrar Caída' : 'Nuevo Contrato' ?>
                            </a>
                        </li>
                        <li>
                            <a href="index.php?action=walpurgis" class="nav-item-link <?= ($action === 'walpurgis') ? 'active' : '' ?>">
                                <i class="fas fa-dharmachakra fa-spin"></i> Walpurgisnacht
                            </a>
                        </li>
                        <li>
                            <a href="../madoka_rpg/index.php" class="nav-item-link">
                                <i class="fas fa-gamepad"></i> Jugar RPG
                            </a>
                        </li>
                        <li>
                            <a href="index.php?action=reset" class="nav-item-link" onclick="return confirm('⏳ ¿Girar el Escudo de Homura para rebobinar el tiempo al origen de la historia?');" title="Rebobinar Línea Temporal">
                                <i class="fas fa-clock-rotate-left"></i> Rebobinar
                            </a>
                        </li>
                    </ul>
                </nav>

                <div class="nav-controls-group">
                    <button type="button" class="btn-magical btn-timestop" id="timeStopBtn" title="Activar Escudo Temporal de Homura">
                        <i class="fas fa-hourglass-half"></i> ¡DETENER TIEMPO!
                    </button>

                    <button type="button" class="sound-toggle-btn" id="soundToggle" title="Activar/Silenciar Caja Musical">
                        <i class="fas fa-music"></i> <span id="soundToggleLabel">AUDIO: ON</span>
                    </button>

                    <div class="user-session-badge">
                        <span class="user-soul-dot"></span>
                        <span class="user-name-txt" title="<?= htmlspecialchars($currentUser['role_title'] ?? '') ?>">
                            <?= htmlspecialchars($currentUser['display_name']) ?>
                        </span>
                        <a href="index.php?action=logout" class="logout-mini-btn" title="Cerrar Sesión">
                            <i class="fas fa-right-from-bracket"></i> Salir
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="nav-controls-group">
                    <button type="button" class="sound-toggle-btn" id="soundToggle">
                        <i class="fas fa-music"></i> <span id="soundToggleLabel">CAJA MUSICAL: ON</span>
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </header>

    <?php if (!empty($currentUser)): ?>
    <!-- Barra de Resonancia Cromática de Rol y Conmutador Rápido de Portadora (Fuera del sticky nav para no tapar contenido) -->
    <div class="role-theme-bar">
        <div class="container role-theme-bar-inner">
            <div class="role-active-info">
                <div class="role-color-swatches" title="Colores predominantes del rol activo">
                    <?php foreach ($roleTheme['colors_preview'] as $hex): ?>
                        <span class="role-swatch-dot" style="background: <?= htmlspecialchars($hex) ?>;"></span>
                    <?php endforeach; ?>
                </div>
                <span class="role-theme-label">
                    <strong>ROL ACTIVO:</strong> <?= htmlspecialchars($roleTheme['role_label']) ?>
                    <span class="role-palette-pill"><?= htmlspecialchars($roleTheme['palette_name']) ?></span>
                </span>
            </div>

            <div class="role-quick-switcher">
                <span class="role-switch-caption">CAMBIAR ROL / PALETA:</span>
                <a href="index.php?action=switch_role&role=kyubey&realm=<?= htmlspecialchars($currentRealm) ?>" 
                   class="role-chip chip-kyubey <?= $roleKey === 'kyubey' ? 'active' : '' ?>" 
                   title="Kyubey: Blanco, Rosa y Azul Celeste">
                    👁️ Kyubey
                </a>
                <a href="index.php?action=switch_role&role=madoka&realm=<?= htmlspecialchars($currentRealm) ?>" 
                   class="role-chip chip-madoka <?= $roleKey === 'madoka' ? 'active' : '' ?>" 
                   title="Madoka: Rosa Sakura, Blanco y Oro">
                    🌸 Madoka
                </a>
                <a href="index.php?action=switch_role&role=homura&realm=<?= htmlspecialchars($currentRealm) ?>" 
                   class="role-chip chip-homura <?= $roleKey === 'homura' ? 'active' : '' ?>" 
                   title="Homura: Violeta Abisal, Plata y Carmesí">
                    ⏳ Homura
                </a>
                <a href="index.php?action=switch_role&role=mami&realm=<?= htmlspecialchars($currentRealm) ?>" 
                   class="role-chip chip-mami <?= $roleKey === 'mami' ? 'active' : '' ?>" 
                   title="Mami: Ámbar Dorado y Crema">
                    ☕ Mami
                </a>
                <a href="index.php?action=switch_role&role=sayaka&realm=<?= htmlspecialchars($currentRealm) ?>" 
                   class="role-chip chip-sayaka <?= $roleKey === 'sayaka' ? 'active' : '' ?>" 
                   title="Sayaka: Azul Zafiro y Celeste">
                    🎻 Sayaka
                </a>
                <a href="index.php?action=switch_role&role=kyoko&realm=<?= htmlspecialchars($currentRealm) ?>" 
                   class="role-chip chip-kyoko <?= $roleKey === 'kyoko' ? 'active' : '' ?>" 
                   title="Kyoko: Rojo Carmesí y Fuego">
                    🍎 Kyoko
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Cinta Decorativa de Runas / Lamentos -->
    <div class="rune-ticker-bar">
        <div class="rune-ticker-track">
            <?php if ($isWitchRealm): ?>
                <span>🥀 <?= strtoupper(htmlspecialchars($roleTheme['witch_title'] ?? 'SEPULCRO DEL LABERINTO')) ?> • PALETA ACTIVA: <?= strtoupper(htmlspecialchars($roleTheme['palette_name'])) ?> • <?= strtoupper(htmlspecialchars($roleTheme['witch_quote'])) ?> • «YO ERA TAN TONTA... TAN, TAN TONTA...» 🥀</span>
                <span>🥀 <?= strtoupper(htmlspecialchars($roleTheme['witch_title'] ?? 'SEPULCRO DEL LABERINTO')) ?> • PALETA ACTIVA: <?= strtoupper(htmlspecialchars($roleTheme['palette_name'])) ?> • <?= strtoupper(htmlspecialchars($roleTheme['witch_quote'])) ?> • «YO ERA TAN TONTA... TAN, TAN TONTA...» 🥀</span>
            <?php else: ?>
                <span>✦ <?= strtoupper(htmlspecialchars($roleTheme['sanctuary_title'])) ?> • PALETA ACTIVA: <?= strtoupper(htmlspecialchars($roleTheme['palette_name'])) ?> • <?= strtoupper(htmlspecialchars($roleTheme['quote'])) ?> ✦</span>
                <span>✦ <?= strtoupper(htmlspecialchars($roleTheme['sanctuary_title'])) ?> • PALETA ACTIVA: <?= strtoupper(htmlspecialchars($roleTheme['palette_name'])) ?> • <?= strtoupper(htmlspecialchars($roleTheme['quote'])) ?> ✦</span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Main Content Container -->
    <main class="container main-stage">
        
        <?php if (!empty($flash)): ?>
            <div class="alert-magical alert-magical-<?= htmlspecialchars($flash['type']) ?>">
                <div class="alert-content">
                    <?php if ($flash['type'] === 'success'): ?>
                        <i class="fas fa-wand-sparkles" style="font-size: 1.3rem;"></i>
                    <?php elseif ($flash['type'] === 'danger'): ?>
                        <i class="fas fa-heart-crack" style="font-size: 1.3rem;"></i>
                    <?php else: ?>
                        <i class="fas fa-gem" style="font-size: 1.3rem;"></i>
                    <?php endif; ?>
                    <span><?= htmlspecialchars($flash['message']) ?></span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="alert-close-btn">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        <?php endif; ?>
