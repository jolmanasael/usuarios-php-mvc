<?php
/**
 * Punto de entrada de la aplicación MVC PHP
 */

// Configuración de errores (desactivar en producción)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Zona horaria
date_default_timezone_set('America/Mexico_City');

// Iniciar sesión
session_start();

// Autoloader simple
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../app/controllers/',
        __DIR__ . '/../app/models/',
        __DIR__ . '/../app/config/'
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

/**
 * Clase Router - Enrutador simple
 */
class Router {
    private $controller = 'Home';
    private $action = 'index';
    private $params = [];
    
    public function __construct() {
        $this->parseUrl();
    }
    
    /**
     * Parsear la URL y extraer controller, action y parámetros
     */
    private function parseUrl() {
        $controller = $_GET['controller'] ?? 'home';
        $action = $_GET['action'] ?? 'index';
        
        $this->controller = $this->formatName($controller) . 'Controller';
        $this->action = $this->formatAction($action);
        
        // Parámetros adicionales
        $this->params = $_GET;
        unset($this->params['controller'], $this->params['action']);
    }
    
    /**
     * Formatear nombre de clase (user -> User)
     */
    private function formatName($name) {
        return ucfirst(strtolower($name));
    }
    
    /**
     * Formatear nombre de acción (create -> create, store -> store)
     */
    private function formatAction($action) {
        return strtolower($action);
    }
    
    /**
     * Ejecutar el enrutamiento
     */
    public function dispatch() {
        $controllerFile = __DIR__ . '/../app/controllers/' . $this->controller . '.php';
        
        // Verificar si existe el controlador
        if (!file_exists($controllerFile)) {
            $this->handle404();
            return;
        }
        
        require_once $controllerFile;
        
        // Verificar si la clase existe
        if (!class_exists($this->controller)) {
            $this->handle404();
            return;
        }
        
        $controller = new $this->controller();
        
        // Verificar si el método existe
        if (!method_exists($controller, $this->action)) {
            $this->handle404();
            return;
        }
        
        // Llamar al método del controlador
        //call_user_func_array([$controller, $this->action], $this->params);

       // AHORA (corregido):
       call_user_func_array([$controller, $this->action], array_values($this->params));
    }
    
    /**
     * Manejar error 404
     */
    private function handle404() {
        require_once __DIR__ . '/../app/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->error404();
    }
}

// Iniciar el enrutador
$router = new Router();
$router->dispatch();
