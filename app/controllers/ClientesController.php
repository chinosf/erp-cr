<?php
/**
 * Controlador de Clientes - ERP-CR
 */

class ClientesController extends Controller {
    private $table = 'clientes';
    
    public function index() {
        if (!isLoggedIn()) {
            redirect('login');
        }
        
        $pdo = getDBConnection();
        $stmt = $pdo->query("SELECT * FROM {$this->table} WHERE activo = 1 ORDER BY created_at DESC");
        $clientes = $stmt->fetchAll();
        
        $this->view('clientes/index', [
            'title' => 'Clientes | ERP-CR',
            'clientes' => $clientes
        ]);
    }
    
    public function create() {
        if (!isLoggedIn()) {
            redirect('login');
        }
        
        $this->view('clientes/create', [
            'title' => 'Nuevo Cliente | ERP-CR'
        ]);
    }
    
    public function store() {
        if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('clientes');
        }
        
        $data = [
            'nombre' => sanitize($_POST['nombre'] ?? ''),
            'email' => sanitize($_POST['email'] ?? ''),
            'telefono' => sanitize($_POST['telefono'] ?? ''),
            'direccion' => sanitize($_POST['direccion'] ?? ''),
            'cedula' => sanitize($_POST['cedula'] ?? ''),
            'activo' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        if (empty($data['nombre'])) {
            flash('error', 'El nombre es requerido');
            redirect('clientes/create');
        }
        
        try {
            $pdo = getDBConnection();
            $stmt = $pdo->prepare("INSERT INTO {$this->table} (nombre, email, telefono, direccion, cedula, activo, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$data['nombre'], $data['email'], $data['telefono'], $data['direccion'], $data['cedula'], $data['activo'], $data['created_at']]);
            
            flash('success', 'Cliente creado exitosamente');
            redirect('clientes');
        } catch (PDOException $e) {
            flash('error', 'Error al crear cliente');
            redirect('clientes/create');
        }
    }
    
    public function edit($id) {
        if (!isLoggedIn()) {
            redirect('login');
        }
        
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        $cliente = $stmt->fetch();
        
        if (!$cliente) {
            showError('Cliente no encontrado', 404);
        }
        
        $this->view('clientes/edit', [
            'title' => 'Editar Cliente | ERP-CR',
            'cliente' => $cliente
        ]);
    }
    
    public function update($id) {
        if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('clientes');
        }
        
        $pdo = getDBConnection();
        
        $data = [
            'nombre' => sanitize($_POST['nombre'] ?? ''),
            'email' => sanitize($_POST['email'] ?? ''),
            'telefono' => sanitize($_POST['telefono'] ?? ''),
            'direccion' => sanitize($_POST['direccion'] ?? ''),
            'cedula' => sanitize($_POST['cedula'] ?? '')
        ];
        
        try {
            $stmt = $pdo->prepare("UPDATE {$this->table} SET nombre = ?, email = ?, telefono = ?, direccion = ?, cedula = ? WHERE id = ?");
            $stmt->execute([$data['nombre'], $data['email'], $data['telefono'], $data['direccion'], $data['cedula'], $id]);
            
            flash('success', 'Cliente actualizado exitosamente');
            redirect('clientes');
        } catch (PDOException $e) {
            flash('error', 'Error al actualizar cliente');
            redirect('clientes/edit/' . $id);
        }
    }
    
    public function delete($id) {
        if (!isLoggedIn()) {
            redirect('login');
        }
        
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("UPDATE {$this->table} SET activo = 0 WHERE id = ?");
        $stmt->execute([$id]);
        
        flash('success', 'Cliente eliminado');
        redirect('clientes');
    }
}