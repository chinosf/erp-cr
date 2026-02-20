<?php
/**
 * Controlador de Usuarios - ERP-CR
 */

class UsersController extends Controller {
    private $table = 'usuarios';
    
    public function index() {
        if (!isLoggedIn()) {
            redirect('login');
        }
        
        // Verificar permiso
        if (!hasPermission('users.view')) {
            showError('Sin permisos para ver usuarios', 403);
        }
        
        $pdo = getDBConnection();
        $stmt = $pdo->query("SELECT id, nombre, email, rol, ultimo_login, activo, created_at FROM {$this->table} ORDER BY created_at DESC");
        $users = $stmt->fetchAll();
        
        $this->view('users/index', [
            'title' => 'Usuarios | ERP-CR',
            'users' => $users
        ]);
    }
    
    public function create() {
        if (!isLoggedIn()) {
            redirect('login');
        }
        
        if (!hasPermission('users.create')) {
            showError('Sin permisos para crear usuarios', 403);
        }
        
        $this->view('users/create', [
            'title' => 'Crear Usuario | ERP-CR'
        ]);
    }
    
    public function store() {
        if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('users');
        }
        
        if (!hasPermission('users.create')) {
            showError('Sin permisos para crear usuarios', 403);
        }
        
        $data = [
            'nombre' => sanitize($_POST['nombre'] ?? ''),
            'email' => sanitize($_POST['email'] ?? ''),
            'password' => password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT),
            'rol' => sanitize($_POST['rol'] ?? 'empleado'),
            'permisos' => json_encode($_POST['permisos'] ?? []),
            'activo' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // Validaciones
        if (empty($data['nombre']) || empty($data['email']) || empty($_POST['password'])) {
            flash('error', 'Por favor complete todos los campos requeridos');
            redirect('users/create');
        }
        
        // Verificar email único
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT id FROM {$this->table} WHERE email = ?");
        $stmt->execute([$data['email']]);
        if ($stmt->fetch()) {
            flash('error', 'El email ya está registrado');
            redirect('users/create');
        }
        
        try {
            $stmt = $pdo->prepare("INSERT INTO {$this->table} (nombre, email, password, rol, permisos, activo, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $data['nombre'], $data['email'], $data['password'], 
                $data['rol'], $data['permisos'], $data['activo'], $data['created_at']
            ]);
            
            flash('success', 'Usuario creado exitosamente');
            redirect('users');
        } catch (PDOException $e) {
            flash('error', 'Error al crear usuario: ' . $e->getMessage());
            redirect('users/create');
        }
    }
    
    public function edit($id) {
        if (!isLoggedIn()) {
            redirect('login');
        }
        
        if (!hasPermission('users.edit')) {
            showError('Sin permisos para editar usuarios', 403);
        }
        
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        
        if (!$user) {
            showError('Usuario no encontrado', 404);
        }
        
        $this->view('users/edit', [
            'title' => 'Editar Usuario | ERP-CR',
            'user' => $user
        ]);
    }
    
    public function update($id) {
        if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('users');
        }
        
        if (!hasPermission('users.edit')) {
            showError('Sin permisos para editar usuarios', 403);
        }
        
        $pdo = getDBConnection();
        
        // Verificar que existe
        $stmt = $pdo->prepare("SELECT id FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        if (!$stmt->fetch()) {
            flash('error', 'Usuario no encontrado');
            redirect('users');
        }
        
        $data = [
            'nombre' => sanitize($_POST['nombre'] ?? ''),
            'email' => sanitize($_POST['email'] ?? ''),
            'rol' => sanitize($_POST['rol'] ?? 'empleado'),
            'permisos' => json_encode($_POST['permisos'] ?? [])
        ];
        
        // Actualizar contraseña solo si se proporciona
        if (!empty($_POST['password'])) {
            $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }
        
        try {
            if (isset($data['password'])) {
                $stmt = $pdo->prepare("UPDATE {$this->table} SET nombre = ?, email = ?, password = ?, rol = ?, permisos = ? WHERE id = ?");
                $stmt->execute([$data['nombre'], $data['email'], $data['password'], $data['permisos'], $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE {$this->table} SET nombre = ?, email = ?, rol = ?, permisos = ? WHERE id = ?");
                $stmt->execute([$data['nombre'], $data['email'], $data['rol'], $data['permisos'], $id]);
            }
            
            flash('success', 'Usuario actualizado exitosamente');
            redirect('users');
        } catch (PDOException $e) {
            flash('error', 'Error al actualizar usuario');
            redirect('users/edit/' . $id);
        }
    }
    
    public function delete($id) {
        if (!isLoggedIn()) {
            redirect('login');
        }
        
        if (!hasPermission('users.delete')) {
            showError('Sin permisos para eliminar usuarios', 403);
        }
        
        $pdo = getDBConnection();
        
        try {
            // Eliminación lógica (soft delete)
            $stmt = $pdo->prepare("UPDATE {$this->table} SET activo = 0 WHERE id = ?");
            $stmt->execute([$id]);
            
            flash('success', 'Usuario eliminado exitosamente');
        } catch (PDOException $e) {
            flash('error', 'Error al eliminar usuario');
        }
        
        redirect('users');
    }
}