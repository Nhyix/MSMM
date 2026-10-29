<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Madoka Magica: Crónicas del Laberinto // JRPG</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/rpg.css">
</head>
<body>
    <div id="game-viewport">
        <!-- Escena: Pantalla de Título -->
        <section id="scene-title" class="scene active">
            <div class="ff-window" style="text-align: center; max-width: 450px;">
                <h1 style="margin-bottom: 0.5rem; color: #ffd700;">Madoka Magica</h1>
                <p style="color: #94a3b8; margin-bottom: 1.5rem;">Crónicas del Laberinto · JRPG Cascarón</p>
                <div style="font-size: 1.2rem; cursor: pointer;">
                    <span class="cursor-finger">☞</span> [Iniciar Nueva Partida]
                </div>
            </div>
            <div style="margin-top: 2rem;">
                <a href="../madoka_magica/index.php" style="color: #cbd5e1; text-decoration: none;">
                    <i class="fas fa-book-open"></i> Volver al Códice
                </a>
            </div>
        </section>

        <!-- Escena: Hub de Mitakihara -->
        <section id="scene-hub" class="scene">
            <div class="ff-window">
                <h2>Mitakihara Hub</h2>
                <!-- TODO [FASE 6]: Menú de selección de laberintos y tienda de Kyubey -->
            </div>
        </section>

        <!-- Escena: Laberinto / Mazmorra -->
        <section id="scene-field" class="scene">
            <!-- TODO [FASE 6]: Cuadrícula de laberinto y niebla de guerra -->
        </section>

        <!-- Escena: Combate ATB -->
        <section id="scene-battle" class="scene">
            <!-- TODO [FASE 6]: Sistema de combate ATB estilo Final Fantasy -->
        </section>
    </div>

    <script>
        window.RPG_BOOT = <?= json_encode($bootData ?? [], JSON_UNESCAPED_UNICODE) ?>;
        window.RPG_API = 'index.php?action=api';
    </script>
    <script src="assets/js/rpg_assets.js"></script>
    <script src="assets/js/rpg_engine.js"></script>
</body>
</html>
