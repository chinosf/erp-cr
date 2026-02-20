<?php
/**
 * Vista de Login - ERP-CR
 */
ob_start();
?>
<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <h1 class="login-logo">ERP-CR</h1>
            <p class="login-subtitle">Sistema de Gestión Empresarial</p>
        </div>
        
        <form action="<?= url('login/authenticate') ?>" method="POST" class="login-form">
            <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required placeholder="correo@ejemplo.com">
            </div>
            
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required placeholder="••••••••">
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Iniciar Sesión</button>
        </form>
        
        <div class="login-footer">
            <p>¿Olvidó su contraseña? <a href="#">Recuperar</a></p>
        </div>
    </div>
    
    <div class="login-info">
        <h2>Bienvenido a ERP-CR</h2>
        <p>Administre su negocio de manera eficiente con nuestra plataforma integral de gestión empresarial.</p>
        <ul class="feature-list">
            <li>📊 Dashboard en tiempo real</li>
            <li>👥 Gestión de clientes y usuarios</li>
            <li>📦 Control de inventario</li>
            <li>📈 Reportes y estadísticas</li>
        </ul>
    </div>
</div>
<?php
$content = ob_get_clean();
require_once APP_PATH . '/app/tpl/layout.php';