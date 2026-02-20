<div class="dashboard-container">
    <div class="page-header">
        <h1>Dashboard</h1>
        <p>Bienvenido al Sistema ERP-CR</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
            <div class="stat-info">
                <h3>Clientes</h3>
                <p class="stat-number">0</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
            </div>
            <div class="stat-info">
                <h3>Productos</h3>
                <p class="stat-number">0</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="20" x2="12" y2="10"></line><line x1="18" y1="20" x2="18" y2="4"></line><line x1="6" y1="20" x2="6" y2="16"></line></svg>
            </div>
            <div class="stat-info">
                <h3>Ventas Hoy</h3>
                <p class="stat-number">0</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
            </div>
            <div class="stat-info">
                <h3>Pedidos</h3>
                <p class="stat-number">0</p>
            </div>
        </div>
    </div>

    <div class="dashboard-sections">
        <div class="section-card">
            <h2>Actividad Reciente</h2>
            <div class="activity-list">
                <div class="activity-item">
                    <span class="activity-icon">📋</span>
                    <span class="activity-text">No hay actividad reciente</span>
                </div>
            </div>
        </div>

        <div class="section-card">
            <h2>Acciones Rápidas</h2>
            <div class="quick-actions">
                <a href="?modulo=clientes&accion=create" class="action-btn">
                    <span>+</span> Nuevo Cliente
                </a>
                <a href="?modulo=productos&accion=create" class="action-btn">
                    <span>+</span> Nuevo Producto
                </a>
                <a href="?modulo=ventas&accion=create" class="action-btn">
                    <span>+</span> Nueva Venta
                </a>
            </div>
        </div>
    </div>
</div>