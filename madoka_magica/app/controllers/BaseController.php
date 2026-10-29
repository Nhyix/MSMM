<?php
namespace App\Controllers;

/**
 * Controlador Base
 * Gestiona la verificación de sesión, renderizado de vistas, redirecciones y mensajes temporales.
 */
abstract class BaseController {

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Comprueba si existe una sesión activa válida
     */
    protected function isAuthenticated(): bool {
        return isset($_SESSION['user']) && !empty($_SESSION['user']['id']);
    }

    /**
     * Obtiene los datos del usuario con sesión iniciada
     */
    protected function getCurrentUser(): ?array {
        return $_SESSION['user'] ?? null;
    }

    /**
     * Guardián de Sesión: Impide realizar cualquier acción si el usuario no ha iniciado sesión
     */
    protected function requireAuth(): void {
        if (!$this->isAuthenticated()) {
            $this->setFlash('danger', '🔒 Debes sellar tu identificación e iniciar sesión antes de cruzar la barrera o realizar cualquier acción.');
            $this->redirect('login');
        }
    }

    /**
     * Renderiza una vista con el layout general
     */
    protected function render(string $viewPath, array $data = []): void {
        extract($data);
        $flash = $this->getFlash();
        $currentUser = $this->getCurrentUser();
        $activeRealm = $data['activeRealm'] ?? ($_SESSION['active_realm'] ?? 'puella_magi');

        $viewFile   = dirname(__DIR__) . '/views/' . $viewPath . '.php';
        $headerFile = dirname(__DIR__) . '/views/layout/header.php';
        $footerFile = dirname(__DIR__) . '/views/layout/footer.php';

        if (!file_exists($viewFile)) {
            die("<div style='color:#ff6bb5;background:#0c0517;padding:20px;'>Error 404: El sendero solicitado no existe.</div>");
        }

        require $headerFile;
        require $viewFile;
        require $footerFile;
    }

    /**
     * Redirige hacia una acción de la aplicación
     */
    protected function redirect(string $action = 'index', array $params = []): void {
        $url = 'index.php?action=' . urlencode($action);
        if (!empty($params)) {
            $url .= '&' . http_build_query($params);
        }
        header("Location: " . $url);
        exit;
    }

    /**
     * Registra un mensaje temporal en la sesión
     */
    protected function setFlash(string $type, string $message): void {
        $_SESSION['flash'] = [
            'type'    => $type,
            'message' => $message
        ];
    }

    /**
     * Recupera y limpia el mensaje temporal de la sesión
     */
    protected function getFlash(): ?array {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
}
