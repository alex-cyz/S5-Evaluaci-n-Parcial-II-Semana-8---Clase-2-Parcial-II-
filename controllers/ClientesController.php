<?php
require_once "models/Cliente.php";

class ClientesController {

    public function index() {
        $cliente = new Cliente();
        $clientes = $cliente->obtenerTodos();

        include "views/clientes/index.php";
    }

    public function crear() {
        include "views/clientes/crear.php";
    }

    public function guardar() {
        $cliente = new Cliente();
        $cliente->insertar($_POST['nombre'], $_POST['telefono'], $_POST['correo']);

        header("Location: index.php?controller=clientes&action=index");
    }
}