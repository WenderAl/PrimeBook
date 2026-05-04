<?php include("db.php"); 
$correo = $_GET['correo'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Cambiar contraseña</title>
<link href="css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">

<div class="col-md-5">

<div class="card p-4">

<h4>Cambiar contraseña</h4>

<form action="actualizar_password.php" method="POST">

<input type="hidden" name="correo" value="<?php echo $correo; ?>">

<div class="mb-3">
<label>Código</label>
<input type="text" name="codigo" class="form-control" required>
</div>

<div class="mb-3">
<label>Nueva contraseña</label>
<input type="password" name="password" class="form-control" required>
</div>

<button class="btn btn-success w-100">
Actualizar
</button>

</form>

</div>

</div>

</div>
</div>

</body>
</html>