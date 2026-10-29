<?php
/**
 * Vista principal del RPG (estilo JRPG clásico).
 * Variables esperadas: $bootData (array), $roleTheme (array)
 */
$h = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es" data-role="<?= $h($roleTheme['key']) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Madoka Magica · Crónicas del Laberinto</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700;900&family=Cinzel:wght@500;700;800&family=Plus+Jakarta+Sans:wght@400;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/rpg.css?v=<?= filemtime(__DIR__ . '/../../assets/css/rpg.css') ?>">
</head>
<body>
<div id="game" data-role="<?= $h($roleTheme['key']) ?>" data-scene="loading">

    <!-- Capas globales de fondo/ambiente -->
    <div id="bgLayer" class="bg-layer"></div>
    <canvas id="fxCanvas" class="fx-canvas"></canvas>
    <div class="screen-flash" id="screenFlash"></div>

    <!-- ============ CARGA DE ASSETS ============ -->
    <section id="scene-loading" class="scene active">
        <div class="loading-box win">
            <div class="loading-emblem" id="loadingEmblem"></div>
            <h1 class="game-logo">Madoka Magica</h1>
            <div class="game-sub">Crónicas del Laberinto</div>
            <div class="load-bar"><div class="load-fill" id="loadFill"></div></div>
            <div class="load-text" id="loadText">Cargando assets…</div>
        </div>
    </section>

    <!-- ============ TÍTULO ============ -->
    <section id="scene-title" class="scene">
        <div class="title-wrap">
            <div class="title-gem" id="titleGem"></div>
            <h1 class="game-logo big">Madoka Magica</h1>
            <div class="game-sub big">Crónicas del Laberinto · Walpurgisnacht: Rising</div>
            <div class="win title-menu" id="titleMenu"></div>
            <div class="title-hint">↑ ↓ para elegir · Enter para confirmar · clic / toque también funciona</div>
        </div>
        <a class="back-link" href="../madoka_magica/index.php"><i class="fas fa-book-open"></i> Códice</a>
    </section>

    <!-- ============ MAPA / MENÚ PRINCIPAL ============ -->
    <section id="scene-hub" class="scene">
        <div class="hub-grid">
            <div class="win hub-map">
                <div class="win-title"><i class="fas fa-map"></i> Laberintos de las Brujas</div>
                <div class="act-list" id="actList"></div>
            </div>
            <div class="hub-side">
                <div class="win hub-menu">
                    <div class="win-title"><i class="fas fa-gem"></i> Menú</div>
                    <div id="hubMenu"></div>
                </div>
                <div class="win hub-party" id="hubParty"></div>
                <div class="win hub-info" id="hubInfo"></div>
            </div>
        </div>
    </section>

    <!-- ============ EXPLORACIÓN ============ -->
    <section id="scene-field" class="scene">
        <div class="field-top win">
            <div class="field-loc" id="fieldLoc"></div>
            <div class="field-alert"><span>ALERTA DE BRUJA</span><div class="alert-bar"><div id="alertFill"></div></div></div>
            <button class="btn-ff small" id="fieldMenuBtn"><i class="fas fa-bars"></i> Menú</button>
        </div>
        <div class="field-stage">
            <canvas id="fieldCanvas"></canvas>
        </div>
        <div class="win field-msg" id="fieldMsg">Usa las flechas / WASD para avanzar. Enter para interactuar.</div>
        <div class="dpad" id="dpad">
            <button data-dir="up">▲</button><button data-dir="left">◀</button><button data-dir="act">●</button><button data-dir="right">▶</button><button data-dir="down">▼</button>
        </div>
    </section>

    <!-- ============ BATALLA ============ -->
    <section id="scene-battle" class="scene">
        <div class="battle-banner win" id="battleBanner"></div>
        <div class="battle-field">
            <div class="enemy-zone" id="enemyZone"></div>
            <div class="ally-zone" id="allyZone"></div>
            <div class="hand-cursor" id="handCursor">☞</div>
            <div class="popup-layer" id="popupLayer"></div>
        </div>
        <div class="battle-bottom">
            <div class="win battle-left" id="battleLeft"></div>
            <div class="win battle-status" id="battleStatus"></div>
        </div>
    </section>

    <!-- ============ VENTANAS EMERGENTES ============ -->
    <div id="modalRoot" class="modal-root"></div>
    <div id="toastRoot" class="toast-root"></div>

    <!-- Botones flotantes globales -->
    <div class="float-ctrls">
        <button class="btn-ff icon" id="btnMute" title="Música"><i class="fas fa-volume-high"></i></button>
        <button class="btn-ff icon" id="btnFull" title="Pantalla completa"><i class="fas fa-expand"></i></button>
    </div>
</div>

<script>
window.RPG_BOOT = <?= json_encode($bootData, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
window.RPG_API = 'index.php?action=api';
</script>
<script src="assets/js/rpg_assets.js?v=<?= filemtime(__DIR__ . '/../../assets/js/rpg_assets.js') ?>"></script>
<script src="assets/js/rpg_engine.js?v=<?= filemtime(__DIR__ . '/../../assets/js/rpg_engine.js') ?>"></script>
</body>
</html>
