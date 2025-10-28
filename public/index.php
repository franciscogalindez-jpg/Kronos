<?php
// Punto de entrada de la aplicación
session_start();

// Cargar configuración
require_once '../config/database.php';
require_once '../config/app.php';

// Autoload de clases
spl_autoload_register(function ($class) {
    $paths = [
        '../app/controllers/',
        '../app/models/',
        '../app/helpers/'
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Cargar rutas
require_once '../routes/web.php';