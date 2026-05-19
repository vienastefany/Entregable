<?php
require_once 'models/Servicio.php';

class ServicioController {
    private $servicioModel;
    
    public function __construct() {
        $this->servicioModel = new Servicio();
    }
    
    public function index() {
        $servicios = $this->servicioModel->getAll();
        include 'views/servicios/index.php';
    }
    
    public function create() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->servicioModel->create(
                $_POST['nombre'],
                $_POST['descripcion'],
                $_POST['precio'],
                $_POST['categoria']
            );
            header('Location: ?controller=servicios');
            exit();
        }
        include 'views/servicios/create.php';
    }
    
    public function edit($id) {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->servicioModel->update(
                $id,
                $_POST['nombre'],
                $_POST['descripcion'],
                $_POST['precio'],
                $_POST['categoria']
            );
            header('Location: ?controller=servicios');
            exit();
        }
        $servicio = $this->servicioModel->getById($id);
        include 'views/servicios/edit.php';
    }
    
    public function toggleEstado($id) {
        $servicio = $this->servicioModel->getById($id);
        $this->servicioModel->toggleEstado($id, $servicio['estado']);
        header('Location: ?controller=servicios');
        exit();
    }
}
?>