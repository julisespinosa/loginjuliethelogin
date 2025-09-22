<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h3>Iniciar Sesión</h3>
        <form action="login.php" method="POST">
            <label for="correo">Correo</label>
            <input type="email" id="correo" name="correo" required>

            <label for="clave">Contraseña</label>
            <input type="password" id="clave" name="clave" required>

            <button type="submit" class="btn-login">Entrar</button>
        </form>

        <div class="links">
            <a href="register.php">Registrarse</a> | 
            <a href="forgot_password.php">Olvidé mi contraseña</a>
        </div>
    </div>
</div>

</body>
</html>
