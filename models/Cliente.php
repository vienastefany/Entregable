<?php
class Cliente {
    private $conn;
    private $table = "clientes";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Obtener todos los clientes con búsqueda
    public function getAll($busqueda = '') {
        $sql = "SELECT * FROM {$this->table} 
                WHERE nombre LIKE :busqueda 
                OR telefono LIKE :busqueda 
                OR correo LIKE :busqueda
                ORDER BY fecha_registro DESC";
        
        $stmt = $this->conn->prepare($sql);
        $busqueda = "%{$busqueda}%";
        $stmt->bindParam(':busqueda', $busqueda);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener cliente por ID
    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id_cliente = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Contar clientes activos
    public function getActiveCount() {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE estado = 'activo'";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    // Crear cliente
    public function create($nombre, $telefono, $correo, $direccion) {
        $sql = "INSERT INTO {$this->table} (nombre, telefono, correo, direccion) 
                VALUES (:nombre, :telefono, :correo, :direccion)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':correo', $correo);
        $stmt->bindParam(':direccion', $direccion);
        
        return $stmt->execute();
    }

    // Actualizar cliente
    public function update($id, $nombre, $telefono, $correo, $direccion) {
        $sql = "UPDATE {$this->table} 
                SET nombre = :nombre, telefono = :telefono, 
                    correo = :correo, direccion = :direccion 
                WHERE id_cliente = :id";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':correo', $correo);
        $stmt->bindParam(':direccion', $direccion);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    // Cambiar estado (activar/desactivar)
    public function toggleEstado($id, $estado_actual) {
        $nuevo_estado = ($estado_actual == 'activo') ? 'inactivo' : 'activo';
        $sql = "UPDATE {$this->table} SET estado = :estado WHERE id_cliente = :id";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':estado', $nuevo_estado);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    // Eliminar cliente físicamente
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id_cliente = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }
}
?>