<?php
session_start();
include("db.php");

// validar sesión
if (!isset($_SESSION['id_cliente'])) {
    header("Location: index.php");
    exit();
}

// recibir datos del formulario
$id_cliente = $_SESSION['id_cliente'];
$id_servicio = $_POST['id_servicio'];
$id_profesional = $_POST['id_profesional'];
$fecha = $_POST['fecha'];
$hora = $_POST['hora'];
$notas = $_POST['notas'];

// unir fecha + hora
$fecha_hora = date("Y-m-d H:i:s", strtotime($fecha . " " . $hora));

// estado por defecto
$estado = "Agendada";


// VALIDAR SI YA EXISTE UNA CITA EN ESA HORA CON EL MISMO PROFESIONAL
$sql_validar = "SELECT * FROM cita 
WHERE fecha_hora = '$fecha_hora' 
AND id_profesional = '$id_profesional'
AND estado IN ('Agendada', 'Confirmada', 'En_proceso')";

$resultado = $conn->query($sql_validar);

if ($resultado->num_rows > 0) {

    // YA EXISTE CITA EN ESA HORA
    header("Location: reservas.php?error=1");
    exit();

}


//  SI NO HAY CONFLICTO ENTONCES GUARDAR
$sql = "INSERT INTO cita 
(id_cliente, id_servicio, id_profesional, fecha_hora, estado, notas)
VALUES 
('$id_cliente', '$id_servicio', '$id_profesional', '$fecha_hora', '$estado', '$notas')";

if ($conn->query($sql) === TRUE) {
    header("Location: reservas.php?ok=1");
} else {
    echo "Error: " . $conn->error;
}
?>