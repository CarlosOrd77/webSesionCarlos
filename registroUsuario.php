<?php
session_start();
include("mysql_connect.php");
echo "Conexión OK a la base de datos 'sesion'";
/**
 * Verificar si el correo ya existe en la tabla usuarios
 */
function verificarCorreoUnico($correo, $mysqli) {
    $consulta = "SELECT COUNT(*) AS total FROM usuarios WHERE correo = ?";
    $declaracion = $mysqli->prepare($consulta);

    if ($declaracion === false) {
        echo "Error al preparar la consulta: " . $mysqli->error;
        exit();
    }

    $declaracion->bind_param("s", $correo);

    if ($declaracion->execute() === false) {
        echo "Error al ejecutar la consulta: " . $mysqli->error;
        exit();
    }

    $resultado = $declaracion->get_result();
    $fila = $resultado->fetch_assoc();
    $total = $fila['total'];

    return $total > 0; // true si ya existe
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Nombres de los inputs del formulario
    $nombre     = $_POST["nombre"] ?? "";
    $correo     = $_POST["correo"] ?? "";
    $clave      = $_POST["contrasena"] ?? "";

    // Validaciones básicas
    $nombre = trim($nombre);
    $correo = trim($correo);

    if ($nombre === "" || $correo === "" || $clave === "") {
        echo "Todos los campos son obligatorios.";
        exit();
    }

    // Validando Nombre (solo letras y espacios)
    if (!preg_match('/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/u', $nombre)) {
        echo "El nombre solo debe contener letras y espacios.";
        exit();
    }

    // Validar formato de correo
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        echo "Por favor, ingresa un correo válido.";
        exit();
    }

    // Validar longitud mínima de contraseña
    if (strlen($clave) < 8) {
        echo "La contraseña debe tener al menos 8 caracteres.";
        exit();
    }

    // Verificar correo único
    if (verificarCorreoUnico($correo, $mysqli)) {
        echo "El correo electrónico ya está registrado. Por favor, utiliza otro.";
        exit();
    }

    // Hashear contraseña
    $clave_hash = password_hash($clave, PASSWORD_DEFAULT);

    // Insertar en la base de datos
    $consulta = "INSERT INTO usuarios (nombre, correo, contrasena_hash) VALUES (?, ?, ?)";
    $declaracion = $mysqli->prepare($consulta);

    if ($declaracion === false) {
        echo "Error al preparar la consulta: " . $mysqli->error;
        exit();
    }

    $declaracion->bind_param("sss", $nombre, $correo, $clave_hash);

    if ($declaracion->execute() === false) {
        echo "Error al registrar el usuario: " . $mysqli->error;
        exit();
    } else {
        // (Opcional) Mensaje en sesión para mostrar en la página de login
        // $_SESSION['mensaje'] = "Usuario creado exitosamente.";

        // Redirigir a la página de inicio de sesión (ajusta el nombre según tu proyecto)
        header("Location: inicioSesion.php");
        exit();
    }
} else {
    echo "Acceso no autorizado.";
}
?>
