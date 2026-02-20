<?php
/**
 * Vista de Crear Cliente - ERP-CR
 */
ob_start();
?>
<div class="page-header">
    <div>
        <h1>Nuevo Cliente</h1>
        <p class="page-subtitle">Agrega un nuevo cliente al sistema</p>
    </div>
    <a href="<?= url('clientes') ?>" class="btn btn-secondary">← Volver</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= url('clientes/store') ?>" method="POST" class="form-container">
            <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">
            
            <div class="form-row">
                <div class="form-group">
                    <label for="nombre">Nombre Completo *</label>
                    <input type="text" id="nombre" name="nombre" required placeholder="Juan Pérez">
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required placeholder="juan@ejemplo.com">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="telefono">Teléfono</label>
                    <input type="tel" id="telefono" name="telefono" placeholder="8888-8888">
                </div>
                
                <div class="form-group">
                    <label for="empresa">Empresa</label>
                    <input type="text" id="empresa" name="empresa" placeholder="Nombre de la empresa">
                </div>
            </div>
            
            <div class="form-group">
                <label for="direccion">Dirección</label>
                <textarea id="direccion" name="direccion" rows="3" placeholder="Dirección completa"></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="identificacion">Cédula / ID</label>
                    <input type="text" id="identificacion" name="identificacion" placeholder="1-2345-6789">
                </div>
                
                <div class="form-group">
                    <label for="notas">Notas</label>
                    <textarea id="notas" name="notas" rows="2" placeholder="Notas adicionales"></textarea>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">💾 Guardar Cliente</button>
                <a href="<?= url('clientes') ?>" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
require_once APP_PATH . '/app/tpl/layout.php';