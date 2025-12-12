<h2 class="mb-4">
    <i class="bi bi-receipt me-2"></i>Registrar Nueva Venta
</h2>

<form action="index.php?controller=ventas&action=guardar" method="POST" class="needs-validation">
    
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="cliente" class="form-label">
                <i class="bi bi-person me-2"></i>Cliente
            </label>
            <select name="cliente_id" id="cliente" class="form-select" required>
                <option selected disabled>Seleccione un cliente...</option>
                <?php foreach ($clientes as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label for="empleado" class="form-label">
                <i class="bi bi-person-badge me-2"></i>Vendedor
            </label>
            <select name="empleado_id" id="empleado" class="form-select" required>
                <option selected disabled>Seleccione un empleado...</option>
                <?php foreach ($empleados as $e): ?>
                    <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <h4 class="mt-4 mb-3">
        <i class="bi bi-bag me-2"></i>Seleccionar Productos
    </h4>

    <div class="table-responsive">
        <table class="table">
            <thead class="table-light">
                <tr>
                    <th>Producto</th>
                    <th>Precio Unitario</th>
                    <th>Stock Disponible</th>
                    <th>Cantidad a Vender</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $p): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($p['nombre']) ?></strong>
                        </td>
                        <td>
                            <span class="badge bg-success">$<?= number_format($p['precio'], 2) ?></span>
                        </td>
                        <td>
                            <span class="badge bg-info text-dark"><?= $p['stock'] ?> unidades</span>
                        </td>
                        <td>
                            <input 
                                type="number" 
                                min="0" 
                                max="<?= $p['stock'] ?>"
                                name="productos[<?= $p['id'] ?>]" 
                                class="form-control form-control-sm" 
                                value="0"
                                style="width: 100px;">
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-success btn-lg">
            <i class="bi bi-check-circle me-2"></i>Registrar Venta
        </button>
        <a href="index.php?controller=ventas&action=index" class="btn btn-secondary btn-lg">
            <i class="bi bi-arrow-left me-2"></i>Volver
        </a>
    </div>
</form>