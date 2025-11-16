<?php


//variables de la base de datos
$host="127.0.0.1";
$user_DB="root";
$user_passDB="3@";
$db_name="usuario";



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

session_start();
include("mysql_connect.php");
echo "OK";

function verificarCorreoUnico($correo, $mysqli) {
    $sqlConsulta = "SELECT COUNT(*) AS total FROM usuarios WHERE correo = ?";
    $stmt = $mysqli->prepare($sqlConsulta);

    if ($stmt === false) {
        echo "PrepErr: " . $mysqli->error;
        exit();
    }

    $stmt->bind_param("s", $correo);

    if ($stmt->execute() === false) {
        echo "ExecErr: " . $mysqli->error;
        exit();
    }

    $res = $stmt->get_result();
    $registro = $res->fetch_assoc();
    $cantidad = $registro['total'];

    return $cantidad > 0;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "No permitido";
    exit();
}

$nombreInput = $_POST["nombre"] ?? "";
$correoInput = $_POST["correo"] ?? "";
$claveInput  = $_POST["contrasena"] ?? "";

$nombreInput = trim($nombreInput);
$correoInput = trim($correoInput);

if ($nombreInput === "" || $correoInput === "" || $claveInput === "") {
    echo "Faltan datos";
    exit();
}

if (strlen($claveInput) < 8) {
    echo "Clave corta";
    exit();
}

if (!filter_var($correoInput, FILTER_VALIDATE_EMAIL)) {
    echo "Correo inválido";
    exit();
}

if (!preg_match('/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/u', $nombreInput)) {
    echo "Nombre inválido";
    exit();
}

if (verificarCorreoUnico($correoInput, $mysqli)) {
    echo "Correo usado";
    exit();
}

$claveEncriptada = password_hash($claveInput, PASSWORD_DEFAULT);

$sqlInsert = "INSERT INTO usuarios (nombre, correo, contrasena_hash) VALUES (?, ?, ?)";
$stmtInsert = $mysqli->prepare($sqlInsert);

if ($stmtInsert === false) {
    echo "PrepErr2: " . $mysqli->error;
    exit();
}

$stmtInsert->bind_param("sss", $nombreInput, $correoInput, $claveEncriptada);

if ($stmtInsert->execute() === false) {
    echo "RegErr: " . $mysqli->error;
    exit();
} else {
    header("Location: inicioSesion.php");
    exit();
}
?>
