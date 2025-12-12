<?php
require_once __DIR__ . "/../config/conexion.php";

class Empleado {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function obtenerTodos() {
        $sql = "SELECT * FROM empleados";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insertar($nombre, $cargo, $telefono) {
        $sql = "INSERT INTO empleados (nombre, cargo, telefono) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$nombre, $cargo, $telefono]);
    }
}