<?php
namespace App\Controllers;

use App\Models\UserModel;

/**
 * Controlador de Inicio de Sesión y Registro de Guardianes
 */
class AuthController extends BaseController {
    private UserModel $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = new UserModel();
    }

    /**
     * Muestra el portal de Inicio de Sesión / Contrato de Acceso
     */
    public function login(): void {
        if ($this->isAuthenticated()) {
            $this->redirect('index');
        }

        $this->render('auth/login', [
            'pageTitle'   => 'Umbral del Contrato // Iniciar Sesión',
            'activeRealm' => 'puella_magi',
            'errors'      => []
        ]);
    }

    /**
     * Verifica las credenciales enviadas por el formulario
     */
    public function authenticate(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('login');
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $this->render('auth/login', [
                'pageTitle'   => 'Umbral del Contrato // Iniciar Sesión',
                'activeRealm' => 'puella_magi',
                'errors'      => ['Por favor ingresa tu nombre de usuario y tu clave arcana.']
            ]);
            return;
        }

        $user = $this->userModel->authenticate($username, $password);
        if (!$user) {
            $this->render('auth/login', [
                'pageTitle'   => 'Umbral del Contrato // Iniciar Sesión',
                'activeRealm' => 'puella_magi',
                'errors'      => ['Las credenciales no resuenan con ninguna Soul Gem registrada.']
            ]);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = $user;
        $theme = \App\Config\Config::getRoleTheme($user);

        $this->setFlash('success', "✦ ¡Bienvenida, {$user['display_name']} ({$user['role_title']})! Interfaz sincronizada con los colores de tu alma: {$theme['palette_name']}.");
        $this->redirect('index');
    }

    /**
     * Permite cambiar rápidamente de rol/portadora estando con sesión iniciada para experimentar cada paleta cromática
     */
    public function switchRole(): void {
        $this->requireAuth();
        $role = strtolower(trim($_GET['role'] ?? 'madoka'));
        $allowed = ['madoka', 'homura', 'kyubey', 'mami', 'sayaka', 'kyoko'];
        if (!in_array($role, $allowed, true)) {
            $role = 'madoka';
        }

        $user = $this->userModel->getRoleUserByUsername($role);
        if ($user) {
            $_SESSION['user'] = $user;
            $theme = \App\Config\Config::getRoleTheme($user);
            $this->setFlash('success', "✦ Rol cambiado a {$user['display_name']} ({$user['role_title']}) • Paleta activa: {$theme['palette_name']}.");
        }

        $realm = $_GET['realm'] ?? ($_SESSION['active_realm'] ?? 'puella_magi');
        $this->redirect($realm === 'witch' ? 'witches' : 'index');
    }

    /**
     * Registra un nuevo Guardián del Contrato e inicia su sesión
     */
    public function register(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('login');
        }

        $username    = trim($_POST['reg_username'] ?? '');
        $displayName = trim($_POST['reg_display_name'] ?? '');
        $password    = $_POST['reg_password'] ?? '';
        $roleTitle   = trim($_POST['reg_role_title'] ?? 'Emisaria de la Ley de los Ciclos');
        $soulColor   = trim($_POST['reg_soul_color'] ?? 'Pink');

        $errors = [];
        if (strlen($username) < 3) {
            $errors[] = 'El identificador de usuario debe tener al menos 3 caracteres.';
        }
        if ($displayName === '') {
            $errors[] = 'Debes indicar tu Nombre de Portadora o Guardián.';
        }
        if (strlen($password) < 4) {
            $errors[] = 'La clave arcana debe contener al menos 4 caracteres.';
        }
        if ($this->userModel->findByUsername($username)) {
            $errors[] = 'Ese identificador ya pertenece a otra portadora en esta línea temporal.';
        }

        if (!empty($errors)) {
            $this->render('auth/login', [
                'pageTitle'   => 'Umbral del Contrato // Iniciar Sesión',
                'activeRealm' => 'puella_magi',
                'errors'      => $errors
            ]);
            return;
        }

        if ($this->userModel->register($username, $displayName, $password, $roleTitle, $soulColor)) {
            $user = $this->userModel->authenticate($username, $password);
            session_regenerate_id(true);
            $_SESSION['user'] = $user;
            $this->setFlash('success', "✦ ¡Tu Soul Gem ha despertado, {$displayName}! Has iniciado sesión exitosamente.");
            $this->redirect('index');
        } else {
            $this->setFlash('danger', 'No fue posible completar el ritual de registro.');
            $this->redirect('login');
        }
    }

    /**
     * Cierra la sesión activa y devuelve al umbral
     */
    public function logout(): void {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        session_start();
        $this->setFlash('info', '✨ Has cerrado tu sesión y sellado el acceso al santuario.');
        $this->redirect('login');
    }
}
