
<?php  
include('../CONEXION/conexion.php');
$con = conexion();

// Recibimos los datos del formulario (sin incluir el ID)
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];
$email = $_POST['email'];
$departamento = $_POST['departamento'];

// Especificamos las columnas donde se insertarán los datos, omitiendo id_usuario
$sql = "INSERT INTO Usuarios (nombre, apellido, usuario, contrasena, email, departamento) 
        VALUES ('$nombre', '$apellido', '$usuario', '$contrasena', '$email', '$departamento')";

$query = mysqli_query($con, $sql);

if($query){
    Header("Location: index.php");
    exit;
} else {
    echo "Error al insertar: " . mysqli_error($con);
}
?>