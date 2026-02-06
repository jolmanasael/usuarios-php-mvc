<?php
/**
 * Clase Controller - Clase base para todos los controladores
 */
abstract class Controller {
    protected $viewPath;
    protected $layout = 'main';
    
    public function __construct() {
        $this->viewPath = __DIR__ . '/../views/';
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    /**
     * Verificar si el usuario está autenticado
     * Redirige al login si no lo está
     */
    protected function requireAuth() {
        if (!$this->isLoggedIn()) {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            $this->setFlash('error', 'Debes iniciar sesión para acceder a esta página');
            $this->redirect('?controller=auth&action=login');
        }
    }
    
    /**
     * Verificar si el usuario es administrador
     */
    protected function requireAdmin() {
        $this->requireAuth();
        if (!$this->isAdmin()) {
            $this->setFlash('error', 'No tienes permisos para acceder a esta página');
            $this->redirect('?');
        }
    }
    
    /**
     * Verificar si hay un usuario logueado
     */
    protected function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
    
    /**
     * Verificar si el usuario es administrador
     */
    protected function isAdmin() {
        return $this->isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }
    
    /**
     * Obtener datos del usuario actual
     */
    protected function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        return [
            'id' => $_SESSION['user_id'] ?? null,
            'name' => $_SESSION['user_name'] ?? null,
            'email' => $_SESSION['user_email'] ?? null,
            'role' => $_SESSION['user_role'] ?? null
        ];
    }
    
    /**
     * Renderizar una vista
     */
    protected function view($view, $data = []) {
        // Extraer datos para la vista
        extract($data);
        
        // Capturar el contenido de la vista
        $viewFile = $this->viewPath . str_replace('.', '/', $view) . '.php';
        
        if (!file_exists($viewFile)) {
            die("Vista no encontrada: {$view}");
        }
        
        ob_start();
        require $viewFile;
        $content = ob_get_clean();
        
        // Cargar el layout
        $layoutFile = $this->viewPath . 'layouts/' . $this->layout . '.php';
        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }
    
    /**
     * Renderizar vista parcial (sin layout)
     */
    protected function partial($view, $data = []) {
        extract($data);
        $viewFile = $this->viewPath . str_replace('.', '/', $view) . '.php';
        
        if (file_exists($viewFile)) {
            require $viewFile;
        }
    }
    
    /**
     * Redireccionar a otra URL
     */
    protected function redirect($url) {
        header("Location: {$url}");
        exit;
    }
    
    /**
     * Enviar respuesta JSON
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    /**
     * Obtener datos POST
     */
    protected function input($key = null, $default = null) {
        if ($key === null) {
            return $_POST;
        }
        return $_POST[$key] ?? $default;
    }
    
    /**
     * Obtener datos GET
     */
    protected function query($key = null, $default = null) {
        if ($key === null) {
            return $_GET;
        }
        return $_GET[$key] ?? $default;
    }
    
    /**
     * Establecer mensaje flash
     */
    protected function setFlash($type, $message) {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }
    
    /**
     * Obtener y limpiar mensaje flash
     */
    protected function getFlash() {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
    
    /**
     * Validar token CSRF
     */
    protected function validateCsrf() {
        $token = $this->input('_csrf_token');
        if (!$token || $token !== ($_SESSION['csrf_token'] ?? null)) {
            die('Token CSRF inválido');
        }
    }
    
    /**
     * Generar token CSRF
     */
    protected function generateCsrfToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}
