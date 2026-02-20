<?php
/**
 * Aplicación Principal - ERP-CR
 */

class App {
    private $router;
    private $modulo;
    private $accion;
    private $params = [];

    public function __construct() {
        $this->router = new Router();
        $this->parseRequest();
    }

    /**
     * Parsear solicitud
     */
    private function parseRequest() {
        $this->modulo = $_GET['modulo'] ?? 'dashboard';
        $this->accion = $_GET['accion'] ?? 'index';
        $this->params = array_diff_key($_GET, ['modulo' => '', 'accion' => '']);
    }

    /**
     * Ejecutar aplicación
     */
    public function run() {
        $this->defineRoutes();
        
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $_SERVER['REQUEST_URI'];
        
        // Si es una solicitud AJAX, despachar por router
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            $this->router->dispatch($method, $uri);
            return;
        }
        
        // Renderizar módulo
        $this->renderModulo();
    }

    /**
     * Definir rutas
     */
    private function defineRoutes() {
        $this->router->get('/', 'Dashboard@index');
        $this->router->get('/login', 'Login@index');
        $this->router->post('/login', 'Login@login');
        $this->router->get('/logout', 'Login@logout');
        
        // Rutas AJAX
        $this->router->get('/api/usuarios', 'Usuario@listar');
        $this->router->post('/api/usuarios', 'Usuario@guardar');
        $this->router->delete('/api/usuarios/{id}', 'Usuario@eliminar');
    }

    /**
     * Renderizar módulo
     */
    private function renderModulo() {
        // Prefijo para carpetas de módulos
        $moduloFolder = 'modulo_' . $this->modulo;
        $moduloPath = APP_PATH . '/app/modulos/' . $moduloFolder;
        $classFile = $moduloPath . '/class/' . ucfirst($this->modulo) . '.php';
        $tplFile = $moduloPath . '/tpl/index.php';
        
        // Incluir archivo de clase del módulo
        if (file_exists($classFile)) {
            require_once $classFile;
            $className = ucfirst($this->modulo);
            
            if (class_exists($className)) {
                $controller = new $className();
                
                if (method_exists($controller, $this->accion)) {
                    $controller->{$this->accion}();
                    return;
                }
            }
        }
        
        // Si no hay clase, renderizar template directamente
        if (file_exists($tplFile)) {
            $view = new View();
            $view->render($this->modulo . '/' . $this->modulo);
            return;
        }
        
        // Módulo no encontrado
        http_response_code(404);
        echo "Módulo no encontrado: " . $this->modulo;
    }

    /**
     * Obtener módulo actual
     */
    public function getModulo() {
        return $this->modulo;
    }

    /**
     * Obtener acción actual
     */
    public function getAccion() {
        return $this->accion;
    }
}