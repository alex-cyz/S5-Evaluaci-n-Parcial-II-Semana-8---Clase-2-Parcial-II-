<h2 class="mb-4">
    <i class="bi bi-person-plus me-2"></i>Registrar Nuevo Cliente
</h2>

<form action="index.php?controller=clientes&action=guardar" method="POST" class="needs-validation">
    
    <div class="mb-3">
        <label for="nombre" class="form-label">
            <i class="bi bi-person me-2"></i>Nombre Completo
        </label>
        <input 
            class="form-control" 
            id="nombre"
            type="text" 
            name="nombre" 
            placeholder="Ingrese el nombre del cliente"
            required>
        <small class="text-muted">Campo obligatorio</small>
    </div>

    <div class="mb-3">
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

    <div class="mb-4">
        <label for="correo" class="form-label">
            <i class="bi bi-envelope me-2"></i>Correo Electrónico
        </label>
        <input 
            class="form-control" 
            id="correo"
            type="email" 
            name="correo" 
            placeholder="cliente@ejemplo.com"
            required>
        <small class="text-muted">Campo obligatorio</small>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-success">
            <i class="bi bi-check-circle me-2"></i>Guardar Cliente
        </button>
        <a href="index.php?controller=clientes&action=index" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Volver
        </a>
    </div>
</form>