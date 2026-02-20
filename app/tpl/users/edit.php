<?php
/**
 * Vista de Editar Usuario - ERP-CR
 */
ob_start();
?>
<div class="page-header">
    <div>
        <h1>Editar Usuario</h1>
        <p class="page-subtitle">Modifica la información del usuario</p>
    </div>
    <a href="<?= url('usuarios') ?>" class="btn btn-secondary">← Volver</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= url('usuarios/update/' . $user['id']) ?>" method="POST" class="form-container">
            <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">
            
            <div class="form-row">
                <div class="form-group">
                    <label for="nombre">Nombre Completo *</label>
                    <input type="text" id="nombre" name="nombre" required value="<?= e($user['nombre']) ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required value="<?= e($user['email']) ?>">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="password">Nueva Contraseña</label>
                    <input type="password" id="password" name="password" minlength="6" placeholder="Dejar en blanco para mantener actual">
                </div>
                
                <div class="form-group">
                    <label for="rol">Rol</label>
                    <select id="rol" name="rol">
                        <option value="empleado" <?= $user['rol'] === 'empleado' ? 'selected' : '' ?>>Empleado</option>
                        <option value="admin" <?= $user['rol'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
                        <option value="supervisor" <?= $user['rol'] === 'supervisor' ? 'selected' : '' ?>>Supervisor</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label>Permisos</label>
                <?php 
                $userPermisos = json_decode($user['permisos'] ?? '[]', true);
                ?>
                <div class="checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="permisos[]" value="users.view" <?= in_array('users.view', $userPermisos) ? 'checked' : '' ?>> Ver Usuarios
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="permisos[]" value="users.create" <?= in_array('users.create', $userPermisos) ? 'checked' : '' ?>> Crear Usuarios
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="permisos[]" value="users.edit" <?= in_array('users.edit', $userPermisos) ? 'checked' : '' ?>> Editar Usuarios
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="permisos[]" value="users.delete" <?= in_array('users.delete', $userPermisos) ? 'checked' : '' ?>> Eliminar Usuarios
                    </label>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">💾 Actualizar Usuario</button>
                <a href="<?= url('usuarios') ?>" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
require_once APP_PATH . '/app/tpl/layout.php';