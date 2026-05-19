<?php
require_once 'config/Database.php';

class Pago {
    private $conn;
    private $table = 'pagos';
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function getAll() {
        $sql = "SELECT p.*, r.id_cliente, c.nombre as cliente_nombre, s.nombre as servicio_nombre
                FROM {$this->table} p
                JOIN reservas r ON p.id_reserva = r.id_reserva
                JOIN clientes c ON r.id_cliente = c.id_cliente
                JOIN servicios s ON r.id_servicio = s.id_servicio
                ORDER BY p.fecha DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getIngresosDelMes() {
        $sql = "SELECT SUM(monto) as total FROM {$this->table} 
                WHERE MONTH(fecha) = MONTH(CURRENT_DATE()) 
                AND YEAR(fecha) = YEAR(CURRENT_DATE())";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }
    
    public function create($id_reserva, $monto, $metodo) {
        $sql = "INSERT INTO {$this->table} (id_reserva, monto, metodo) 
                VALUES (:id_reserva, :monto, :metodo)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id_reserva', $id_reserva);
        $stmt->bindParam(':monto', $monto);
        $stmt->bindParam(':metodo', $metodo);
        return $stmt->execute();
    }
    
    public function getPagosPorFecha() {
        $sql = "SELECT DATE(fecha) as dia, SUM(monto) as total 
                FROM {$this->table} 
                WHERE fecha >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                GROUP BY DATE(fecha)
                ORDER BY dia";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>