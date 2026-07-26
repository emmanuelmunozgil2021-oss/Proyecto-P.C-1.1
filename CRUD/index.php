<?php
include('../CONEXION/conexion.php');
$con = conexion();

$sql = "SELECT * FROM Usuarios";
$query = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../CSS/style.css" rel="stylesheet">
    <title>Gestión de Usuarios - Protección Civil</title>
</head>

<body>
<header class="encabezado-principal">
    <div class="contenido-encabezado">
        <h1>Módulo de Gestión de Usuarios</h1>
        <p>Sistema de Control - Protección Civil</p>

        <div class="contenedor-boton">
            <a href="../LOGIN/logout.php" class="boton-cerrar-sesion">Cerrar Sesión</a>
        </div>
    </div>
</header>

    <main class="contenedor-panel">
        
        <section class="seccion-formulario">
            <div class="tarjeta">
                <h2>Crear Usuario</h2>
                <form action="insert_usuario.php" method="POST">
                    
                    <div class="grupo-input">
                        <label for="nombre">Nombre</label>
                        <input type="text" id="nombre" name="nombre"  >
                        <label for="apellido">Apellidos</label>
                        <input type="text" id="apellido" name="apellido"  >
                        <label for="usuario">Usuario</label>
                        <input type="text" id="usuario" name="usuario"  >
                        <label for="contrasena">Contraseña</label>
                        <input type="password" id="contrasena" name="contrasena" placeholder="••••••••" >
                        <label for="email">Correo Electrónico</label>
                        <input type="email" id="email" name="email" >
                        <label for="departamento">Departamento</label>
                        <input type="text" id="departamento" name="departamento"     >
                    </div>

                    <button type="submit" class="boton boton-agregar">Agregar Usuario</button>
                </form>
            </div>
        </section>

        <section class="seccion-tabla">
            <div class="tarjeta">
                <h2>Usuarios Registrados</h2>
                <div class="tabla-responsiva">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Apellidos</th>
                                <th>Usuario</th>
                                <th>Password</th>
                                <th>Email</th>
                                <th>Departamento</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_array($query)): ?>
                            <tr>
                                <td><?= $row['id_usuario'] ?></td>
                                <td><?= $row['nombre'] ?></td>
                                <td><?= $row['apellido'] ?></td>
                                <td><?= $row['usuario'] ?></td>
                                <td><?= $row['contrasena'] ?></td>
                                <td><?= $row['email'] ?></td>
                                <td><?= $row['departamento'] ?></td>
                                <td>
                                    <a href="update.php?id=<?= $row['id_usuario'] ?>" class="boton boton-editar">Editar</a>
                                    <a href="delete_user.php?id=<?= $row['id_usuario'] ?>" class="boton boton-eliminar" onclick="return confirm('¿Estás seguro de eliminar este usuario?');">Eliminar</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>    
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

    </main>
</body>
</html>