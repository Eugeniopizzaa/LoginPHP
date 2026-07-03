<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Básico</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

<div class="login">
    <h2>Iniciar Sesión</h2>

    <form action="bienvenida.php" method="POST">

        <label>Usuario</label>
        <input type="text" name="usuario" placeholder="Ingrese su usuario" required>

        <label>Contraseña</label>
        <input type="password" name="clave" placeholder="Ingrese su contraseña" required>

        <button type="submit">Ingresar</button>

    </form>
</div>

</body>
</html>