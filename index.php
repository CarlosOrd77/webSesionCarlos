<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
<link rel="stylesheet" href="estilos.css">

    <title>Iniciar Sesión</title>

</head>
<body>

    <header class="header">
        <h2>Página Web Jairo Saritama</h2>
    </header>

    <div class="container">
        <h1>Inicio de Sesión</h1>

        <!-- FORMULARIO DE LOGIN -->
        <form class="form" action="login.php" method="post">
            <label for="correo">Correo electrónico</label>
            <input
                type="email"
                id="correo"
                name="correo"
                placeholder="ejemplo@correo.com"
                required
            />

            <label for="contrasena">Contraseña</label>
            <input
                type="password"
                id="contrasena"
                name="contrasena"
                placeholder="Tu contraseña"
                required
            />

            <button type="submit">Iniciar sesión</button>
        </form>

        <p class="note">
            ¿No tienes cuenta?
            <a href="registro.php">Regístrate aquí</a>
        </p>
    </div>

    <footer class="footer">
        <p>© 2025 Página Web Jairo Saritama - Todos los derechos reservados</p>
    </footer>

</body>
</html>
