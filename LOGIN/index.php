<?php
session_start();
// Si no hay una sesión iniciada, redirigimos al login dentro de la carpeta LOGIN
if (!isset($_SESSION['usuario'])) {
    header("Location: ../LOGIN/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../CSS/style.css" rel="stylesheet">
    <title>Panel Principal - Protección Civil</title>
</head>
<body>


    <header class="encabezado">
        <h1>Bienvenido al Sistema, <b><?php echo $_SESSION['usuario']; ?></b></h1>
        <p>Control Administrativo - Protección Civil</p>
        <a href="logout.php" class="boton boton-rojo" style="margin-top: 15px;">Cerrar Sesión</a>
    </header>
    

    <main class="contenedor">
        <section style="width: 100%;">
            <h2>Seleccione el módulo al que desea ingresar:</h2>
            
            <div class="panel-botones">
                
                <div class="tarjeta">
                    <h3>Gestión de Usuarios</h3>
                    <p>Altas, bajas, modificaciones y control del personal registrado en la base de datos.</p>
                    <a href="CRUD/index.php" class="boton boton-azul" style="margin-top: 20px; width: 100%;">Ir al Administrador</a>
                </div>

                <div class="tarjeta">
                    <h3>Servicios al Personal</h3>
                    <p>Conversor de vacaciones, solicitudes de días libres y elaboración de constancias laborales.</p>
                    <a href="PANEL/menu_personal.php" class="boton boton-verde" style="margin-top: 20px; width: 100%;">Ir a Servicios</a>
                </div>

            </div>
        </section>
    </main>

</body>
</html>