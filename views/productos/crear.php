<h2 class="mb-4">
    <i class="bi bi-box-seam me-2"></i>Registrar Nuevo Producto
</h2>

<form action="index.php?controller=productos&action=guardar" method="POST" class="needs-validation">
    
    <div class="mb-3">
        <label for="nombre" class="form-label">
            <i class="bi bi-tag me-2"></i>Nombre del Producto
        </label>
        <input 
            class="form-control" 
            id="nombre"
            type="text" 
            name="nombre" 
            placeholder="Ej: Camiseta de algodón"
            required>
        <small class="text-muted">Campo obligatorio</small>
    </div>

    <div class="mb-3">
        <label for="precio" class="form-label">
            <i class="bi bi-currency-dollar me-2"></i>Precio
        </label>
        <input 
            class="form-control" 
            id="precio"
            type="number" 
            step="0.01"
            name="precio" 
            placeholder="0.00"
            required>
        <small class="text-muted">Campo obligatorio</small>
    </div>

    <div class="mb-4">
        <label for="stock" class="form-label">
            <i class="bi bi-boxes me-2"></i>Stock Disponible
        </label>
        <input 
            class="form-control" 
            id="stock"
            type="number" 
            name="stock" 
            placeholder="Cantidad en unidades"
            required>
        <small class="text-muted">Campo obligatorio</small>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-success">
            <i class="bi bi-check-circle me-2"></i>Guardar Producto
        </button>
        <a href="index.php?controller=productos&action=index" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Volver
        </a>
    </div>
</form>
