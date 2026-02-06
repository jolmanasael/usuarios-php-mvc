<?php
require_once __DIR__ . '/Model.php';

/**
 * Modelo User - Gestión de usuarios
 */
class User extends Model {
    protected $table = 'users';
    
    /**
     * Validar datos del usuario
     */
    public function validate($data, $id = null) {
        $errors = [];
        
        // Validar nombre
        if (empty($data['name'])) {
            $errors['name'] = 'El nombre es obligatorio';
        } elseif (strlen($data['name']) < 3) {
            $errors['name'] = 'El nombre debe tener al menos 3 caracteres';
        }
        
        // Validar email
        if (empty($data['email'])) {
            $errors['email'] = 'El email es obligatorio';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'El email no es válido';
        } else {
            // Verificar email único
            $stmt = $this->db->prepare("SELECT id FROM {$this->table} WHERE email = :email AND id != :id");
            $stmt->execute(['email' => $data['email'], 'id' => $id ?? 0]);
            if ($stmt->fetch()) {
                $errors['email'] = 'Este email ya está registrado';
            }
        }
        
        // Validar contraseña (solo en creación o si se proporciona)
        if ($id === null || !empty($data['password'])) {
            if (empty($data['password'])) {
                $errors['password'] = 'La contraseña es obligatoria';
            } elseif (strlen($data['password']) < 6) {
                $errors['password'] = 'La contraseña debe tener al menos 6 caracteres';
            }
        }
        
        return $errors;
    }
    
    /**
     * Crear usuario con contraseña hasheada
     */
    public function create($data) {
        if (!empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        $data['created_at'] = date('Y-m-d H:i:s');
        return parent::create($data);
    }
    
    /**
     * Actualizar usuario con contraseña hasheada
     */
    public function update($id, $data) {
        if (!empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']);
        }
        $data['updated_at'] = date('Y-m-d H:i:s');
        return parent::update($id, $data);
    }
    
    /**
     * Buscar usuario por email
     */
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }
    
    /**
     * Autenticar usuario
     */
    public function authenticate($email, $password) {
        $user = $this->findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}
