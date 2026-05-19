<?php
require_once 'models/Cliente.php';

class ClienteController {
    private $clienteModel;

    public function __construct() {
        $this->clienteModel = new Cliente();
    }

    // Listar clientes
    public function index() {
        $busqueda = $_GET['buscar'] ?? '';
        $clientes = $this->clienteModel->getAll($busqueda);
        include __DIR__ . '/../views/clientes/index.php';
    }

    // Mostrar formulario de crear
    public function create() {
        include __DIR__ . '/../views/clientes/create.php';
    }

    // Guardar nuevo cliente
    public function store() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre = $_POST['nombre'];
            $telefono = $_POST['telefono'];
            $correo = $_POST['correo'];
            $direccion = $_POST['direccion'];

            if($this->clienteModel->create($nombre, $telefono, $correo, $direccion)) {
                $_SESSION['mensaje'] = "Cliente registrado exitosamente";
                $_SESSION['mensaje_tipo'] = "success";
            } else {
                $_SESSION['mensaje'] = "Error al registrar cliente";
                $_SESSION['mensaje_tipo'] = "error";
            }
            
            header('Location: ?controller=clientes');
            exit();
        }
    }

    // Mostrar formulario de editar
    public function edit($id) {
        $cliente = $this->clienteModel->getById($id);
        if(!$cliente) {
            $_SESSION['mensaje'] = "Cliente no encontrado";
            $_SESSION['mensaje_tipo'] = "error";
            header('Location: ?controller=clientes');
            exit();
        }
        include __DIR__ . '/../views/clientes/edit.php';
    }

    // Actualizar cliente
    public function update($id) {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre = $_POST['nombre'];
            $telefono = $_POST['telefono'];
            $correo = $_POST['correo'];
            $direccion = $_POST['direccion'];

            if($this->clienteModel->update($id, $nombre, $telefono, $correo, $direccion)) {
                $_SESSION['mensaje'] = "Cliente actualizado exitosamente";
                $_SESSION['mensaje_tipo'] = "success";
            } else {
                $_SESSION['mensaje'] = "Error al actualizar cliente";
                $_SESSION['mensaje_tipo'] = "error";
            }
            
            header('Location: ?controller=clientes');
            exit();
        }
    }

    // Cambiar estado
    public function toggleEstado($id) {
        $cliente = $this->clienteModel->getById($id);
        if($cliente) {
            $this->clienteModel->toggleEstado($id, $cliente['estado']);
            $_SESSION['mensaje'] = "Estado del cliente actualizado";
            $_SESSION['mensaje_tipo'] = "success";
        }
        header('Location: ?controller=clientes');
        exit();
    }

    // Eliminar cliente
    public function delete($id) {
        if($this->clienteModel->delete($id)) {
            $_SESSION['mensaje'] = "Cliente eliminado exitosamente";
            $_SESSION['mensaje_tipo'] = "success";
        } else {
            $_SESSION['mensaje'] = "Error al eliminar cliente";
            $_SESSION['mensaje_tipo'] = "error";
        }
        header('Location: ?controller=clientes');
        exit();
    }
}
?>