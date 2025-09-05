<?php
session_start();
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $db;
    private $user;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
    }

    public function register($username, $password) {
        // Validaciones
        if (empty(trim($username)) || empty(trim($password))) {
            return ['success' => false, 'message' => 'Usuario y contraseña son requeridos'];
        }

        if (strlen($username) < 3) {
            return ['success' => false, 'message' => 'El usuario debe tener al menos 3 caracteres'];
        }

        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'La contraseña debe tener al menos 6 caracteres'];
        }

        // Verificar si el usuario ya existe
        if ($this->user->userExists($username)) {
            return ['success' => false, 'message' => 'El usuario ya existe'];
        }

        $this->user->username = htmlspecialchars(strip_tags(trim($username)));
        $this->user->password = $password;
        
        if ($this->user->register()) {
            return ['success' => true, 'message' => '¡Usuario registrado exitosamente!'];
        } else {
            return ['success' => false, 'message' => 'Error al registrar usuario'];
        }
    }

    public function login($username, $password) {
        // Validaciones
        if (empty(trim($username)) || empty(trim($password))) {
            return ['success' => false, 'message' => 'Usuario y contraseña son requeridos'];
        }

        $this->user->username = htmlspecialchars(strip_tags(trim($username)));
        $this->user->password = $password;
        
        $user = $this->user->login();
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['login_time'] = time();
            return ['success' => true, 'message' => '¡Bienvenido!'];
        }
        
        return ['success' => false, 'message' => 'Usuario o contraseña incorrectos'];
    }

    public function logout() {
        session_destroy();
        header("Location: /views/auth/login.php?message=logged_out");
        exit;
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header("Location: /views/auth/login.php?message=login_required");
            exit;
        }
    }
}

// Manejar logout via GET
if (isset($_GET['logout']) && $_GET['logout'] == 1) {
    $auth = new AuthController();
    $auth->logout();
}