<?php
session_start();
include('../CONEXION/conexion.php');

$conexion_db = conexion();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = mysqli_real_escape_string($conexion_db, $_POST['usuario']);
    $contrasena = mysqli_real_escape_string($conexion_db, $_POST['contrasena']);
    
    // Encriptamos la contraseña ingresada a MD5 para que coincida con la base de datos
    $query = "SELECT * FROM administradores WHERE usuario = '$usuario' AND password = '$contrasena'";
    $resultado = mysqli_query($conexion_db, $query);

    if ($admin = mysqli_fetch_array($resultado)) {
        // Autenticación exitosa: registramos la sesión del admin
        $_SESSION['usuario'] = $admin['usuario'];
        $_SESSION['rol'] = 'administrador'; // Opcional, para control interno
        
        // Redirigimos al CRUD principal
        header("Location: ../CRUD/index.php");
        exit();
    } else {
        // Credenciales incorrectas
        echo "<script>alert('Usuario o contraseña de administrador incorrectos.'); window.location='login_admin.php';</script>";
    }
}
?>