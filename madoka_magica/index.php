<?php
/**
 * MAHOU SHOUJO MADOKA MAGICA // WALPURGISNACHT: RISING (KAITEN)
 * Punto de entrada principal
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

use App\Controllers\AuthController;
use App\Controllers\CharacterController;

$action = $_GET['action'] ?? 'index';

// Rutas de Autenticación y Cambio de Rol
if (in_array($action, ['login', 'authenticate', 'register', 'logout', 'switch_role'], true)) {
    $auth = new AuthController();
    switch ($action) {
        case 'login':
            $auth->login();
            break;
        case 'authenticate':
            $auth->authenticate();
            break;
        case 'register':
            $auth->register();
            break;
        case 'logout':
            $auth->logout();
            break;
        case 'switch_role':
            $auth->switchRole();
            break;
    }
    exit;
}

// Rutas Protegidas (El constructor de CharacterController verifica la sesión activa)
$controller = new CharacterController();

switch ($action) {
    case 'index':
        $controller->index();
        break;

    case 'witches':
        $controller->witches();
        break;

    case 'create':
        $controller->create();
        break;

    case 'store':
        $controller->store();
        break;

    case 'show':
        $controller->show();
        break;

    case 'edit':
        $controller->edit();
        break;

    case 'update':
        $controller->update();
        break;

    case 'delete':
        $controller->delete();
        break;

    case 'purify':
        $controller->purify();
        break;

    case 'corrupt':
        $controller->corrupt();
        break;

    case 'walpurgis':
        $controller->walpurgis();
        break;

    case 'reset':
        $controller->reset();
        break;

    default:
        $controller->index();
        break;
}
