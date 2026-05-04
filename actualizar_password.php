<?php
include("db.php");

$correo = $_POST['correo'];
$codigo = $_POST['codigo'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// validar código
$sql = "SELECT * FROM cliente 
        WHERE correo='$correo' 
        AND reset_code='$codigo'";

$result = $conn->query($sql);

if ($result->num_rows == 1) {

    $update = "UPDATE cliente 
               SET password='$password',
                   reset_code=NULL,
                   reset_expire=NULL
               WHERE correo='$correo'";

    $conn->query($update);

    echo "Contraseña actualizada correctamente<br>";
    echo "<a href='index.php'>Ir al login</a>";

} else {
    echo "Código incorrecto";
}
?>