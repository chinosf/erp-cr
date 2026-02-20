<?php
/**
 * Controlador Base - ERP-CR
 */

class Controller {
    protected $db;
    protected $session;
    protected $viewData = [];

    public function __construct() {
        $this->db = getDBConnection();
        $this->startSession();
    }

    protected function startSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_name(SESSION_NAME);
            session_start();
        }
    }

    protected function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    protected function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: ?modulo=login');
            exit;
        }
    }

    protected function hasPermission($permission) {
        if (!$this->isLoggedIn()) {
            return false;
        }
        // Implementar verificación de permisos
        return true;
    }

    protected function set($key, $value) {
        $this->viewData[$key] = $value;
    }

    protected function get($key) {
        return $this->viewData[$key] ?? null;
    }

    protected function render($template, $data = []) {
        // Crear instancia de View
        $viewObj = new View();

        // Asignar datos
        foreach ($data as $key => $value) {
            $viewObj->assign($key, $value);
        }

        // Renderizar con el layout
        $viewObj->render($template, 'layout');
    }

    protected function redirect($url) {
        header('Location: ' . $url);
        exit;
    }

    protected function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function sanitize($input) {
        if (is_array($input)) {
            return array_map([$this, 'sanitize'], $input);
        }
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }

    protected function validateCSRF() {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
            die('Error de validación CSRF');
        }
    }

    protected function generateCSRF() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public function index() {
        echo "Método index del controlador base";
    }
}