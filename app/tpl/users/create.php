<?php
/**
 * Vista de Crear Usuario - ERP-CR
 */
ob_start();
?>
<div class="page-header">
    <div>
        <h1>Nuevo Usuario</h1>
        <p class="page-subtitle">Agrega un nuevo usuario al sistema</p>
    </div>
    <a href="<?= url('usuarios') ?>" class="btn btn-secondary">← Volver</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= url('usuarios/store') ?>" method="POST" class="form-container">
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
                    <label for="password">Contraseña *</label>
                    <input type="password" id="password" name="password" required minlength="6" placeholder="Mínimo 6 caracteres">
                </div>
                
                <div class="form-group">
                    <label for="rol">Rol</label>
                    <select id="rol" name="rol">
                        <option value="empleado">Empleado</option>
                        <option value="admin">Administrador</option>
                        <option value="supervisor">Supervisor</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label>Permisos</label>
                <div class="checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="permisos[]" value="users.view"> Ver Usuarios
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="permisos[]" value="users.create"> Crear Usuarios
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="permisos[]" value="users.edit"> Editar Usuarios
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="permisos[]" value="users.delete"> Eliminar Usuarios
                    </label>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">💾 Guardar Usuario</button>
                <a href="<?= url('usuarios') ?>" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
require_once APP_PATH . '/app/tpl/layout.php';