<?php
require_once 'models/Empleado.php';

class EmpleadoController {
    private $empleadoModel;
    
    public function __construct() {
        $this->empleadoModel = new Empleado();
    }
    
    public function index() {
        $empleados = $this->empleadoModel->getAll();
        include 'views/empleados/index.php';
    }
    
    public function create() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->empleadoModel->create(
                $_POST['nombre'],
                $_POST['rol'],
                $_POST['telefono'],
                $_POST['correo']
            );
            header('Location: ?controller=empleados');
            exit();
        }
        include 'views/empleados/create.php';
    }
    
    public function edit($id) {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->empleadoModel->update(
                $id,
                $_POST['nombre'],
                $_POST['rol'],
                $_POST['telefono'],
                $_POST['correo']
            );
            header('Location: ?controller=empleados');
            exit();
        }
        $empleado = $this->empleadoModel->getById($id);
        include 'views/empleados/edit.php';
    }
    
    public function delete($id) {
        $this->empleadoModel->delete($id);
        header('Location: ?controller=empleados');
        exit();
    }
}
?>