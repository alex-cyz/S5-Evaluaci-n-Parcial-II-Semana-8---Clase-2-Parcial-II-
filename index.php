<?php
$controller = isset($_GET['controller']) ? $_GET['controller'] : "clientes";
$action = isset($_GET['action']) ? $_GET['action'] : "index";

$controllerName = ucfirst($controller) . "Controller";

require_once "controllers/" . $controllerName . ".php";

$controllerObj = new $controllerName();

ob_start();
$controllerObj->$action();
$vista = ob_get_clean();

include "views/layout.php";