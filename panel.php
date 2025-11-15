<?php
session_start();

/*
 Si quieres obligar a que solo entren usuarios logueados, descomenta esto:
if (!isset($_SESSION["usuario_id"])) {
    header("Location: index.php");
    exit();
}
*/

// Si viene ?logout=1 en la URL, cerramos sesión
$sesionCerrada = false;

if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_unset();
    session_destroy();
    $sesionCerrada = true;
}

// Nombre del usuario (si existe en la sesión)
$nombreUsuario = isset($_SESSION["usuario_nombre"])
    ? $_SESSION["usuario_nombre"]
    : "Usuario";

// Título dinámico
$tituloPagina = $sesionCerrada
    ? "Sesión cerrada"
    : "Panel - Bienvenido " . $nombreUsuario;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title><?php echo htmlspecialchars($tituloPagina); ?></title>
    <link rel="stylesheet" href="estilos.css" />
</head>
<body>

    <!-- ENCABEZADO CON BOTÓN DE CERRAR SESIÓN -->
    <header class="header">
        <div style="display:flex; align-items:center; justify-content:space-between; max-width:960px; margin:0 auto;">
            <h2>Página Web Jairo Saritama</h2>

            <?php if (!$sesionCerrada): ?>
            <form method="get" action="" style="margin:0;">
                <button type="submit" name="logout" value="1">
                    Cerrar sesión
                </button>
            </form>
            <?php endif; ?>
        </div>
    </header>

    <?php if ($sesionCerrada): ?>
        <!-- VISTA CUANDO YA SE CERRÓ LA SESIÓN -->
        <div class="container">
            <h1>Sesión cerrada</h1>
            <p class="note">
                Has cerrado sesión correctamente.
            </p>
            <a href="index.php">
                <button>Volver al inicio</button>
            </a>
        </div>
    <?php else: ?>
        <!-- VISTA NORMAL DEL PANEL CUANDO LA SESIÓN SIGUE ACTIVA -->
        <div class="container">
            <h1>
                Bienvenido,
                <?php echo htmlspecialchars($nombreUsuario); ?> 👋
            </h1>

            <p style="margin-top:1rem;">
                Este es tu panel personal. Desde aquí podrías acceder a información
                exclusiva de tu cuenta, módulos de administración, historial, etc.
            </p>

            <h2 style="margin-top:1.5rem; font-size:1.2rem;">Importancia del inicio de sesión</h2>
            <p>
                El inicio de sesión permite identificar a cada usuario de forma única,
                proteger su información y ofrecerle una experiencia personalizada.
                Gracias a esto se pueden guardar preferencias, historial de acciones,
                y evitar que personas no autorizadas accedan a datos sensibles.
            </p>

            <ul style="margin-top:1rem; margin-left:1.2rem;">
                <li>Protege la información personal y financiera del usuario.</li>
                <li>Permite llevar un registro de actividades y acciones realizadas.</li>
                <li>Facilita mostrar contenido adaptado a cada usuario.</li>
                <li>Ayuda a cumplir políticas de seguridad y privacidad.</li>
            </ul>

            <p style="margin-top:1rem;">
                Recuerda siempre cerrar sesión al terminar de usar la aplicación,
                especialmente si estás en un computador público o compartido.
            </p>
        </div>
    <?php endif; ?>

    <footer class="footer">
        <p>© 2025 Página Web Jairo Saritama - Todos los derechos reservados</p>
    </footer>

</body>
</html>
