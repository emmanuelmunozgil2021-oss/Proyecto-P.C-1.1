<?php
session_start();
include('../CONEXION/conexion.php');

$conexion_db = conexion();
$cedula_funcionario = $_SESSION['cedula'];

// 1. Recibir datos del formulario
$fecha_inicio = $_POST['fecha_inicio'];
$fecha_fin = $_POST['fecha_fin'];
$observaciones = $_POST['observaciones'];
$fecha_solicitud = date('Y-m-d');

// 2. Calcular días solicitados
$inicio = new DateTime($fecha_inicio);
$fin = new DateTime($fecha_fin);
$intervalo = $inicio->diff($fin);
$dias_solicitados = $intervalo->days + 1;

// 3. CONSULTA DE SEGURIDAD: Verificar días disponibles actuales
$sql_check = "SELECT dias_totales_disponibles FROM Control_vacaciones WHERE cedula_funcionario = '$cedula_funcionario'";
$res_check = mysqli_query($conexion_db, $sql_check);
$data = mysqli_fetch_assoc($res_check);
$disponibles = $data ? $data['dias_totales_disponibles'] : 0;

// 4. Validar si tiene suficientes días
if ($dias_solicitados > $disponibles) {
    // Si no tiene suficientes, bloqueamos la solicitud
    echo "<script>alert('Error: No tiene suficientes días disponibles. Saldo actual: $disponibles días. Solicitados: $dias_solicitados días.'); window.location='solicitar_vacaciones.php';</script>";
} else {
    // 5. Si tiene saldo, procedemos con la inserción y el descuento
    $sql_insert = "INSERT INTO peticiones_vacaciones (cedula_funcionario, fecha_solicitud, fecha_inicio, fecha_fin, estado_peticion, observaciones) 
            VALUES ('$cedula_funcionario', '$fecha_solicitud', '$fecha_inicio', '$fecha_fin', 'Pendiente', '$observaciones')";

    if (mysqli_query($conexion_db, $sql_insert)) {
        // Descontar días
        $update_sql = "UPDATE Control_vacaciones 
                        SET dias_totales_disponibles = dias_totales_disponibles - $dias_solicitados,
                            dias_disfrutados = dias_disfrutados + $dias_solicitados
                        WHERE cedula_funcionario = '$cedula_funcionario'";
        mysqli_query($conexion_db, $update_sql);

        echo "<script>alert('Solicitud enviada correctamente. Se han descontado $dias_solicitados días.'); window.location='menu_personal.php';</script>";
    } else {
        echo "Error al procesar la solicitud: " . mysqli_error($conexion_db);
    }
}
?>