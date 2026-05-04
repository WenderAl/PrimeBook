<?php
include("db.php");

$correo = $_POST['correo'];

// buscar usuario
$sql = "SELECT * FROM cliente WHERE correo='$correo'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {

    $codigo = rand(100000, 999999);

    $expira = date("Y-m-d H:i:s", strtotime("+15 minutes"));

    $update = "UPDATE cliente 
               SET reset_code='$codigo', reset_expire='$expira'
               WHERE correo='$correo'";

    $conn->query($update);

    // SIMULACIÓN (sin correo real aún)
    echo "Tu código es: <b>$codigo</b><br><br>";
    echo "<a href='cambiar_password.php?correo=$correo'>Continuar</a>";

} else {
    echo "Correo no registrado";
}
?>