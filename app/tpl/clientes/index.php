<?php
/**
 * Vista de Lista de Clientes - ERP-CR
 */
ob_start();
?>
<div class="page-header">
    <div>
        <h1>Clientes</h1>
        <p class="page-subtitle">Gestiona los clientes de tu negocio</p>
    </div>
    <a href="<?= url('clientes/create') ?>" class="btn btn-primary">➕ Nuevo Cliente</a>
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
                        <th>Teléfono</th>
                        <th>Empresa</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($clientes)): ?>
                        <?php foreach ($clientes as $cliente): ?>
                            <tr>
                                <td><?= e($cliente['id']) ?></td>
                                <td><?= e($cliente['nombre']) ?></td>
                                <td><?= e($cliente['email']) ?></td>
                                <td><?= e($cliente['telefono'] ?? '-') ?></td>
                                <td><?= e($cliente['empresa'] ?? '-') ?></td>
                                <td>
                                    <span class="badge badge-<?= $cliente['activo'] ? 'success' : 'danger' ?>">
                                        <?= $cliente['activo'] ? 'Activo' : 'Inactivo' ?>
                                    </span>
                                </td>
                                <td class="actions">
                                    <a href="<?= url('clientes/edit/' . $cliente['id']) ?>" class="btn btn-sm btn-secondary">✏️</a>
                                    <form action="<?= url('clientes/delete/' . $cliente['id']) ?>" method="POST" class="inline-form">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este cliente?')">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="empty-state">No hay clientes registrados</td>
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