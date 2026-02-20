<?php
/**
 * Configuración General de la Aplicación - ERP-CR
 */

if(!defined('APP_NAME')) define('APP_NAME', 'ERP-CR');
if(!defined('APP_VERSION')) define('APP_VERSION', '1.0.0');
if(!defined('APP_URL')) define('APP_URL', 'http://127.0.0.26/erp-cr');
if(!defined('APP_PATH')) define('APP_PATH', __DIR__ . '/../..');

// Configuración de sesión
define('SESSION_LIFETIME', 3600);
define('SESSION_NAME', 'ERP-CR-SESSION');

// Configuración de timezone
define('TIMEZONE', 'America/Costa_Rica');

// Configuración de errores
if(!defined('DEBUG_MODE')) define('DEBUG_MODE', true);
if(!defined('ERROR_REPORTING')) define('ERROR_REPORTING', E_ALL);

// Configuración de seguridad
define('HASH_COST', 12);
define('TOKEN_EXPIRY', 86400);

// Moneda y formato
define('CURRENCY_SYMBOL', '₡');
define('CURRENCY_CODE', 'CRC');
define('DATE_FORMAT', 'd/m/Y');
define('DATETIME_FORMAT', 'd/m/Y H:i:s');