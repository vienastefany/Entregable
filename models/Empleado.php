<?php
require_once 'config/Database.php';

class Empleado {
    private $conn;
    private $table = 'empleados';
    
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
    
    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id_empleado = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function create($nombre, $rol, $telefono, $correo) {
        $sql = "INSERT INTO {$this->table} (nombre, rol, telefono, correo) 
                VALUES (:nombre, :rol, :telefono, :correo)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':rol', $rol);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':correo', $correo);
        return $stmt->execute();
    }
    
    public function update($id, $nombre, $rol, $telefono, $correo) {
        $sql = "UPDATE {$this->table} 
                SET nombre = :nombre, rol = :rol, 
                    telefono = :telefono, correo = :correo 
                WHERE id_empleado = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':rol', $rol);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':correo', $correo);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id_empleado = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>