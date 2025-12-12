<?php
require_once "models/Venta.php";
require_once "models/Cliente.php";
require_once "models/Empleado.php";
require_once "models/Producto.php";
require_once "models/DetalleVenta.php";

class VentasController {

    public function index() {
        include "views/ventas/index.php";
    }

    public function crear() {
        $clientes = (new Cliente())->obtenerTodos();
        $empleados = (new Empleado())->obtenerTodos();
        $productos = (new Producto())->obtenerTodos();

        include "views/ventas/crear.php";
    }

    public function guardar() {
        $cliente_id = $_POST['cliente_id'];
        $empleado_id = $_POST['empleado_id'];

        $ventaModel = new Venta();
        $detalleModel = new DetalleVenta();
        $productoModel = new Producto();

        // 1. Crear venta vacía (total = 0)
        $venta_id = $ventaModel->insertarVenta($cliente_id, $empleado_id);

        $total = 0;

        // 2. Insertar detalles
        foreach ($_POST['productos'] as $producto_id => $cantidad) {
            if ($cantidad > 0) {
                // obtener precio
                $productos = $productoModel->obtenerTodos();
                foreach ($productos as $p) {
                    if ($p['id'] == $producto_id) {
                        $precio = $p['precio'];
                    }
                }

                $subtotal = $precio * $cantidad;
                $total += $subtotal;

                // insertar detalle
                $detalleModel->insertarDetalle($venta_id, $producto_id, $cantidad, $precio);

                // actualizar stock
                $nuevoStock = $p['stock'] - $cantidad;
                $productoModel->actualizarStock($producto_id, $nuevoStock);
            }
        }

        // 3. Actualizar total en la venta
        $ventaModel->actualizarTotal($venta_id, $total);

        header("Location: index.php?controller=ventas&action=index");
    }
}