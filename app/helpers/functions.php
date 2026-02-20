<?php
	/**
		* Funciones de Helpers - ERP-CR
	*/
	// Obtener conexión a base de datos
	if (!function_exists('getDBConnection')) {
		function getDBConnection() {
			static $pdo = null;
			if ($pdo === null) {
				$config = require APP_PATH . '/app/config/database.php';
			
				try {
						$dsn = DB_TYPE . ':host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
						$options = [
							PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
							PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
							PDO::ATTR_EMULATE_PREPARES => false,
							PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
						];
						return new PDO($dsn, DB_USER, DB_PASS, $options);
					} catch (PDOException $e) {
						die('Error de conexión a la base de datos: ' . $e->getMessage());
				}
				//getDBConnection();
			}
			return $pdo;
		}
	}
	// Obtener configuración
	if (!function_exists('config')) {
		function config($key) {
			static $configs = [];
			$file = strtok($key, '.');
			$key = strtok('.');
			if (!isset($configs[$file])) {
				$configs[$file] = require APP_PATH . '/app/config/' . $file . '.php';
			}
			return $key ? ($configs[$file][$key] ?? null) : $configs[$file];
		}
	}
	// Generar URL
	if (!function_exists('url')) {
		function url($path = '') {
			return APP_URL . '/' . ltrim($path, '/');
		}
	}
	// Redireccionar
	if (!function_exists('redirect')) {
		function redirect($url) {
			header('Location: ' . url($url));
			exit;
		}
	}
	// Sanitizar entrada
	if (!function_exists('sanitize')) {
		function sanitize($input) {
			if (is_array($input)) {
				return array_map('sanitize', $input);
			}
			return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
		}
	}
	// Escapar HTML
	if (!function_exists('e')) {
		function e($string) {
			return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
		}
	}
	// Formatear fecha
	if (!function_exists('formatDate')) {
		function formatDate($date, $format = 'd/m/Y') {
			if (!$date) return '';
			$d = new DateTime($date);
			return $d->format($format);
		}
	}
	// Formatear moneda
	if (!function_exists('formatCurrency')) {
		function formatCurrency($amount, $symbol = '₡') {
			return $symbol . ' ' . number_format($amount, 2, ',', '.');
		}
	}
	// Generar token CSRF
	if (!function_exists('generateCSRF')) {
		function generateCSRF() {
			if (!isset($_SESSION['csrf_token'])) {
				$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
			}
			return $_SESSION['csrf_token'];
		}
	}
	// Verificar token CSRF
	if (!function_exists('verifyCSRF')) {
		function verifyCSRF($token) {
			return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
		}
	}
	// Obtener usuario actual
	if (!function_exists('currentUser')) {
		function currentUser() {
			return $_SESSION['user'] ?? null;
		}
	}
	// Verificar si está logueado
	if (!function_exists('isLoggedIn')) {
		function isLoggedIn() {
			return isset($_SESSION['user_id']);
		}
	}
	// Verificar permisos
	if (!function_exists('hasPermission')) {
		function hasPermission($permission) {
			$user = currentUser();
			if (!$user) return false;
			// Verificar en permisos del usuario
			return in_array($permission, $user['permisos'] ?? []);
		}
	}
	// Flash message - obtener todos los mensajes o establecer uno nuevo
	if (!function_exists('flash')) {
		function flash($key = null, $message = null) {
			if ($key === null && $message === null) {
				// Obtener todos los mensajes flash
				return $_SESSION['flash'] ?? [];
			}
			if ($message === null) {
				// Obtener mensaje específico
				return $_SESSION['flash'][$key] ?? null;
			}
			// Establecer mensaje
			$_SESSION['flash'][$key] = $message;
		}
	}
	// Verificar si existe un tipo de mensaje flash
	if (!function_exists('hasFlash')) {
		function hasFlash($type) {
			return isset($_SESSION['flash'][$type]);
		}
	}
	// Mostrar mensajes flash
	if (!function_exists('showFlash')) {
		function showFlash() {
			if (isset($_SESSION['flash'])) {
				foreach ($_SESSION['flash'] as $type => $message) {
					echo '<div class="alert alert-' . e($type) . '">' . e($message) . '</div>';
				}
				unset($_SESSION['flash']);
			}
		}
	}
	// Dump and die (debug)
	if (!function_exists('dd')) {
		function dd(...$vars) {
			echo '<pre>';
			foreach ($vars as $var) {
				print_r($var);
			}
			echo '</pre>';
			exit;
		}
	}
	// Traducir texto
	if (!function_exists('__')) {
		function __($key, $lang = null) {
			static $translations = [];
			$lang = $lang ?? config('app.locale') ?? 'es';
			$file = APP_PATH . '/app/lang/' . $lang . '.php';
			if (!isset($translations[$lang])) {
				$translations[$lang] = file_exists($file) ? require $file : [];
			}
			return $translations[$lang][$key] ?? $key;
		}
	}	