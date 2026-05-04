<?php
session_start();

if (!isset($_SESSION['id_cliente'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="css/bootstrap.min.css" rel="stylesheet">
<title>Inicio</title>

<style>
    .mi-navbar {
        background-color: #9dafbf;
    }

    .logo {
        height: 40px;
    }

    .hero {
        background: linear-gradient(rgba(157,175,191,0.7), rgba(0,0,0,0.6)),
                    url('Imagen/fondo.jpg');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 80px 20px;
        border-radius: 10px;
        text-align: center;
    }
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light mi-navbar">
  <div class="container-fluid">

    <button class="btn btn-outline-dark me-2" type="button"
      data-bs-toggle="offcanvas" data-bs-target="#menuLateral">
      ☰
    </button>

    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="imagen/logo.png" class="logo me-2">
      <strong>Prime Book</strong>
    </a>

    <!-- 👤 USUARIO -->
    <div class="ms-auto text-white">
        👤 <?php echo $_SESSION['nombre']; ?>
    </div>

  </div>
</nav>

<!-- MENÚ LATERAL (TU ORIGINAL RESTAURADO) -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="menuLateral">
  <div class="offcanvas-header">
    <h5>Opciones</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>

  <div class="offcanvas-body">
    <ul class="nav flex-column">
      <li><a class="nav-link" href="inicio.php">Inicio</a></li>
      <li><a class="nav-link" href="micuenta.php">Mi Cuenta</a></li>
      <li><a class="nav-link" href="reservas.php">Reservas</a></li>
      <li><a class="nav-link" href="servicios.php">Servicios</a></li>
      <li><a class="nav-link" href="experiencia.php">Experiencia</a></li>
      <li><a class="nav-link" href="admin.php">Gestión</a></li>
      <li><a class="nav-link" href="soporte.php">Soporte</a></li>
      <li><a class="nav-link text-danger" href="logout.php">Salir</a></li>
    </ul>
  </div>
</div>

<!-- CONTENIDO ORIGINAL RESTAURADO -->
<div class="container mt-4">

    <!-- HERO ORIGINAL -->
    <div class="hero">
        <h1>Bienvenido a Prime Book</h1>
        <p>Donde tu estilo y tu tiempo son nuestra prioridad</p>

        <a href="reservas.php" class="btn btn-light mt-3">
            Agendar cita
        </a>
    </div>

    <!-- SECCIÓN INFORMACIÓN ORIGINAL -->
    <div class="text-center mt-5">

        <h3 class="mb-4">Una experiencia diseñada para ti</h3>

        <div class="row">

            <div class="col-md-4">
                <h5>⚡ Gestión inteligente</h5>
                <p class="text-muted">
                    Agenda tus citas en segundos con un sistema rápido, intuitivo y sin complicaciones.
                </p>
            </div>

            <div class="col-md-4">
                <h5>💎 Experiencia premium</h5>
                <p class="text-muted">
                    Disfruta de un servicio cuidado en cada detalle, con atención personalizada.
                </p>
            </div>

            <div class="col-md-4">
                <h5>🕒 Comodidad total</h5>
                <p class="text-muted">
                    Organiza tu tiempo y vive una experiencia fluida de principio a fin.
                </p>
            </div>

        </div>
    </div>

    <!-- SECCIÓN FINAL ORIGINAL -->
    <div class="text-center mt-5">
        <h3>¿Por qué elegirnos?</h3>
        <p class="text-muted">
            Atención rápida, profesionales expertos y la mejor experiencia en cada visita.
        </p>
        <img src="imagen/barber.png" style="max-width: 65%; height: auto;">
    </div>

</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>