<?php
session_start();
include('../CONEXION/conexion.php');
$conexion_db = conexion();

$cedula = $_SESSION['cedula'];
$sql = "SELECT f.nombre, f.apellido, d.nombre_departamento, f.fecha_ingreso 
        FROM Funcionarios f 
        LEFT JOIN Departamentos d ON f.id_departamento = d.id_departamento
        WHERE f.cedula = '$cedula'";
$query = mysqli_query($conexion_db, $sql);
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Constancia de Trabajo</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; line-height: 1.6; }
        .hoja { width: 80%; margin: auto; border: 1px solid #ccc; padding: 50px; }
        .botones { text-align: center; margin-top: 20px; }
        @media print { .botones { display: none; } } /* Oculta los botones al imprimir */
    </style>
</head>
<body>

<div class="hoja">
    <h2 style="text-align: center;">CONSTANCIA DE TRABAJO</h2>
    <br>
    <p>Por medio de la presente, Protección Civil hace constar que el ciudadano(a): 
    <strong><?php echo $data['nombre'] . " " . $data['apellido']; ?></strong>, 
    titular de la cédula <strong><?php echo $cedula; ?></strong>, 
    presta servicios en nuestra institución en el departamento de 
    <strong><?php echo $data['nombre_departamento']; ?></strong> 
    desde el día <?php echo $data['fecha_ingreso']; ?>.</p>
    <br><br>
    <p style="text-align: center;">Atentamente,<br>Dirección de Recursos Humanos</p>
</div>

<div class="botones">
    <button onclick="window.print()">Imprimir / Guardar como PDF</button>
    <a href="menu_personal.php">Volver</a>
</div>

</body>
</html>