<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../CSS/style_login.css" rel="stylesheet">
    <title>Acceso Funcionarios - Protección Civil</title>
</head>
<body class="login-body">

    <div class="login-card">
        <h2>Acceso Personal</h2>
        <p>Ingrese su cédula y contraseña</p>
        
        <form action="validar_login_personal.php" method="POST">
            <div class="campo">
                <label>Cédula</label>
                <input type="text" name="cedula" placeholder="Ej. 12345678" required>
            </div>
            <div class="campo">
                <label>Contraseña</label>
                <input type="password" name="contrasena" placeholder="••••••••" required>
            </div>
            <button type="submit" class="boton-azul-personal">Ingresar al Módulo</button>
        </form>

        <hr class="login-divider">

        <div class="admin-container">
            <p>¿Necesita configurar el sistema?</p>
            <a href="login_admin.php" class="boton-admin">Ingresar como Administrador</a>
        </div>
    </div>

</body>
</html>