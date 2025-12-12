<?php
require_once __DIR__ . "/../config/conexion.php";

class DetalleVenta {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function insertarDetalle($venta_id, $producto_id, $cantidad, $precio_unitario) {
        $subtotal = $cantidad * $precio_unitario;

        $sql = "INSERT INTO detallesventa (venta_id, producto_id, cantidad, precio_unitario, subtotal)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $venta_id,
            $producto_id,
            $cantidad,
            $precio_unitario,
            $subtotal
        ]);
    }

    public function obtenerDetalles($venta_id) {
        $sql = "SELECT dv.*, p.nombre 
                FROM detallesventa dv
                INNER JOIN productos p ON dv.producto_id = p.id
                WHERE dv.venta_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$venta_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}