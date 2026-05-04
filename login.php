<?php
session_start();
include("db.php");

// validar que llegaron datos
if (!isset($_POST['correo']) || !isset($_POST['password'])) {
    header("Location: index.php");
    exit();
}

$correo = $_POST['correo'];
$password = $_POST['password'];

// buscar usuario
$sql = "SELECT * FROM cliente WHERE correo = '$correo'";
$resultado = $conn->query($sql);

if ($resultado->num_rows > 0) {

    $usuario = $resultado->fetch_assoc();

    // verificar contraseña
    if (password_verify($password, $usuario['password'])) {

        // crear sesión
        $_SESSION['id_cliente'] = $usuario['id_cliente'];
        $_SESSION['nombre'] = $usuario['nombre'];

        // redirigir
        header("Location: inicio.php");
        exit();

    } else {
        // contraseña incorrecta
        header("Location: index.php?error=1");
        exit();
    }

} else {
    // usuario no existe
    header("Location: index.php?error=2");
    exit();
}
?>