<?php
/**
 * Controlador de Productos - ERP-CR
 */

class ProductosController extends Controller {
    private $table = 'productos';
    
    public function index() {
        if (!isLoggedIn()) {
            redirect('login');
        }
        
        $pdo = getDBConnection();
        $stmt = $pdo->query("SELECT * FROM {$this->table} WHERE activo = 1 ORDER BY created_at DESC");
        $productos = $stmt->fetchAll();
        
        $this->view('productos/index', [
            'title' => 'Productos | ERP-CR',
            'productos' => $productos
        ]);
    }
    
    public function create() {
        if (!isLoggedIn()) {
            redirect('login');
        }
        
        $this->view('productos/create', [
            'title' => 'Nuevo Producto | ERP-CR'
        ]);
    }
    
    public function store() {
        if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('productos');
        }
        
        $data = [
            'codigo' => sanitize($_POST['codigo'] ?? ''),
            'nombre' => sanitize($_POST['nombre'] ?? ''),
            'descripcion' => sanitize($_POST['descripcion'] ?? ''),
            'precio' => floatval($_POST['precio'] ?? 0),
            'stock' => intval($_POST['stock'] ?? 0),
            'categoria' => sanitize($_POST['categoria'] ?? ''),
            'activo' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        if (empty($data['codigo']) || empty($data['nombre'])) {
            flash('error', 'Código y nombre son requeridos');
            redirect('productos/create');
        }
        
        try {
            $pdo = getDBConnection();
            $stmt = $pdo->prepare("INSERT INTO {$this->table} (codigo, nombre, descripcion, precio, stock, categoria, activo, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$data['codigo'], $data['nombre'], $data['descripcion'], $data['precio'], $data['stock'], $data['categoria'], $data['activo'], $data['created_at']]);
            
            flash('success', 'Producto creado exitosamente');
            redirect('productos');
        } catch (PDOException $e) {
            flash('error', 'Error al crear producto');
            redirect('productos/create');
        }
    }
    
    public function edit($id) {
        if (!isLoggedIn()) {
            redirect('login');
        }
        
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        $producto = $stmt->fetch();
        
        if (!$producto) {
            showError('Producto no encontrado', 404);
        }
        
        $this->view('productos/edit', [
            'title' => 'Editar Producto | ERP-CR',
            'producto' => $producto
        ]);
    }
    
    public function update($id) {
        if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('productos');
        }
        
        $pdo = getDBConnection();
        
        $data = [
            'codigo' => sanitize($_POST['codigo'] ?? ''),
            'nombre' => sanitize($_POST['nombre'] ?? ''),
            'descripcion' => sanitize($_POST['descripcion'] ?? ''),
            'precio' => floatval($_POST['precio'] ?? 0),
            'stock' => intval($_POST['stock'] ?? 0),
            'categoria' => sanitize($_POST['categoria'] ?? '')
        ];
        
        try {
            $stmt = $pdo->prepare("UPDATE {$this->table} SET codigo = ?, nombre = ?, descripcion = ?, precio = ?, stock = ?, categoria = ? WHERE id = ?");
            $stmt->execute([$data['codigo'], $data['nombre'], $data['descripcion'], $data['precio'], $data['stock'], $data['categoria'], $id]);
            
            flash('success', 'Producto actualizado exitosamente');
            redirect('productos');
        } catch (PDOException $e) {
            flash('error', 'Error al actualizar producto');
            redirect('productos/edit/' . $id);
        }
    }
    
    public function delete($id) {
        if (!isLoggedIn()) {
            redirect('login');
        }
        
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("UPDATE {$this->table} SET activo = 0 WHERE id = ?");
        $stmt->execute([$id]);
        
        flash('success', 'Producto eliminado');
        redirect('productos');
    }
}