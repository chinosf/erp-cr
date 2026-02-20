<?php
/**
 * Punto de Entrada Principal - ERP-CR
 */

// Definir constantes base
define('APP_PATH', dirname(__DIR__));
define('PUBLIC_PATH', APP_PATH . '/public');

// Iniciar sesión
session_start();

// Cargar autoloader y helpers
require_once APP_PATH . '/app/helpers/functions.php';

// Cargar configuración
$appConfig = config('app');

// Debug mode
if ($appConfig['debug'] ?? false) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

// Cargar core classes
require_once APP_PATH . '/app/core/App.php';
require_once APP_PATH . '/app/core/Controller.php';
require_once APP_PATH . '/app/core/Model.php';
require_once APP_PATH . '/app/core/View.php';
require_once APP_PATH . '/app/core/Router.php';

// Instanciar aplicación
$app = new App();

// Ejecutar
$app->run();