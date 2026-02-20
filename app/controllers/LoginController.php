<?php
/**
 * Controlador de Login - ERP-CR
 */

class LoginController extends Controller {
    public function index() {
        // Si ya está logueado, redirigir al dashboard
        if (isLoggedIn()) {
            redirect('dashboard');
        }
        
        $this->view('login', [
            'title' => 'Iniciar Sesión | ERP-CR'
        ]);
    }
    
    public function authenticate() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('login');
        }
        
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        // Validaciones
        if (empty($email) || empty($password)) {
            flash('error', 'Por favor complete todos los campos');
            redirect('login');
        }
        
        // Verificar CSRF
        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!verifyCSRF($csrfToken)) {
            flash('error', 'Token de seguridad inválido');
            redirect('login');
        }
        
        try {
            $pdo = getDBConnection();
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ? AND activo = 1 LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                // Regenerar ID de sesión por seguridad
                session_regenerate_id(true);
                
                // Guardar datos en sesión
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'email' => $user['email'],
                    'nombre' => $user['nombre'],
                    'rol' => $user['rol'],
                    'permisos' => json_decode($user['permisos'] ?? '[]', true)
                ];
                
                // Registrar login
                $updateStmt = $pdo->prepare("UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?");
                $updateStmt->execute([$user['id']]);
                
                flash('success', 'Bienvenido, ' . e($user['nombre']));
                redirect('dashboard');
            } else {
                flash('error', 'Credenciales inválidas');
                redirect('login');
            }
        } catch (PDOException $e) {
            flash('error', 'Error al iniciar sesión');
            redirect('login');
        }
    }
    
    public function logout() {
        // Destruir sesión
        $_SESSION = [];
        session_destroy();
        
        redirect('login');
    }
}