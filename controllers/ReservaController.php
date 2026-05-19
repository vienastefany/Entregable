<?php
require_once 'models/Reserva.php';
require_once 'models/Cliente.php';
require_once 'models/Servicio.php';
require_once 'models/Empleado.php';
require_once 'models/Pago.php';

class ReservaController {
    private $reservaModel;
    private $clienteModel;
    private $servicioModel;
    private $empleadoModel;
    private $pagoModel;

    public function __construct() {
        $this->reservaModel = new Reserva();
        $this->clienteModel = new Cliente();
        $this->servicioModel = new Servicio();
        $this->empleadoModel = new Empleado();
        $this->pagoModel = new Pago();
    }

    // Listar reservas
    public function index() {
        $fecha = $_GET['fecha'] ?? date('Y-m-d');
        $estado = $_GET['estado'] ?? '';
        $reservas = $this->reservaModel->getAllWithFilters($fecha, $estado);
        include __DIR__ . '/../views/reservas/index.php';
    }

    // Mostrar formulario de crear
    public function create() {
        $clientes = $this->clienteModel->getAll();
        $servicios = $this->servicioModel->getActive();
        $empleados = $this->empleadoModel->getAll();
        include __DIR__ . '/../views/reservas/create.php';
    }

    // Guardar nueva reserva
    public function store() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id_cliente = $_POST['id_cliente'];
            $id_servicio = $_POST['id_servicio'];
            $id_empleado = $_POST['id_empleado'];
            $fecha = $_POST['fecha'];
            $hora = $_POST['hora'];

            // Verificar disponibilidad
            if(!$this->reservaModel->checkDisponibilidad($fecha, $hora, $id_empleado)) {
                $_SESSION['mensaje'] = "El empleado ya tiene una reserva en ese horario";
                $_SESSION['mensaje_tipo'] = "error";
                header('Location: ?controller=reservas&action=create');
                exit();
            }

            if($this->reservaModel->create($id_cliente, $id_servicio, $id_empleado, $fecha, $hora)) {
                $_SESSION['mensaje'] = "Reserva creada exitosamente";
                $_SESSION['mensaje_tipo'] = "success";
            } else {
                $_SESSION['mensaje'] = "Error al crear la reserva";
                $_SESSION['mensaje_tipo'] = "error";
            }
            
            header('Location: ?controller=reservas');
            exit();
        }
    }

    // Mostrar formulario de editar
    public function edit($id = null) {
        if($id === null) {
            $id = $_GET['id'] ?? null;
        }
        
        if(!$id) {
            $_SESSION['mensaje'] = "ID de reserva no especificado";
            $_SESSION['mensaje_tipo'] = "error";
            header('Location: ?controller=reservas');
            exit();
        }
        
        $reserva = $this->reservaModel->getById($id);
        if(!$reserva) {
            $_SESSION['mensaje'] = "Reserva no encontrada";
            $_SESSION['mensaje_tipo'] = "error";
            header('Location: ?controller=reservas');
            exit();
        }
        
        $clientes = $this->clienteModel->getAll();
        $servicios = $this->servicioModel->getActive();
        $empleados = $this->empleadoModel->getAll();
        include __DIR__ . '/../views/reservas/edit.php';
    }

    // Actualizar reserva
    public function update($id = null) {
        if($id === null) {
            $id = $_GET['id'] ?? null;
        }
        
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id_cliente = $_POST['id_cliente'];
            $id_servicio = $_POST['id_servicio'];
            $id_empleado = $_POST['id_empleado'];
            $fecha = $_POST['fecha'];
            $hora = $_POST['hora'];
            $estado = $_POST['estado'];

            // Verificar disponibilidad (excluyendo esta reserva)
            if(!$this->reservaModel->checkDisponibilidad($fecha, $hora, $id_empleado, $id)) {
                $_SESSION['mensaje'] = "El empleado ya tiene una reserva en ese horario";
                $_SESSION['mensaje_tipo'] = "error";
                header('Location: ?controller=reservas&action=edit&id=' . $id);
                exit();
            }

            if($this->reservaModel->update($id, $id_cliente, $id_servicio, $id_empleado, $fecha, $hora, $estado)) {
                $_SESSION['mensaje'] = "Reserva actualizada exitosamente";
                $_SESSION['mensaje_tipo'] = "success";
            } else {
                $_SESSION['mensaje'] = "Error al actualizar la reserva";
                $_SESSION['mensaje_tipo'] = "error";
            }
            
            header('Location: ?controller=reservas');
            exit();
        }
    }

    // Cambiar estado
    public function changeStatus($id = null) {
        if($id === null) {
            $id = $_GET['id'] ?? null;
        }
        
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $estado = $_POST['estado'];
            
            if($this->reservaModel->updateEstado($id, $estado)) {
                // Si la reserva se marca como atendida, registrar pago automático
                if($estado == 'atendido') {
                    $reserva = $this->reservaModel->getById($id);
                    $this->pagoModel->create($id, $reserva['precio'], 'efectivo');
                }
                
                $_SESSION['mensaje'] = "Estado actualizado exitosamente";
                $_SESSION['mensaje_tipo'] = "success";
            } else {
                $_SESSION['mensaje'] = "Error al actualizar el estado";
                $_SESSION['mensaje_tipo'] = "error";
            }
            
            header('Location: ?controller=reservas');
            exit();
        }
    }

    // Eliminar reserva
    public function delete($id = null) {
        if($id === null) {
            $id = $_GET['id'] ?? null;
        }
        
        if($this->reservaModel->delete($id)) {
            $_SESSION['mensaje'] = "Reserva eliminada exitosamente";
            $_SESSION['mensaje_tipo'] = "success";
        } else {
            $_SESSION['mensaje'] = "Error al eliminar la reserva";
            $_SESSION['mensaje_tipo'] = "error";
        }
        header('Location: ?controller=reservas');
        exit();
    }
}
?>