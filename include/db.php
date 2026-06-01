<?php
// Parámetros de conexión — hosting InfinityFree
define('DB_HOST', 'sql107.infinityfree.com');
define('DB_PORT', '3306');
define('DB_USER', 'if0_42064781');
define('DB_PASS', 'UIY6TSgxXu0FU');
define('DB_NAME', 'if0_42064781_proyecto');

// Establecer conexión con MySQL
$conexion = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Verificar si la conexión fue exitosa
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Configurar charset para soportar tildes y caracteres especiales
mysqli_set_charset($conexion, 'utf8');
?>