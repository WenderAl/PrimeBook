<?php include("db.php"); ?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Recuperar contraseña</title>
<link href="css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">

<div class="col-md-5">

<div class="card p-4">

<h4 class="text-center">Recuperar contraseña</h4>

<form action="enviar_codigo.php" method="POST">

<div class="mb-3">
<label>Correo</label>
<input type="email" name="correo" class="form-control" required>
</div>

<button class="btn btn-primary w-100">
Enviar código
</button>

</form>

</div>

</div>

</div>
</div>

</body>
</html>