<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Registro de Usuario</title>
  <link rel="stylesheet" href="estilos.css" />
</head>
<body>
  <div class="container">
    <h1>Registro de Usuario</h1>

    <form class="form" action="registroUsuario.php" method="post">
      <!-- NOMBRE: solo letras y espacios -->
      <label for="nombre">Nombre completo</label>
      <input
        type="text"
        id="nombre"
        name="nombre"
        placeholder="Ej: Juan Pérez"
        required
        pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+"
        title="Solo se permiten letras y espacios."
      />

      <!-- CORREO -->
      <label for="correo">Correo electrónico</label>
      <input
        type="email"
        id="correo"
        name="correo"
        placeholder="ejemplo@correo.com"
        required
        title="Debe tener un formato válido de correo."
      />

      <!-- CONTRASEÑA -->
      <label for="contrasena">Contraseña</label>
      <input
        type="password"
        id="contrasena"
        name="contrasena"
        placeholder="Mínimo 8 caracteres"
        required
        minlength="8"
        title="La contraseña debe tener al menos 8 caracteres."
      />

      <button type="submit">Registrarse</button>
    </form>

    <p class="note">
      Nota: la contraseña se almacena como hash en la base de datos.
    </p>
  </div>
</body>
</html>
