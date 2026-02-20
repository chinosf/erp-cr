<?php
/**
 * Configuración de Base de Datos - ERP-CR
 * Sistema de Planificación de Recursos Empresariales
 */

if(!defined('DB_TYPE')) define('DB_TYPE', 'mysql');
if(!defined('DB_HOST')) define('DB_HOST', 'localhost');
if(!defined('DB_NAME')) define('DB_NAME', 'erp_cr');
if(!defined('DB_USER')) define('DB_USER', 'root');
if(!defined('DB_PASS')) define('DB_PASS', '');
if(!defined('DB_CHARSET')) define('DB_CHARSET', 'utf8mb4');

/**
 * Configuración de Conexión PDO
 */
if (!function_exists('getDBConnection')) {
    function getDBConnection() {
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
    }
}