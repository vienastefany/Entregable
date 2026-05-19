<?php
require_once 'config/Database.php';

class Servicio {
    private $conn;
    private $table = 'servicios';
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function getAll() {
        $sql = "SELECT * FROM {$this->table} ORDER BY nombre";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getActive() {
        $sql = "SELECT * FROM {$this->table} WHERE estado = 'activo' ORDER BY nombre";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id_servicio = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function create($nombre, $descripcion, $precio, $categoria) {
        $sql = "INSERT INTO {$this->table} (nombre, descripcion, precio, categoria) 
                VALUES (:nombre, :descripcion, :precio, :categoria)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':categoria', $categoria);
        return $stmt->execute();
    }
    
    public function update($id, $nombre, $descripcion, $precio, $categoria) {
        $sql = "UPDATE {$this->table} 
                SET nombre = :nombre, descripcion = :descripcion, 
                    precio = :precio, categoria = :categoria 
                WHERE id_servicio = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':categoria', $categoria);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    public function toggleEstado($id, $estado_actual) {
        $nuevo_estado = $estado_actual == 'activo' ? 'inactivo' : 'activo';
        $sql = "UPDATE {$this->table} SET estado = :estado WHERE id_servicio = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':estado', $nuevo_estado);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>