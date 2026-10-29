<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Madoka Magica // Códice') ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="realm-<?= htmlspecialchars($realm ?? 'puella') ?>">
    <header class="karmic-nav">
        <div class="container karmic-nav-inner">
            <a href="index.php?action=index" class="brand-link" style="color: inherit; text-decoration: none; font-weight: bold;">
                <i class="fas fa-gem"></i> Códice de Mitakihara
            </a>
            <nav>
                <a href="index.php?action=index&realm=puella_magi" class="btn-magical">Chicas Mágicas</a>
                <a href="index.php?action=index&realm=witches" class="btn-magical">Brujas</a>
                <a href="../madoka_rpg/index.php" class="btn-magical"><i class="fas fa-gamepad"></i> RPG</a>
            </nav>
        </div>
    </header>
    <main class="container" style="padding: 2rem 0;">
