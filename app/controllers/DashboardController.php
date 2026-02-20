<?php
/**
 * Controlador del Dashboard - ERP-CR
 */

class DashboardController extends Controller {
    public function index() {
        // Verificar autenticación
        if (!isLoggedIn()) {
            redirect('login');
        }
        
        // Obtener estadísticas para el dashboard
        $stats = $this->getDashboardStats();
        
        // Obtener actividad reciente
        $recentActivity = $this->getRecentActivity();
        
        $this->view('dashboard', [
            'title' => 'Dashboard | ERP-CR',
            'user' => currentUser(),
            'stats' => $stats,
            'recentActivity' => $recentActivity
        ]);
    }
    
    private function getDashboardStats() {
        $pdo = getDBConnection();
        
        $stats = [];
        
        // Total de usuarios
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM usuarios WHERE activo = 1");
            $stats['usuarios'] = $stmt->fetch()['total'];
        } catch (PDOException $e) {
            $stats['usuarios'] = 0;
        }
        
        // Total de clientes
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM clientes WHERE activo = 1");
            $stats['clientes'] = $stmt->fetch()['total'];
        } catch (PDOException $e) {
            $stats['clientes'] = 0;
        }
        
        // Total de productos
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM productos WHERE activo = 1");
            $stats['productos'] = $stmt->fetch()['total'];
        } catch (PDOException $e) {
            $stats['productos'] = 0;
        }
        
        // Total de pedidos
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM pedidos");
            $stats['pedidos'] = $stmt->fetch()['total'];
        } catch (PDOException $e) {
            $stats['pedidos'] = 0;
        }
        
        return $stats;
    }
    
    private function getRecentActivity() {
        // Actividad simulada - en producción vendría de la base de datos
        return [
            [
                'type' => 'order',
                'title' => 'Nuevo pedido #1234',
                'time' => 'Hace 5 minutos',
                'icon' => '📦'
            ],
            [
                'type' => 'user',
                'title' => 'Usuario nuevo registrado',
                'time' => 'Hace 1 hora',
                'icon' => '👤'
            ],
            [
                'type' => 'product',
                'title' => 'Producto agregado al inventario',
                'time' => 'Hace 2 horas',
                'icon' => '📋'
            ]
        ];
    }
}