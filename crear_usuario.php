<?php
include("db.php");

// datos de prueba
$nombre = "Alex";
$apellido = "Montes";
$correo = "alex@test.com";
$password_plano = "1234";

// encriptar contraseña
$password = password_hash($password_plano, PASSWORD_DEFAULT);

// INSERT CORRECTO (tabla cliente)
$sql = "INSERT INTO cliente (nombre, apellido, correo, password)
VALUES ('$nombre', '$apellido', '$correo', '$password')";

if ($conn->query($sql) === TRUE) {
    echo "Usuario creado correctamente";
} else {
    echo "Error: " . $conn->error;
}
?>