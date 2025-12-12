<h2 class="mb-4">
    <i class="bi bi-graph-up me-2"></i>Reporte de Ventas por Mes
</h2>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="" class="d-flex gap-3 align-items-end">
            <input type="hidden" name="controller" value="reportes">
            <input type="hidden" name="action" value="ventasMes">

            <div class="flex-grow-1">
                <label for="mes" class="form-label">
                    <i class="bi bi-calendar3 me-2"></i>Seleccionar Mes
                </label>
                <select name="mes" id="mes" class="form-select">
                    <?php for ($i = 1; $i <= 12; $i++): ?>
                        <option value="<?= $i ?>" <?= ($mes == $i ? 'selected' : '') ?>>
                            <?= date("F", mktime(0,0,0,$i,1)) ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <button class="btn btn-primary">
                <i class="bi bi-search me-2"></i>Consultar
            </button>
        </form>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th scope="col">Fecha</th>
                <th scope="col">Total Venta</th>
                <th scope="col">Porcentaje</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total_mes = array_sum(array_column($lista, 'total'));
            foreach ($lista as $v): 
                $porcentaje = ($total_mes > 0) ? ($v['total'] / $total_mes) * 100 : 0;
            ?>
                <tr>
                    <td>
                        <i class="bi bi-calendar-event me-2"></i><strong><?= $v['fecha'] ?></strong>
                    </td>
                    <td>
                        <span class="badge bg-success">$<?= number_format($v['total'], 2) ?></span>
                    </td>
                    <td>
                        <div class="progress" style="height: 25px;">
                            <div 
                                class="progress-bar bg-info" 
                                role="progressbar" 
                                style="width: <?= $porcentaje ?>%;"
                                aria-valuenow="<?= $porcentaje ?>" 
                                aria-valuemin="0" 
                                aria-valuemax="100">
                                <?= number_format($porcentaje, 1) ?>%
                            </div>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <tr class="table-light">
                <td><strong>TOTAL DEL MES</strong></td>
                <td><span class="badge bg-primary" style="font-size: 1.1rem;">$<?= number_format($total_mes, 2) ?></span></td>
                <td></td>
            </tr>
        </tbody>
    </table>
</div>