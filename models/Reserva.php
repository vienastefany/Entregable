<?php
class Reserva {
    private $conn;
    private $table = "reservas";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Obtener todas las reservas con filtros
    public function getAllWithFilters($fecha = null, $estado = null) {
        $sql = "SELECT r.*, 
                       c.nombre as cliente_nombre, c.telefono as cliente_telefono,
                       s.nombre as servicio_nombre, s.precio,
                       e.nombre as empleado_nombre
                FROM {$this->table} r
                JOIN clientes c ON r.id_cliente = c.id_cliente
                JOIN servicios s ON r.id_servicio = s.id_servicio
                LEFT JOIN empleados e ON r.id_empleado = e.id_empleado
                WHERE 1=1";
        
        if($fecha) {
            $sql .= " AND r.fecha = :fecha";
        }
        if($estado) {
            $sql .= " AND r.estado = :estado";
        }
        
        $sql .= " ORDER BY r.fecha DESC, r.hora DESC";
        
        $stmt = $this->conn->prepare($sql);
        if($fecha) $stmt->bindParam(':fecha', $fecha);
        if($estado) $stmt->bindParam(':estado', $estado);
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener reservas por fecha específica
    public function getByDate($fecha) {
        $sql = "SELECT r.*, 
                       c.nombre as cliente_nombre,
                       s.nombre as servicio_nombre,
                       e.nombre as empleado_nombre
                FROM {$this->table} r
                JOIN clientes c ON r.id_cliente = c.id_cliente
                JOIN servicios s ON r.id_servicio = s.id_servicio
                LEFT JOIN empleados e ON r.id_empleado = e.id_empleado
                WHERE r.fecha = :fecha
                ORDER BY r.hora ASC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':fecha', $fecha);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener reserva por ID
    public function getById($id) {
        $sql = "SELECT r.*, 
                       c.nombre as cliente_nombre, c.telefono as cliente_telefono, c.correo as cliente_correo,
                       s.nombre as servicio_nombre, s.precio,
                       e.nombre as empleado_nombre
                FROM {$this->table} r
                JOIN clientes c ON r.id_cliente = c.id_cliente
                JOIN servicios s ON r.id_servicio = s.id_servicio
                LEFT JOIN empleados e ON r.id_empleado = e.id_empleado
                WHERE r.id_reserva = :id";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Contar reservas pendientes
    public function getPendientesCount() {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} 
                WHERE estado = 'pendiente' AND fecha >= CURDATE()";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    // Contar reservas atendidas hoy
    public function getAtendidasHoy() {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} 
                WHERE estado = 'atendido' AND fecha = CURDATE()";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    // Crear reserva
    public function create($id_cliente, $id_servicio, $id_empleado, $fecha, $hora) {
        $sql = "INSERT INTO {$this->table} (id_cliente, id_servicio, id_empleado, fecha, hora, estado) 
                VALUES (:id_cliente, :id_servicio, :id_empleado, :fecha, :hora, 'pendiente')";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id_cliente', $id_cliente);
        $stmt->bindParam(':id_servicio', $id_servicio);
        $stmt->bindParam(':id_empleado', $id_empleado);
        $stmt->bindParam(':fecha', $fecha);
        $stmt->bindParam(':hora', $hora);
        
        return $stmt->execute();
    }

    // Actualizar reserva
    public function update($id, $id_cliente, $id_servicio, $id_empleado, $fecha, $hora, $estado) {
        $sql = "UPDATE {$this->table} 
                SET id_cliente = :id_cliente, id_servicio = :id_servicio, 
                    id_empleado = :id_empleado, fecha = :fecha, 
                    hora = :hora, estado = :estado
                WHERE id_reserva = :id";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id_cliente', $id_cliente);
        $stmt->bindParam(':id_servicio', $id_servicio);
        $stmt->bindParam(':id_empleado', $id_empleado);
        $stmt->bindParam(':fecha', $fecha);
        $stmt->bindParam(':hora', $hora);
        $stmt->bindParam(':estado', $estado);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    // Actualizar solo el estado
    public function updateEstado($id, $estado) {
        $sql = "UPDATE {$this->table} SET estado = :estado WHERE id_reserva = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':estado', $estado);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // Eliminar reserva
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id_reserva = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // Verificar disponibilidad de horario
    public function checkDisponibilidad($fecha, $hora, $id_empleado, $id_reserva_actual = null) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} 
                WHERE fecha = :fecha AND hora = :hora AND id_empleado = :id_empleado 
                AND estado NOT IN ('cancelado')";
        
        if($id_reserva_actual) {
            $sql .= " AND id_reserva != :id_reserva";
        }
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':fecha', $fecha);
        $stmt->bindParam(':hora', $hora);
        $stmt->bindParam(':id_empleado', $id_empleado);
        if($id_reserva_actual) {
            $stmt->bindParam(':id_reserva', $id_reserva_actual);
        }
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] == 0;
    }
}
?>