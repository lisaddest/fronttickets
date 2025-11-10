<?php
define('DB_TYPE', 'json'); // 'json' o 'mysql'
define('DB_HOST', 'localhost');
define('DB_NAME', 'tickets_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DATA_PATH', '../storage/data/');

// Crear directorio de datos si no existe
if (!is_dir(DATA_PATH)) {
    mkdir(DATA_PATH, 0777, true);
}
?>
