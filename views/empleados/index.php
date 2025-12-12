<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="m-0">
        <i class="bi bi-person-badge me-2"></i>Gestión de Empleados
    </h2>
    <a class="btn btn-primary" href="index.php?controller=empleados&action=crear">
        <i class="bi bi-plus-circle me-2"></i>Nuevo Empleado
    </a>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th scope="col">#ID</th>
                <th scope="col">Nombre</th>
                <th scope="col">Cargo</th>
                <th scope="col">Teléfono</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($empleados as $e): ?>
                <tr>
                    <td>
                        <span class="badge badge-primary"><?= $e['id'] ?></span>
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($e['nombre']) ?></strong>
                    </td>
                    <td>
                        <span class="badge bg-info text-dark"><?= htmlspecialchars($e['cargo']) ?></span>
                    </td>
                    <td>
                        <i class="bi bi-telephone me-1"></i><?= htmlspecialchars($e['telefono']) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>