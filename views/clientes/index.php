<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="m-0">
        <i class="bi bi-people me-2"></i>Gestión de Clientes
    </h2>
    <a class="btn btn-primary" href="index.php?controller=clientes&action=crear">
        <i class="bi bi-plus-circle me-2"></i>Nuevo Cliente
    </a>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th scope="col">#ID</th>
                <th scope="col">Nombre</th>
                <th scope="col">Teléfono</th>
                <th scope="col">Correo</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clientes as $c): ?>
                <tr>
                    <td>
                        <span class="badge badge-primary"><?= $c['id'] ?></span>
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($c['nombre']) ?></strong>
                    </td>
                    <td>
                        <i class="bi bi-telephone me-1"></i><?= htmlspecialchars($c['telefono']) ?>
                    </td>
                    <td>
                        <i class="bi bi-envelope me-1"></i><?= htmlspecialchars($c['correo']) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>