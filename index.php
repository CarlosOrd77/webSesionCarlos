<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Acceso </title>
    <link rel="stylesheet" href="cascada.css" />
</head>
<body>

    <header class="header">
        <div class="header-content">
            <h1 class="logo">Portal Carlos Ordoñez</h1>
            <p class="subtitle">Accede a tu cuenta o crea una nueva en pocos pasos</p>
        </div>
    </header>
    <main class="main">
        <div class="container">
            <h2 class="title">Inicio de Sesión</h2>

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

                <div class="actions">
                    <button type="submit" class="btn btn-login">
                        Iniciar sesión
                    </button>


                    <a href="admision.php" class="btn btn-register">
                        Crear cuenta
                    </a>
                </div>
            </form>
        </div>
    </main>
    <footer class="footer">
        <p>© 2025 Portal Académico - Desarrollado por Carlos Ordoñez</p>
        <p class="footer-note">Proyecto de práctica y aprendizaje en desarrollo web</p>
    </footer>

</body>
</html>
