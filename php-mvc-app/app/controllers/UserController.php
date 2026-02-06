<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/User.php';

/**
 * Controlador UserController - Gestión de usuarios
 */
class UserController extends Controller {
    private $userModel;
    
    public function __construct() {
        parent::__construct();
        $this->userModel = new User();
        
        // Requerir autenticación para todas las acciones de este controlador
        $this->requireAuth();
    }
    
    /**
     * Listar todos los usuarios
     */
    public function index() {
        $users = $this->userModel->all();
        $flash = $this->getFlash();
        
        $this->view('users.index', [
            'users' => $users,
            'flash' => $flash,
            'title' => 'Lista de Usuarios'
        ]);
    }
    
    /**
     * Mostrar formulario de creación
     */
    public function create() {
        $this->view('users.create', [
            'title' => 'Crear Usuario',
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }
    
    /**
     * Guardar nuevo usuario
     */
    public function store() {
        $this->validateCsrf();
        
        $data = [
            'name' => $this->input('name'),
            'email' => $this->input('email'),
            'password' => $this->input('password')
        ];
        
        $errors = $this->userModel->validate($data);
        
        if (!empty($errors)) {
            $this->view('users.create', [
                'errors' => $errors,
                'old' => $data,
                'title' => 'Crear Usuario',
                'csrf_token' => $this->generateCsrfToken()
            ]);
            return;
        }
        
        $this->userModel->create($data);
        $this->setFlash('success', 'Usuario creado correctamente');
        $this->redirect('?controller=user&action=index');
    }
    
    /**
     * Mostrar formulario de edición
     */
    public function edit() {
        $id = $this->query('id');
        $user = $this->userModel->find($id);
        
        if (!$user) {
            $this->setFlash('error', 'Usuario no encontrado');
            $this->redirect('?controller=user&action=index');
        }
        
        $this->view('users.edit', [
            'user' => $user,
            'title' => 'Editar Usuario',
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }
    
    /**
     * Actualizar usuario
     */
    public function update() {
        $this->validateCsrf();
        
        $id = $this->input('id');
        $data = [
            'name' => $this->input('name'),
            'email' => $this->input('email'),
            'password' => $this->input('password')
        ];
        
        $errors = $this->userModel->validate($data, $id);
        
        if (!empty($errors)) {
            $user = $this->userModel->find($id);
            $this->view('users.edit', [
                'errors' => $errors,
                'user' => array_merge($user, $data),
                'title' => 'Editar Usuario',
                'csrf_token' => $this->generateCsrfToken()
            ]);
            return;
        }
        
        $this->userModel->update($id, $data);
        $this->setFlash('success', 'Usuario actualizado correctamente');
        $this->redirect('?controller=user&action=index');
    }
    
    /**
     * Eliminar usuario
     */
    public function delete() {
        $this->validateCsrf();
        
        $id = $this->query('id');
        $user = $this->userModel->find($id);
        
        if (!$user) {
            $this->setFlash('error', 'Usuario no encontrado');
        } else {
            $this->userModel->delete($id);
            $this->setFlash('success', 'Usuario eliminado correctamente');
        }
        
        $this->redirect('?controller=user&action=index');
    }
    
    /**
     * Ver detalles de usuario
     */
    public function show() {
        $id = $this->query('id');
        $user = $this->userModel->find($id);
        
        if (!$user) {
            $this->setFlash('error', 'Usuario no encontrado');
            $this->redirect('?controller=user&action=index');
        }
        
        $this->view('users.show', [
            'user' => $user,
            'title' => 'Detalles del Usuario'
        ]);
    }
}
