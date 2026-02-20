<?php
/**
 * Vista de Lista de Productos - ERP-CR
 */
ob_start();
?>
<div class="page-header">
    <div>
        <h1>Productos</h1>
        <p class="page-subtitle">Gestiona el inventario de productos</p>
    </div>
    <a href="<?= url('productos/create') ?>" class="btn btn-primary">➕ Nuevo Producto</a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>SKU</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($productos)): ?>
                        <?php foreach ($productos as $producto): ?>
                            <tr>
                                <td><?= e($producto['id']) ?></td>
                                <td><?= e($producto['sku']) ?></td>
                                <td><?= e($producto['nombre']) ?></td>
                                <td><?= e($producto['categoria'] ?? '-') ?></td>
                                <td>₡<?= number_format($producto['precio'], 2) ?></td>
                                <td>
                                    <span class="<?= $producto['stock'] <= 5 ? 'text-danger' : '' ?>">
                                        <?= e($producto['stock']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-<?= $producto['activo'] ? 'success' : 'danger' ?>">
                                        <?= $producto['activo'] ? 'Activo' : 'Inactivo' ?>
                                    </span>
                                </td>
                                <td class="actions">
                                    <a href="<?= url('productos/edit/' . $producto['id']) ?>" class="btn btn-sm btn-secondary">✏️</a>
                                    <form action="<?= url('productos/delete/' . $producto['id']) ?>" method="POST" class="inline-form">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este producto?')">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="empty-state">No hay productos registrados</td>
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