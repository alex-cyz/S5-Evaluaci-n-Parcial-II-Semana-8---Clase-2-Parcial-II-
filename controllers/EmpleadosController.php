<?php
require_once "models/Empleado.php";

class EmpleadosController {

    public function index() {
        $empleado = new Empleado();
        $empleados = $empleado->obtenerTodos();

        include "views/empleados/index.php";
    }

    public function crear() {
        include "views/empleados/crear.php";
    }

    public function guardar() {
        $empleado = new Empleado();
        $empleado->insertar($_POST['nombre'], $_POST['cargo'], $_POST['telefono']);

        header("Location: index.php?controller=empleados&action=index");
    }
}