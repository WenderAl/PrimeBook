<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Soporte</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* Navbar personalizada */
    .mi-navbar {
      background-color: #9dafbf;
    }

    .logo {
      height: 40px;
    }

    /* Botones */
    .btn-custom {
      background-color: #9dafbf;
      border: none;
      color: white;
    }

    .btn-custom:hover {
      background-color: #7f94a6;
    }

    /* Tarjeta contenedor */
    .card-custom {
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      padding: 20px;
      background: white;
    }

    /* Banner hero */
    .hero {
      background: linear-gradient(rgba(157,175,191,0.7), rgba(0,0,0,0.6)),
                  url('Imagen/fondo_soporte.jpg');
      background-size: cover;
      background-position: center;
      color: white;
      padding: 60px 20px;
      border-radius: 10px;
      text-align: center;
      margin-bottom: 30px;
    }

    body {
      background-color: #f4f6f9;
    }
  </style>
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light mi-navbar">
    <div class="container-fluid">

      <button class="btn btn-outline-dark me-2" type="button"
        data-bs-toggle="offcanvas" data-bs-target="#menuLateral">
        ☰
      </button>

      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="Imagen/logo.png" class="logo me-2">
        <strong>Prime Book</strong>
      </a>

    </div>
  </nav>

  <!-- Menú lateral -->
  <div class="offcanvas offcanvas-start" tabindex="-1" id="menuLateral">
    <div class="offcanvas-header">
      <h5>Opciones</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
      <ul class="nav flex-column">
        <li><a class="nav-link" href="inicio.html">Inicio</a></li>
        <li><a class="nav-link" href="micuenta.html">Mi Cuenta</a></li>
        <li><a class="nav-link" href="reservas.html">Reservas</a></li>
        <li><a class="nav-link" href="servicios.html">Servicios</a></li>
        <li><a class="nav-link" href="experiencia.html">Experiencia</a></li>
        <li><a class="nav-link" href="admin.html">Gestión</a></li>
        <li><a class="nav-link active" href="soporte.html">Soporte</a></li>
        <li><a class="nav-link" href="index.html">Salir</a></li>
      </ul>
    </div>
  </div>

  <!-- Banner / Hero -->
  <div class="container mt-4">
    <div class="hero">
      <h1>Soporte y Ayuda</h1>
      <p>Accede a asistencia, guía y toda la información legal de manera rápida y sencilla.</p>
    </div>
  </div>

  <!-- Contenedor principal -->
  <div class="container mt-4">

    <div class="card-custom p-4">

      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Submódulos de Soporte</h4>
        <a href="inicio.html" class="btn btn-custom">Volver al Inicio</a>
      </div>

      <div class="row text-center">

        <!-- Card 1: Contacto -->
        <div class="col-md-4 mb-4">
          <div class="card-custom p-4 h-100">
            <h5>📞 Contacto</h5>
            <p class="mt-3 text-muted">
              Comunícate con nosotros para cualquier consulta o requerimiento.
            </p>
            <a href="#" class="btn btn-custom mt-3">Ver más</a>
          </div>
        </div>

        <!-- Card 2: Ayuda -->
        <div class="col-md-4 mb-4">
          <div class="card-custom p-4 h-100">
            <h5>ℹ️ Ayuda</h5>
            <p class="mt-3 text-muted">
              Encuentra respuestas rápidas y guías paso a paso para todas tus dudas.
            </p>
            <a href="#" class="btn btn-custom mt-3">Ver más</a>
          </div>
        </div>

        <!-- Card 3: Términos y Condiciones -->
        <div class="col-md-4 mb-4">
          <div class="card-custom p-4 h-100">
            <h5>📖🔍Términos y Condiciones</h5>
            <p class="mt-3 text-muted">
              Consulta nuestras políticas y condiciones para un uso transparente y seguro.
            </p>
            <a href="#" class="btn btn-custom mt-3">Ver más</a>
          </div>
        </div>

      </div>
    </div>

  </div>

  <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>