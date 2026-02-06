<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/User.php';

/**
 * Controlador AuthController - Autenticación de usuarios
 */
class AuthController extends Controller {
    private $userModel;
    
    public function __construct() {
        parent::__construct();
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        $this->userModel = new User();
    }
    
    /**
     * Mostrar formulario de login
     */
    public function login() {
        // Si ya está logueado, redirigir al inicio
        if ($this->isLoggedIn()) {
            $this->redirect('?');
        }
        
        $this->view('auth.login', [
            'title' => 'Iniciar Sesión',
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }
    
    /**
     * Procesar login
     */
    public function authenticate() {
        $this->validateCsrf();
        
        $email = $this->input('email');
        $password = $this->input('password');
        
        $errors = [];
        
        // Validar campos
        if (empty($email)) {
            $errors['email'] = 'El email es obligatorio';
        }
        
        if (empty($password)) {
            $errors['password'] = 'La contraseña es obligatoria';
        }
        
        // Intentar autenticar si no hay errores de validación
        if (empty($errors)) {
            $user = $this->userModel->authenticate($email, $password);
            
            if ($user) {
                // Login exitoso - crear sesión
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['logged_in'] = true;
                
                $this->setFlash('success', 'Bienvenido, ' . htmlspecialchars($user['name']) . '!');
                $this->redirect('?');
            } else {
                $errors['general'] = 'Email o contraseña incorrectos';
            }
        }
        
        // Login fallido - mostrar errores
        $this->view('auth.login', [
            'errors' => $errors,
            'old' => ['email' => $email],
            'title' => 'Iniciar Sesión',
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }
    
    /**
     * Cerrar sesión
     */
    public function logout() {
        $this->validateCsrf();
        
        // Destruir todas las variables de sesión
        $_SESSION = [];
        
        // Destruir la cookie de sesión
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
        
        // Destruir la sesión
        session_destroy();
        
        // Iniciar nueva sesión para mensajes flash
        session_start();
        
        $this->setFlash('success', 'Has cerrado sesión correctamente');
        $this->redirect('?controller=auth&action=login');
    }
    
    /**
     * Mostrar formulario de registro
     */
    public function register() {
        // Si ya está logueado, redirigir al inicio
        if ($this->isLoggedIn()) {
            $this->redirect('?');
        }
        
        $this->view('auth.register', [
            'title' => 'Crear Cuenta',
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }
    
    /**
     * Procesar registro
     */
    public function store() {
        $this->validateCsrf();
        
        $data = [
            'name' => $this->input('name'),
            'email' => $this->input('email'),
            'password' => $this->input('password'),
            'role' => 'user' // Los nuevos registros son usuarios normales
        ];
        
        $errors = $this->userModel->validate($data);
        
        // Validar confirmación de contraseña
        $passwordConfirm = $this->input('password_confirm');
        if ($data['password'] !== $passwordConfirm) {
            $errors['password_confirm'] = 'Las contraseñas no coinciden';
        }
        
        if (!empty($errors)) {
            $this->view('auth.register', [
                'errors' => $errors,
                'old' => $data,
                'title' => 'Crear Cuenta',
                'csrf_token' => $this->generateCsrfToken()
            ]);
            return;
        }
        
        // Crear usuario
        $userId = $this->userModel->create($data);
        
        // Auto-login después del registro
        $user = $this->userModel->find($userId);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['logged_in'] = true;
        
        $this->setFlash('success', 'Cuenta creada exitosamente. ¡Bienvenido!');
        $this->redirect('?');
    }
    
    /**
     * Verificar si el usuario está logueado
     */
    public function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
    
    /**
     * Verificar si el usuario es administrador
     */
    public function isAdmin() {
        return $this->isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }
    
    /**
     * Obtener datos del usuario actual
     */
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'],
            'email' => $_SESSION['user_email'],
            'role' => $_SESSION['user_role']
        ];
    }
}
