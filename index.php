<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <title>Iniciar Sesión</title>

    <style>
        body {
            background-color: #f4f6f9;
        }

        .login-card {
            border-radius: 15px;
            padding: 30px;
            background: white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .logo {
            height: 70px;
        }

        .btn-custom {
            background-color: #9dafbf;
            border: none;
            color: white;
        }

        .btn-custom:hover {
            background-color: #7f94a6;
        }

        a {
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="row justify-content-center align-items-center vh-100">

        <div class="col-md-4">

            <div class="login-card">

                <!-- LOGO -->
                <div class="text-center mb-3">
                    <img src="imagen/logo.png" class="logo">
                </div>

                <!-- TITULO -->
                <h4 class="text-center">¡Bienvenido!</h4>
                <p class="text-center text-muted mb-3">
                    Agenda fácil, experiencia premium.
                </p>

                <!-- MENSAJES -->
                <?php
                if (isset($_GET['registro']) && $_GET['registro'] == "ok") {
                    echo '<div class="alert alert-success text-center">
                            ✅ Usuario registrado correctamente
                          </div>';
                }

                if (isset($_GET['error'])) {

                    if ($_GET['error'] == 1) {
                        echo '<div class="alert alert-danger text-center">
                                ❌ Contraseña incorrecta
                              </div>';
                    }

                    if ($_GET['error'] == 2) {
                        echo '<div class="alert alert-warning text-center">
                                ❌ El usuario no existe
                              </div>';
                    }
                }
                ?>

                <!-- FORMULARIO LOGIN -->
                <form action="login.php" method="POST">

                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" name="correo" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-custom w-100">
                        Ingresar
                    </button>

                </form>

                <!-- OLVIDÉ CONTRASEÑA -->
                <div class="text-center mt-3">
                    <a href="recuperar.php" style="color:#9dafbf;">
                        ¿Olvidaste tu contraseña?
                    </a>
                </div>

                <!-- REGISTRO -->
                <div class="text-center mt-2">
                    <a href="registro.php" style="color:#9dafbf;">
                        ¿No tienes cuenta? Regístrate aquí
                    </a>
                </div>

            </div>

        </div>

    </div>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>