<?php
/**
 * ==============================================================================
 * CONTROLADOR DE AUTENTICACIÓN (CASCARÓN)
 * ==============================================================================
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController {
    /**
     * Muestra la vista del formulario de inicio de sesión
     */
    public function login(): void {
        // TODO [FASE 3]: Cargar vista de login si no hay sesión activa
        $this->render('auth/login');
    }

    /**
     * Procesa la autenticación del usuario
     */
    public function authenticate(): void {
        // TODO [FASE 3]: Validar $_POST['username'] y $_POST['password'] usando password_verify()
        header('Location: index.php?action=index');
        exit;
    }

    /**
     * Registra un nuevo usuario en la base de datos
     */
    public function register(): void {
        // TODO [FASE 3]: Crear usuario con password_hash($pass, PASSWORD_BCRYPT)
        header('Location: index.php?action=login');
        exit;
    }

    /**
     * Cierra la sesión activa
     */
    public function logout(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = [];
        session_destroy();
        header('Location: index.php?action=login');
        exit;
    }

    /**
     * Cambia el rol activo del usuario actual
     */
    public function switchRole(): void {
        // TODO [FASE 3]: Cambiar rol en $_SESSION y en la base de datos
        header('Location: index.php?action=index');
        exit;
    }
}
