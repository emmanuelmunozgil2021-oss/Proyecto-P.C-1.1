<?php
session_start();
include('../CONEXION/conexion.php');

$con = conexion();

// Recibimos los datos del formulario de login
$cedula = $_POST['cedula'];
// Nota: Verifica si en tu tabla la columna es 'contrasena' o 'contraseña' (con tilde)
$contrasena = $_POST['contrasena'];

// Consulta a la base de datos
$sql = "SELECT * FROM Funcionarios WHERE cedula = '$cedula' AND contrasena = '$contrasena'";
$query = mysqli_query($con, $sql);

// Si el usuario existe y la contraseña es correcta
if(mysqli_num_rows($query) > 0) {
    $_SESSION['cedula'] = $cedula; // Guardamos la cédula en la sesión para el Panel
    
    // Redirigimos al archivo que creamos en la carpeta PANEL
    header("Location: ../PANEL/menu_personal.php");
    exit(); // Es importante poner exit después de un header
} else {
    // Si los datos no coinciden
    echo "Cédula o contraseña incorrecta.";
    echo "<br><a href='login.php'>Volver al login</a>";
}
?>