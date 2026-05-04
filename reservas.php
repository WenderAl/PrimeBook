<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reservas</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">

  <style>
    .mi-navbar { background-color: #9dafbf; }
    .logo { height: 40px; }

    .btn-custom {
      background-color: #9dafbf;
      border: none;
      color: white;
    }
    .btn-custom:hover { background-color: #7f94a6; }

    .card-custom {
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      padding: 20px;
      background: white;
      transition: 0.3s;
    }

    .card-custom:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }

    .hero {
      background: linear-gradient(rgba(157,175,191,0.7), rgba(0,0,0,0.6)),
                  url('Imagen/fondo.jpg');
      background-size: cover;
      background-position: center;
      color: white;
      padding: 60px 20px;
      border-radius: 10px;
      text-align: center;
      margin-bottom: 30px;
    }

    body { background-color: #f4f6f9; }
  </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light mi-navbar">
  <div class="container-fluid">

    <button class="btn btn-outline-dark me-2"
      data-bs-toggle="offcanvas" data-bs-target="#menuLateral">☰</button>

    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="Imagen/logo.png" class="logo me-2">
      <strong>Prime Book</strong>
    </a>

  </div>
</nav>

<!-- MENÚ -->
<div class="offcanvas offcanvas-start" id="menuLateral">
  <div class="offcanvas-header">
    <h5>Opciones</h5>
    <button class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>

  <div class="offcanvas-body">
    <ul class="nav flex-column">
        <li><a class="nav-link" href="inicio.php">Inicio</a></li>
        <li><a class="nav-link" href="micuenta.php">Mi Cuenta</a></li>
        <li><a class="nav-link" href="reservas.php">Reservas</a></li>
        <li><a class="nav-link" href="servicios.php">Servicios</a></li>
        <li><a class="nav-link" href="experiencia.php">Experiencia</a></li>
        <li><a class="nav-link" href="admin.php">Gestión</a></li>
        <li><a class="nav-link active" href="soporte.php">Soporte</a></li>
        <li><a class="nav-link" href="index.php">Salir</a></li>
      </ul>
  </div>
</div>

<!-- HERO -->
<div class="container mt-4">
  <div class="hero">
    <h1>Gestión de Reservas</h1>
    <p>
      Programa, organiza y administra tus citas con precisión,
      disfrutando de una experiencia ágil, moderna y totalmente optimizada.
    </p>
  </div>
</div>

<!-- CONTENIDO -->
<div class="container mt-4">

  <!-- ✅ MENSAJES (AQUÍ VA, NO EN OTRO LADO) -->
  <?php
  if (isset($_GET['ok'])) {
      echo '<div class="alert alert-success text-center">
              ✅ Cita agendada correctamente
            </div>';
  }

  if (isset($_GET['error'])) {
      echo '<div class="alert alert-danger text-center">
              ❌ Ese horario ya está ocupado o hay un error
            </div>';
  }
  ?>

  <div class="card-custom">

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4>Panel de Reservas</h4>
      <a href="inicio.php" class="btn btn-custom">Volver al Inicio</a>
    </div>

    <!-- SUBMÓDULOS -->
    <div class="row text-center">

      <div class="col-md-3 mb-4">
        <div class="card-custom p-4 h-100">
          <h5>🗓️ Agendar Cita</h5>
          <p class="mt-3 text-muted">Programa una nueva reserva</p>
          <button class="btn btn-custom mt-3" data-bs-toggle="modal" data-bs-target="#modalCliente">
            Agendar
          </button>
        </div>
      </div>

      <div class="col-md-3 mb-4">
        <div class="card-custom p-4 h-100">
          <h5>📌 Mis Reservas</h5>
          <p class="mt-3 text-muted">Consulta tus citas activas</p>
          <a href="submisreservas.php" class="btn btn-custom mt-3">Ver más</a>
        </div>
      </div>

      <div class="col-md-3 mb-4">
        <div class="card-custom p-4 h-100">
          <h5>🗂️ Historial</h5>
          <p class="mt-3 text-muted">Revisa citas anteriores</p>
          <a href="historial.php" class="btn btn-custom mt-3">Ver más</a>
        </div>
      </div>

      <div class="col-md-3 mb-4">
        <div class="card-custom p-4 h-100">
          <h5>🔔 Recordatorios</h5>
          <p class="mt-3 text-muted">Alertas de tus citas</p>
          <a href="#" class="btn btn-custom mt-3">Ver más</a>
        </div>
      </div>

    </div>

  </div>

</div>

<!-- MODAL -->
<div class="modal fade" id="modalCliente" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" action="guardar_cita.php" method="POST">

      <div class="modal-header" style="background-color:#9dafbf; color:white;">
        <h5 class="modal-title">Agendar Nueva Cita</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <div class="mb-3">
          <label class="form-label">Servicio</label>
          <select name="id_servicio" class="form-select" required>
            <option value="">Seleccione un servicio</option>
            <option value="1">Corte de pelo + arreglo de barba</option>
            <option value="2">Cortes de pelo para niños</option>
            <option value="3">Corte + lavado y peinado</option>
            <option value="4">Afeitado de cabeza</option>
            <option value="5">Corte clásico</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Profesional</label>
          <select name="id_profesional" class="form-select" required>
            <option value="">Seleccione un profesional</option>
            <option value="1">Ramiro Gomez</option>
            <option value="2">Arcangel Gil</option>
            <option value="3">Camilo Acosta</option>
            <option value="4">Daniel Roa</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Fecha</label>
          <input type="date" name="fecha" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Hora</label>
          <input type="time" name="hora" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Notas</label>
          <textarea name="notas" class="form-control"></textarea>
        </div>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-custom">Guardar</button>
      </div>

    </form>
  </div>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>