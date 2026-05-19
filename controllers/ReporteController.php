<?php
require_once 'models/Reserva.php';
require_once 'models/Pago.php';
require_once 'models/Cliente.php';
require_once 'models/Servicio.php';

class ReporteController {
    private $reservaModel;
    private $pagoModel;
    private $clienteModel;
    private $servicioModel;
    
    public function __construct() {
        $this->reservaModel = new Reserva();
        $this->pagoModel = new Pago();
        $this->clienteModel = new Cliente();
        $this->servicioModel = new Servicio();
    }
    
    public function index() {
        // Reservas por estado
        $reservas_pendientes = $this->reservaModel->getPendientesCount();
        $atendidas_hoy = $this->reservaModel->getAtendidasHoy();
        
        // Ingresos del mes
        $ingresos_mes = $this->pagoModel->getIngresosDelMes();
        
        // Top servicios
        $servicios = $this->servicioModel->getAll();
        
        // Clientes activos vs inactivos
        $total_clientes = $this->clienteModel->getActiveCount();
        
        include 'views/reportes/index.php';
    }
}
?>