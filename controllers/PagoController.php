<?php
require_once 'models/Pago.php';

class PagoController {
    private $pagoModel;
    
    public function __construct() {
        $this->pagoModel = new Pago();
    }
    
    public function index() {
        $pagos = $this->pagoModel->getAll();
        include 'views/pagos/index.php';
    }
    
    public function reportes() {
        $pagos_por_fecha = $this->pagoModel->getPagosPorFecha();
        include 'views/pagos/reportes.php';
    }
}
?>