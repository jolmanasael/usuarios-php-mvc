<?php
require_once __DIR__ . '/Controller.php';

/**
 * Controlador HomeController - Página principal
 */
class HomeController extends Controller {
    
    public function __construct() {
        parent::__construct();
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    }
    
    /**
     * Página de inicio
     */
    public function index() {
        $flash = $this->getFlash();
        
        $this->view('home', [
            'title' => 'Bienvenido a MVC PHP',
            'flash' => $flash,
            'currentUser' => $this->getCurrentUser()
        ]);
    }
    
    /**
     * Página de error 404
     */
    public function error404() {
        http_response_code(404);
        $this->view('errors.404', [
            'title' => 'Página no encontrada'
        ]);
    }
}
