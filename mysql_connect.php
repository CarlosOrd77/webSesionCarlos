<?php
include("config.php");

$mysqli = new mysqli($host, $user_DB, $user_passDB, $db_name);

if ($mysqli->connect_errno) {
    echo "Error en la base de datos: " . $mysqli->connect_error;
    exit();
}

// Establecer el charset para evitar problemas con tildes y ñ
if (!$mysqli->set_charset("utf8mb4")) {
    echo "Error al configurar el charset: " . $mysqli->error;
    exit();
}
?>
 