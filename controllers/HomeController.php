<?php
class HomeController {
    
    public function index() {
        // Verificar si está logueado
        if(isset($_SESSION['usuario_id'])) {
            header('Location: ?controller=dashboard');
            exit();
        }
        
        // Mostrar página de inicio pública
        include __DIR__ . '/../views/home.php';
    }
}
?>