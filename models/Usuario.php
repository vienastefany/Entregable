<?php

class Usuario {

    private $conn;
    private $table = "usuarios";

    public function __construct() {

        $database = new Database();

        $this->conn = $database->getConnection();

        if (!$this->conn) {
            die("No hay conexión a la base de datos");
        }
    }

    // LOGIN
    public function login($correo, $password) {

        $sql = "SELECT * FROM {$this->table}
                WHERE correo = :correo
                AND password = :password
                AND estado = 'activo'
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':correo', $correo);
        $stmt->bindParam(':password', $password);

        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ? $user : false;
    }

    // VALIDAR SI EL CORREO EXISTE
    public function existsByCorreo($correo) {

        $sql = "SELECT COUNT(*) as total
                FROM {$this->table}
                WHERE correo = :correo";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':correo', $correo);

        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return ((int)$result['total'] > 0);
    }

    // REGISTRAR USUARIO
    public function create($nombre, $correo, $password, $rol = 'recepcionista', $estado = 'activo') {

        try {

            $sql = "INSERT INTO {$this->table}
                    (nombre, correo, password, rol, estado)
                    VALUES
                    (:nombre, :correo, :password, :rol, :estado)";

            $stmt = $this->conn->prepare($sql);

            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':correo', $correo);
            $stmt->bindParam(':password', $password);
            $stmt->bindParam(':rol', $rol);
            $stmt->bindParam(':estado', $estado);

            return $stmt->execute();

        } catch(PDOException $e) {

            die("ERROR SQL: " . $e->getMessage());
        }
    }
}
?>