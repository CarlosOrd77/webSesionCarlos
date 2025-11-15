<?php
session_start();
include("mysql_connect.php"); // aquí se crea $mysqli con config.php

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $correo     = $_POST["correo"] ?? "";
    $contrasena = $_POST["contrasena"] ?? "";

    $correo     = trim($correo);
    $contrasena = trim($contrasena);

    if ($correo === "" || $contrasena === "") {
        echo "Debes ingresar correo y contraseña.";
        exit();
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        echo "Formato de correo no válido.";
        exit();
    }

    // Buscar usuario por correo
    $sql = "SELECT id, nombre, correo, contrasena_hash
            FROM usuarios
            WHERE correo = ?";

    $stmt = $mysqli->prepare($sql);

    if ($stmt === false) {
        echo "Error al preparar la consulta: " . $mysqli->error;
        exit();
    }

    $stmt->bind_param("s", $correo);

    if ($stmt->execute() === false) {
        echo "Error al ejecutar la consulta: " . $mysqli->error;
        exit();
    }

    $resultado = $stmt->get_result();
    $usuario = $resultado->fetch_assoc();
    $stmt->close();

    // Verificar si existe el usuario
    if (!$usuario) {
        echo "Correo o contraseña incorrectos.";
        exit();
    }

    // Verificar contraseña usando el hash almacenado
    if (!password_verify($contrasena, $usuario["contrasena_hash"])) {
        echo "Correo o contraseña incorrectos.";
        exit();
    }

    // Si llega aquí, login correcto -> guardar datos en sesión
    $_SESSION["usuario_id"]     = $usuario["id"];
    $_SESSION["usuario_nombre"] = $usuario["nombre"];
    $_SESSION["usuario_correo"] = $usuario["correo"];

    // Redirigir al panel privado
    header("Location: panel.php");
    exit();

} else {
    // Si entran por GET, regresamos al inicio (index.php)
    header("Location: index.php");
    exit();
}
?>
