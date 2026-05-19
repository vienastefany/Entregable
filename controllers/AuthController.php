<?php

class AuthController {

    private $usuarioModel;

    public function __construct() {

        $this->usuarioModel = new Usuario();
    }

    // MOSTRAR LOGIN
    public function showLogin() {
        // Verifica que esta línea apunte al archivo correcto
        include __DIR__ . '/../views/auth/login.php';
    }

    // MOSTRAR REGISTER
    public function showRegister() {
        include __DIR__ . '/../views/auth/register.php';
    }

    // LOGIN
    public function login() {

        if($_SERVER['REQUEST_METHOD'] !== 'POST') {

            header('Location: ?controller=auth&action=showLogin');
            exit();
        }

        $correo = trim($_POST['correo'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if(empty($correo) || empty($password)) {

            header('Location: ?controller=auth&action=showLogin&error=Completa todos los campos');
            exit();
        }

        $user = $this->usuarioModel->login($correo, $password);

        if($user) {

            $_SESSION['usuario_id'] = $user['id_usuario'];
            $_SESSION['usuario_nombre'] = $user['nombre'];
            $_SESSION['usuario_rol'] = $user['rol'];

            header('Location: ?controller=dashboard');
            exit();
        }

        header('Location: ?controller=auth&action=showLogin&error=Correo o contraseña incorrectos');
        exit();
    }

    // REGISTRO
    public function register() {

        if($_SERVER['REQUEST_METHOD'] !== 'POST') {

            header('Location: ?controller=auth&action=showRegister');
            exit();
        }

        $nombre = trim($_POST['username'] ?? '');
        $correo = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if(empty($nombre) || empty($correo) || empty($password)) {

            header('Location: ?controller=auth&action=showRegister&error=Completa todos los campos');
            exit();
        }

        if($this->usuarioModel->existsByCorreo($correo)) {

            header('Location: ?controller=auth&action=showRegister&error=El correo ya existe');
            exit();
        }

        $created = $this->usuarioModel->create($nombre, $correo, $password);

        if($created) {

            header('Location: ?controller=auth&action=showLogin&success=Registro exitoso');
            exit();
        }

        header('Location: ?controller=auth&action=showRegister&error=No se pudo registrar');
        exit();
    }

    // LOGOUT
    public function logout() {

        session_destroy();

        header('Location: ?controller=auth&action=showLogin');
        exit();
    }
}
?>