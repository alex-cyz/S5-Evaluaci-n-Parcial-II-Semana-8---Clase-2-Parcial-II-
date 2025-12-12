<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="m-0">
        <i class="bi bi-box me-2"></i>Gestión de Productos
    </h2>
    <a class="btn btn-primary" href="index.php?controller=productos&action=crear">
        <i class="bi bi-plus-circle me-2"></i>Nuevo Producto
    </a>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th scope="col">#ID</th>
                <th scope="col">Nombre</th>
                <th scope="col">Precio</th>
                <th scope="col">Stock</th>
                <th scope="col">Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $p): ?>
                <tr>
                    <td>
                        <span class="badge badge-primary"><?= $p['id'] ?></span>
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($p['nombre']) ?></strong>
                    </td>
                    <td>
                        <span class="badge bg-success">$<?= number_format($p['precio'], 2) ?></span>
                    </td>
                    <td>
                        <strong><?= $p['stock'] ?> unidades</strong>
                    </td>
                    <td>
                        <?php if ($p['stock'] > 10): ?>
                            <span class="badge bg-success">En Stock</span>
                        <?php elseif ($p['stock'] > 0): ?>
                            <span class="badge bg-warning text-dark">Bajo Stock</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Agotado</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>