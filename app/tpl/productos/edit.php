<?php
/**
 * Vista de Editar Producto - ERP-CR
 */
ob_start();
?>
<div class="page-header">
    <div>
        <h1>Editar Producto</h1>
        <p class="page-subtitle">Modifica la información del producto</p>
    </div>
    <a href="<?= url('productos') ?>" class="btn btn-secondary">← Volver</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= url('productos/update/' . $producto['id']) ?>" method="POST" class="form-container">
            <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">
            
            <div class="form-row">
                <div class="form-group">
                    <label for="sku">SKU *</label>
                    <input type="text" id="sku" name="sku" required value="<?= e($producto['sku']) ?>">
                </div>
                
                <div class="form-group">
                    <label for="nombre">Nombre *</label>
                    <input type="text" id="nombre" name="nombre" required value="<?= e($producto['nombre']) ?>">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="categoria">Categoría</label>
                    <input type="text" id="categoria" name="categoria" value="<?= e($producto['categoria'] ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label for="precio">Precio *</label>
                    <input type="number" id="precio" name="precio" required min="0" step="0.01" value="<?= e($producto['precio']) ?>">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="stock">Stock *</label>
                    <input type="number" id="stock" name="stock" required min="0" value="<?= e($producto['stock']) ?>">
                </div>
                
                <div class="form-group">
                    <label for="stock_minimo">Stock Mínimo</label>
                    <input type="number" id="stock_minimo" name="stock_minimo" min="0" value="<?= e($producto['stock_minimo'] ?? 5) ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="4"><?= e($producto['descripcion'] ?? '') ?></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">💾 Actualizar Producto</button>
                <a href="<?= url('productos') ?>" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
require_once APP_PATH . '/app/tpl/layout.php';