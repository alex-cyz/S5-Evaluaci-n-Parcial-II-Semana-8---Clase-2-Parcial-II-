<?php
require_once "models/Venta.php";

class ReportesController {

    public function ventasMes() {
        $mes = isset($_GET['mes']) ? $_GET['mes'] : date("m");

        $venta = new Venta();
        $lista = $venta->ventasPorMes($mes);

        include "views/reportes/ventas_mes.php";
    }
}