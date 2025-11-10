<?php
// Actualizar el autoloader para incluir Auth
spl_autoload_register(function ($class) {
    $paths = [
        '../app/Controllers/',
        '../app/Models/',
        '../core/'
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Incluir configuración
require_once '../config/database.php';

// Inicializar sesión
session_start();

// Incluir rutas
require_once '../routes/web.php';

// Inicializar router
$router = new Router();

// Obtener la ruta actual
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = str_replace('/public', '', $uri);

// Ejecutar la ruta
$router->dispatch($uri, $_SERVER['REQUEST_METHOD']);
?>
