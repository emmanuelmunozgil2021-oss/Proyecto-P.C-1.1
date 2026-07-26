<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../CSS/style.css" rel="stylesheet">
    <link href="../CSS/style_login.css" rel="stylesheet">
    <title>Acceso Administrador - Protección Civil</title>
</head>
<body class="login-body">

    <div class="login-card">
        <h2>Panel de Configuración</h2>
        <p>Ingrese sus credenciales de administrador</p>
        
        <form action="validar_login_admin.php" method="POST">
            <div class="campo">
                <label>Usuario</label>
                <input type="text" name="usuario" placeholder="Ej. admin" required autocomplete="off">
            </div>
            <div class="campo">
                <label>Contraseña</label>
                <input type="password" name="contrasena" placeholder="••••••••" required>
            </div>
            <button type="submit" class="boton-azul-personal">Iniciar Sesión Admin</button>
        </form>

        <hr class="login-divider">

        <div class="admin-container">
            <a href="login.php" class="boton-admin" style="text-decoration: none;">Volver al Acceso de Personal</a>
        </div>
    </div>

</body>
</html>