<?php
require_once "models/Producto.php";

class ProductosController {

    public function index() {
        $producto = new Producto();
        $productos = $producto->obtenerTodos();

        include "views/productos/index.php";
    }

    public function crear() {
        include "views/productos/crear.php";
    }

    public function guardar() {
        $producto = new Producto();
        $producto->insertar($_POST['nombre'], $_POST['precio'], $_POST['stock']);

        header("Location: index.php?controller=productos&action=index");
    }
}