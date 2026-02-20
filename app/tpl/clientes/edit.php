<?php
/**
 * Vista de Editar Cliente - ERP-CR
 */
ob_start();
?>
<div class="page-header">
    <div>
        <h1>Editar Cliente</h1>
        <p class="page-subtitle">Modifica la información del cliente</p>
    </div>
    <a href="<?= url('clientes') ?>" class="btn btn-secondary">← Volver</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= url('clientes/update/' . $cliente['id']) ?>" method="POST" class="form-container">
            <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">
            
            <div class="form-row">
                <div class="form-group">
                    <label for="nombre">Nombre Completo *</label>
                    <input type="text" id="nombre" name="nombre" required value="<?= e($cliente['nombre']) ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required value="<?= e($cliente['email']) ?>">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="telefono">Teléfono</label>
                    <input type="tel" id="telefono" name="telefono" value="<?= e($cliente['telefono'] ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label for="empresa">Empresa</label>
                    <input type="text" id="empresa" name="empresa" value="<?= e($cliente['empresa'] ?? '') ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label for="direccion">Dirección</label>
                <textarea id="direccion" name="direccion" rows="3"><?= e($cliente['direccion'] ?? '') ?></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="identificacion">Cédula / ID</label>
                    <input type="text" id="identificacion" name="identificacion" value="<?= e($cliente['identificacion'] ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label for="notas">Notas</label>
                    <textarea id="notas" name="notas" rows="2"><?= e($cliente['notas'] ?? '') ?></textarea>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">💾 Actualizar Cliente</button>
                <a href="<?= url('clientes') ?>" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
require_once APP_PATH . '/app/tpl/layout.php';