<?php
session_start();
$sesionCerrada = false;

if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_unset();
    session_destroy();
    $sesionCerrada = true;
}

$nombreUsuario = isset($_SESSION["usuario_nombre"])
    ? $_SESSION["usuario_nombre"]
    : "Usuario";

$tituloPagina = $sesionCerrada
    ? "Página de sesión - Cerrada"
    : "Página de sesión - " . $nombreUsuario;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title><?php echo htmlspecialchars($tituloPagina); ?></title>
    <link rel="stylesheet" href="cascada.css" />
</head>
<body>

<header class="header">
    <div style="display:flex; align-items:center; justify-content:space-between; max-width:960px; margin:0 auto;">
        <h2>Página de Sesión</h2>

        <?php if (!$sesionCerrada): ?>
        <form method="get" action="">
            <button type="submit" name="logout" value="1">Cerrar sesión</button>
        </form>
        <?php endif; ?>
    </div>
</header>

<?php if ($sesionCerrada): ?>
    <div class="container">
        <h1>Sesión cerrada</h1>
        <a href="index.php"><button>Inicio</button></a>
    </div>
<?php else: ?>
    <div class="container">
        <h1><?php echo htmlspecialchars($nombreUsuario); ?></h1>
    </div>
<?php endif; ?>

<footer class="footer">
    <p>© 2025 Página de Sesión</p>
</footer>

</body>
</html>