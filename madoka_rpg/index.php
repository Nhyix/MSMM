<?php
/**
 * MADOKA MAGICA: LABYRINTH OF KAITEN // TACTICAL RPG
 * Punto de entrada principal del proyecto RPG (c:\xampp\htdocs\madoka_rpg)
 */

declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $parts = explode('\\', $relativeClass);
    if (count($parts) > 1) {
        $parts[0] = strtolower($parts[0]);
    }
    $file = $baseDir . implode('/', $parts) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Controllers\RpgController;

$action = $_GET['action'] ?? 'index';
$controller = new RpgController();

if ($action === 'api') {
    $controller->api();
    exit;
}

$controller->index();
