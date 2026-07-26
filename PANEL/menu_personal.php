<?php
session_start();
include('../CONEXION/conexion.php');
$conexion_db = conexion();

// 1. Verificar sesión
if (!isset($_SESSION['cedula'])) {
    header("Location: ../LOGIN/login.php");
    exit();
}

$cedula_usuario = $_SESSION['cedula'];

// 2. Consulta para obtener los datos del funcionario (Nombre, apellido, departamento, fecha ingreso)
// Nota: Asegúrate de que los nombres de las tablas y columnas coincidan con los de tu DB
$sql_func = "SELECT 
                    Funcionarios.nombre, 
                    Funcionarios.apellido, 
                    Funcionarios.fecha_ingreso, 
                    Departamentos.nombre_departamento 
            FROM Funcionarios 
            LEFT JOIN Departamentos ON Funcionarios.id_departamento = Departamentos.id_departamento
            WHERE Funcionarios.cedula = '$cedula_usuario'";
$res_func = mysqli_query($conexion_db, $sql_func);
$funcionario = mysqli_fetch_assoc($res_func);

// 3. Consulta para obtener los datos de vacaciones
$sql_vac = "SELECT dias_totales_disponibles, dias_disfrutados 
            FROM Control_vacaciones 
            WHERE cedula_funcionario = '$cedula_usuario'";
$res_vac = mysqli_query($conexion_db, $sql_vac);
$datos_vac = mysqli_fetch_assoc($res_vac);

// Asignamos variables con un valor por defecto de 0 si no hay registro
$dias_disponibles = $datos_vac['dias_totales_disponibles'] ?? 0;
$dias_disfrutados = $datos_vac['dias_disfrutados'] ?? 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - Protección Civil</title>
    <link rel="stylesheet" href="../CSS/estilos2.css"> 
    
</head>
<body>
    <header class="navbar">
        <div class="nav-brand">Protección Civil Sistema</div>
        <div class="nav-user">
            <span>Bienvenido, <?php echo $funcionario['nombre'] . " " . $funcionario['apellido']; ?></span>
            <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
        </div>
    </header>

    <main class="panel-container">
        
        <section class="card profile-card">
            <h3>Datos del Funcionario</h3>
            <hr>
            <p><strong>Cédula:</strong> <?php echo $cedula_usuario; ?></p>
            <p><strong>Departamento:</strong> <?php echo $funcionario['nombre_departamento'] ?? 'No asignado'; ?></p>
            <p><strong>Fecha de Ingreso:</strong> <?php echo $funcionario['fecha_ingreso'] ?? 'No registrada'; ?></p>
        </section>

        <section class="card balance-card">
            <h3>Estado de Vacaciones</h3>
            <hr>
            <div class="balance-grid">
                <div class="balance-item disponible">
                    <span class="number"><?php echo $dias_disponibles; ?></span>
                    <span class="label">Días Restantes</span>
                </div>
                <div class="balance-item disfrutado">
                    <span class="number"><?php echo $dias_disfrutados; ?></span>
                    <span class="label">Días Disfrutados</span>
                </div>
            </div>
        </section>

        <section class="card actions-card">
            <h3>Trámites Disponibles</h3>
            <hr>
            <div class="actions-grid">
                
                <a href="solicitar_vacaciones.php" class="action-box">
                    <div class="icon">📅</div>
                    <h4>Solicitar Vacaciones</h4>
                    <p>Registrar una nueva petición de días libres.</p>
                </a>

                <a href="emitir_constancia.php" class="action-box">
                    <div class="icon">📄</div>
                    <h4>Constancia de Trabajo</h4>
                    <p>Generar y descargar constancia digital.</p>
                </a>

                <div class="action-box">
                    <h4>¿Cuántos días me corresponden?</h4>
                    <form method="POST" action="menu_personal.php" class="vacation-form">
                        <input type="number" name="anos_servicio" min="0" class="form-input" placeholder="Escribe tus años de servicio" required>
                        <button type="submit" class="btn" name="calcular_vacaciones">Calcular</button>
                    </form>
                    <?php
                    if (isset($_POST['calcular_vacaciones'])) {
                        $anos = $_POST['anos_servicio'];
                        $dias_totales_disponibles = $anos * 4;
                        echo "<p id='resultado' style='margin-top:10px;'><strong>Resultado:</strong> " . $dias_totales_disponibles . " días.</p>";
                    }
                    ?>
                </div>
            </div>
        </section>
    </main>

<script>
    // Si la página se recargó y existe el elemento 'resultado', baja la vista hasta él
    if (window.location.hash === '#resultado' || document.getElementById('resultado')) {
        const elemento = document.getElementById('resultado');
        if (elemento) {
            elemento.scrollIntoView({ behavior: 'smooth' });
        }
    }
</script>

</body>
</html>