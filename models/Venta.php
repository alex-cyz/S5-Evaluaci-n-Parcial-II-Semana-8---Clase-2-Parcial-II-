<?php
require_once __DIR__ . "/../config/conexion.php";

class Venta {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function insertarVenta($cliente_id, $empleado_id) {
        $sql = "INSERT INTO ventas (cliente_id, empleado_id, total) VALUES (?, ?, 0)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$cliente_id, $empleado_id]);
        return $this->conn->lastInsertId(); // retorna el ID de la venta
    }

    public function actualizarTotal($venta_id, $total) {
        $sql = "UPDATE ventas SET total = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$total, $venta_id]);
    }

    public function ventasPorMes($mes) {
        $sql = "SELECT DATE(fecha) AS fecha, total 
                FROM ventas 
                WHERE MONTH(fecha) = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$mes]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}