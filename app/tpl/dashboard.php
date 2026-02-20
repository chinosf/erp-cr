<?php
/**
 * Vista del Dashboard - ERP-CR
 */
ob_start();
?>
<div class="page-header">
    <h1>Dashboard</h1>
    <p class="page-subtitle">Bienvenido de nuevo, <?= e(currentUser()['nombre'] ?? 'Usuario') ?></p>
</div>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-info">
            <span class="stat-value"><?= $stats['usuarios'] ?? 0 ?></span>
            <span class="stat-label">Usuarios</span>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">🏢</div>
        <div class="stat-info">
            <span class="stat-value"><?= $stats['clientes'] ?? 0 ?></span>
            <span class="stat-label">Clientes</span>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">📦</div>
        <div class="stat-info">
            <span class="stat-value"><?= $stats['productos'] ?? 0 ?></span>
            <span class="stat-label">Productos</span>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">🛒</div>
        <div class="stat-info">
            <span class="stat-value"><?= $stats['pedidos'] ?? 0 ?></span>
            <span class="stat-label">Pedidos</span>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card">
    <div class="card-header">
        <h2>Acciones Rápidas</h2>
    </div>
    <div class="card-body">
        <div class="quick-actions">
            <a href="<?= url('clientes/create') ?>" class="quick-action">
                <span class="action-icon">➕</span>
                <span>Nuevo Cliente</span>
            </a>
            <a href="<?= url('productos/create') ?>" class="quick-action">
                <span class="action-icon">📦</span>
                <span>Nuevo Producto</span>
            </a>
            <a href="<?= url('usuarios/create') ?>" class="quick-action">
                <span class="action-icon">👤</span>
                <span>Nuevo Usuario</span>
            </a>
            <a href="<?= url('reportes') ?>" class="quick-action">
                <span class="action-icon">📊</span>
                <span>Ver Reportes</span>
            </a>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="card">
    <div class="card-header">
        <h2>Actividad Reciente</h2>
    </div>
    <div class="card-body">
        <div class="activity-list">
            <?php if (!empty($recentActivity)): ?>
                <?php foreach ($recentActivity as $activity): ?>
                    <div class="activity-item">
                        <span class="activity-icon"><?= e($activity['icon']) ?></span>
                        <div class="activity-content">
                            <span class="activity-title"><?= e($activity['title']) ?></span>
                            <span class="activity-time"><?= e($activity['time']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty-state">No hay actividad reciente</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require_once APP_PATH . '/app/tpl/layout.php';