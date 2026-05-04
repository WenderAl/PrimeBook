<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <title>Registro</title>

    <style>
        body {
            background-color: #f4f6f9;
        }

        .card {
            margin-top: 50px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            background: white;
        }

        .btn-custom {
            background-color: #9dafbf;
            color: white;
            border: none;
        }

        .btn-custom:hover {
            background-color: #7f94a6;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card">

                <h3 class="text-center mb-4">Crear cuenta</h3>

                <form action="guardar_usuario.php" method="POST">

                    <input type="text" name="nombre" class="form-control mb-3" placeholder="Nombre" required>

                    <input type="text" name="apellido" class="form-control mb-3" placeholder="Apellido" required>

                    <input type="text" name="telefono" class="form-control mb-3" placeholder="Teléfono" required>

                    <input type="email" name="correo" class="form-control mb-3" placeholder="Correo" required>

                    <input type="password" name="password" class="form-control mb-3" placeholder="Contraseña" required>

                    <button type="submit" class="btn btn-custom w-100">
                        Registrarme
                    </button>

                </form>

                <div class="text-center mt-3">
                    <a href="index.php">Ya tengo cuenta</a>
                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>