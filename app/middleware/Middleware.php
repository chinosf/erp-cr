<?php
/**
 * Middleware de Autenticación - ERP-CR
 */

class AuthMiddleware {
    public function handle($request, $next) {
        if (!isLoggedIn()) {
            if (isAjaxRequest()) {
                jsonResponse(['error' => 'No autorizado'], 401);
            }
            redirect('login');
        }
        
        return $next($request);
    }
}

/**
 * Middleware de Permisos
 */
class PermissionMiddleware {
    private $permissions = [];

    public function __construct($permissions) {
        $this->permissions = $permissions;
    }

    public function handle($request, $next) {
        $user = currentUser();
        
        if (!$user) {
            redirect('login');
        }
        
        // Verificar permisos
        foreach ($this->permissions as $permission) {
            if (!hasPermission($permission)) {
                if (isAjaxRequest()) {
                    jsonResponse(['error' => 'Sin permisos'], 403);
                }
                showError('No tiene permisos para acceder a este recurso', 403);
            }
        }
        
        return $next($request);
    }
}

/**
 * Middleware de CSRF
 */
class CsrfMiddleware {
    public function handle($request, $next) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
            
            if (!$token || !verifyCSRF($token)) {
                jsonResponse(['error' => 'Token CSRF inválido'], 400);
            }
        }
        
        return $next($request);
    }
}

/**
 * Middleware de Logging
 */
class LogMiddleware {
    public function handle($request, $next) {
        $startTime = microtime(true);
        
        $response = $next($request);
        
        $endTime = microtime(true);
        $duration = round(($endTime - $startTime) * 1000, 2);
        
        // Log de la solicitud
        logMessage('info', sprintf(
            '%s %s - %d - %dms',
            $_SERVER['REQUEST_METHOD'],
            $_SERVER['REQUEST_URI'],
            http_response_code(),
            $duration
        ));
        
        return $response;
    }
}

/**
 * Middleware de CORS
 */
class CorsMiddleware {
    public function handle($request, $next) {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(204);
            exit;
        }
        
        return $next($request);
    }
}

/**
 * Middleware de Cache
 */
class CacheMiddleware {
    private $ttl = 3600;

    public function __construct($ttl = 3600) {
        $this->ttl = $ttl;
    }

    public function handle($request, $next) {
        // No cachear solicitudes POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $next($request);
        }
        
        $cacheKey = md5($_SERVER['REQUEST_URI']);
        $cached = getCache($cacheKey);
        
        if ($cached !== false) {
            echo $cached;
            return;
        }
        
        $response = $next($request);
        
        setCache($cacheKey, $response, $this->ttl);
        
        return $response;
    }
}

/**
 * Verificar si es solicitud AJAX
 */
if (!function_exists('isAjaxRequest')) {
    function isAjaxRequest() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}

/**
 * Responder JSON
 */
if (!function_exists('jsonResponse')) {
    function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

/**
 * Mostrar página de error
 */
if (!function_exists('showError')) {
    function showError($message, $code = 500) {
        http_response_code($code);
        include APP_PATH . '/app/tpl/errors/' . $code . '.php';
        exit;
    }
}