<?php
// Configuración general de la aplicación
define('APP_NAME', 'Kronos');
define('APP_URL', 'http://localhost/kronos/public');
define('TIMEZONE', 'America/Bogota');

// Configurar zona horaria
date_default_timezone_set(TIMEZONE);

// Configurar errores (cambiar a 0 en producción)
error_reporting(E_ALL);
ini_set('display_errors', 1);