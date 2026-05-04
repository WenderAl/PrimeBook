<?php
session_start();
include("db.php");

// validar sesión
if (!isset($_SESSION['id_cliente'])) {
    header("Location: index.php");
    exit();
}

$id_cliente = $_SESSION['id_cliente'];

// citas activas
$sql = "SELECT * FROM cita 
        WHERE id_cliente = $id_cliente 
        AND estado IN ('Agendada','Confirmada','En_proceso')
        ORDER BY fecha_hora ASC";

$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mis Reservas</title>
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
      margin-bottom: 20px;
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

<!-- CONTENIDO -->
<div class="container mt-4">

  <!-- ENCABEZADO -->
  <div class="card-custom">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h4>Mis Reservas</h4>
        <p class="text-muted mb-0">Consulta y gestiona tus citas activas</p>
      </div>

      <div>
        <a href="reservas.php" class="btn btn-custom btn-sm me-2">← Reservas</a>
        <a href="historial.php" class="btn btn-outline-secondary btn-sm">Historial</a>
      </div>
    </div>
  </div>

  <!-- TABLA -->
  <div class="card-custom">

    <table class="table table-hover align-middle">
      <thead style="background-color:#9dafbf; color:white;">
        <tr>
          <th>Fecha</th>
          <th>Hora</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>

      <tbody>

      <?php
      if ($resultado->num_rows > 0) {
          while ($fila = $resultado->fetch_assoc()) {

              $fecha = date("d/m/Y", strtotime($fila['fecha_hora']));
              $hora  = date("H:i", strtotime($fila['fecha_hora']));

              echo "<tr>
                      <td>$fecha</td>
                      <td>$hora</td>
                      <td><span class='badge bg-success'>{$fila['estado']}</span></td>
                      <td>
                        <button class='btn btn-sm btn-warning'>Modificar</button>
                        <button class='btn btn-sm btn-danger'>Cancelar</button>
                      </td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='4' class='text-center'>No tienes reservas activas</td></tr>";
      }
      ?>

      </tbody>

    </table>

  </div>

</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>