<?php
/**
 * Layout Principal - ERP-CR
 */
$content = $content ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ERP-CR - Sistema de Gestión Empresarial">
    <title><?= e($title ?? 'ERP-CR') ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="<?= isLoggedIn() ? 'sidebar-collapsed' : '' ?>">
    <?php if (isLoggedIn()): ?>
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h1 class="logo">ERP-CR</h1>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="<?= url('dashboard') ?>"><span class="icon">📊</span> Dashboard</a></li>
                    <li><a href="<?= url('usuarios') ?>"><span class="icon">👥</span> Usuarios</a></li>
                    <li><a href="<?= url('clientes') ?>"><span class="icon">🏢</span> Clientes</a></li>
                    <li><a href="<?= url('productos') ?>"><span class="icon">📦</span> Productos</a></li>
                    <li><a href="<?= url('pedidos') ?>"><span class="icon">🛒</span> Pedidos</a></li>
                    <li><a href="<?= url('reportes') ?>"><span class="icon">📈</span> Reportes</a></li>
                    <li><a href="<?= url('configuracion') ?>"><span class="icon">⚙️</span> Configuración</a></li>
                </ul>
            </nav>
            <div class="sidebar-footer">
                <div class="user-info">
                    <span class="user-name"><?= e(currentUser()['nombre'] ?? 'Usuario') ?></span>
                    <span class="user-role"><?= e(currentUser()['rol'] ?? '') ?></span>
                </div>
                <a href="<?= url('logout') ?>" class="logout-btn">Cerrar Sesión</a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="main-header">
                <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
                <div class="header-search">
                    <input type="text" placeholder="Buscar...">
                </div>
                <div class="header-actions">
                    <button class="notification-btn">🔔</button>
                </div>
            </header>
            <div class="content-wrapper">
    <?php endif; ?>

    <!-- Flash Messages -->
    <?php if (hasFlash('success')): ?>
        <div class="alert alert-success"><?= flash('success') ?></div>
    <?php endif; ?>

    <?php if (hasFlash('error')): ?>
        <div class="alert alert-error"><?= flash('error') ?></div>
    <?php endif; ?>

    <?php if (hasFlash('warning')): ?>
        <div class="alert alert-warning"><?= flash('warning') ?></div>
    <?php endif; ?>

    <?php if (hasFlash('info')): ?>
        <div class="alert alert-info"><?= flash('info') ?></div>
    <?php endif; ?>

    <!-- Content -->
    <?= $content ?>
    
    <?php if (isLoggedIn()): ?>
            </div>
        </main>
    <?php endif; ?>

    <script src="assets/js/main.js"></script>
</body>
</html>