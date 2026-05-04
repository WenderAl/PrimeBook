<?php
include("db.php");

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$telefono = $_POST['telefono'];
$correo = $_POST['correo'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// fecha automática
$fecha = date("Y-m-d");

$sql = "INSERT INTO cliente (nombre, apellido, telefono, correo, fecha_registro, password)
VALUES ('$nombre', '$apellido', '$telefono', '$correo', '$fecha', '$password')";

if ($conn->query($sql) === TRUE) {
    header("Location: index.php?registro=ok");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>