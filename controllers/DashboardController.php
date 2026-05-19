<?php
class DashboardController {
    
    // Este es el método que se ejecuta por defecto
    public function index() {
        // Verificar sesión
        if(!isset($_SESSION['usuario_id'])) {
            header('Location: ?controller=auth&action=showLogin');
            exit();
        }
        
        // Aquí puedes cargar datos de la BD después
        $data = [
            'total_clientes' => 0,
            'reservas_pendientes' => 0,
            'atendidas_hoy' => 0,
            'ingresos_mes' => 0
        ];
        
        // Incluir la vista del dashboard
        include __DIR__ . '/../views/dashboard/index.php';
    }
}
?>