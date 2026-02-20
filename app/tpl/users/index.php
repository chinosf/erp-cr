<?php
/**
 * Vista de Lista de Usuarios - ERP-CR
 */
ob_start();
?>
<div class="page-header">
    <div>
        <h1>Usuarios</h1>
        <p class="page-subtitle">Gestiona los usuarios del sistema</p>
    </div>
    <a href="<?= url('usuarios/create') ?>" class="btn btn-primary">➕ Nuevo Usuario</a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Último Login</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= e($user['id']) ?></td>
                                <td><?= e($user['nombre']) ?></td>
                                <td><?= e($user['email']) ?></td>
                                <td><span class="badge badge-info"><?= e(ucfirst($user['rol'])) ?></span></td>
                                <td><?= $user['ultimo_login'] ? e(date('d/m/Y H:i', strtotime($user['ultimo_login']))) : 'Nunca' ?></td>
                                <td>
                                    <span class="badge badge-<?= $user['activo'] ? 'success' : 'danger' ?>">
                                        <?= $user['activo'] ? 'Activo' : 'Inactivo' ?>
                                    </span>
                                </td>
                                <td class="actions">
                                    <a href="<?= url('usuarios/edit/' . $user['id']) ?>" class="btn btn-sm btn-secondary">✏️</a>
                                    <form action="<?= url('usuarios/delete/' . $user['id']) ?>" method="POST" class="inline-form">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este usuario?')">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="empty-state">No hay usuarios registrados</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require_once APP_PATH . '/app/tpl/layout.php';