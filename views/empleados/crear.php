<h2 class="mb-4">
    <i class="bi bi-person-plus me-2"></i>Registrar Nuevo Empleado
</h2>

<form action="index.php?controller=empleados&action=guardar" method="POST" class="needs-validation">
    
    <div class="mb-3">
        <label for="nombre" class="form-label">
            <i class="bi bi-person me-2"></i>Nombre Completo
        </label>
        <input 
            class="form-control" 
            id="nombre"
            type="text" 
            name="nombre" 
            placeholder="Ingrese el nombre del empleado"
            required>
        <small class="text-muted">Campo obligatorio</small>
    </div>

    <div class="mb-3">
        <label for="cargo" class="form-label">
            <i class="bi bi-briefcase me-2"></i>Cargo
        </label>
        <input 
            class="form-control" 
            id="cargo"
            type="text" 
            name="cargo" 
            placeholder="Ej: Vendedor, Gerente"
            required>
        <small class="text-muted">Campo obligatorio</small>
    </div>

    <div class="mb-4">
        <label for="telefono" class="form-label">
            <i class="bi bi-telephone me-2"></i>Teléfono
        </label>
        <input 
            class="form-control" 
            id="telefono"
            type="text" 
            name="telefono" 
            placeholder="Ej: +56 9 1234 5678"
            required>
        <small class="text-muted">Campo obligatorio</small>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-success">
            <i class="bi bi-check-circle me-2"></i>Guardar Empleado
        </button>
        <a href="index.php?controller=empleados&action=index" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Volver
        </a>
    </div>
</form>