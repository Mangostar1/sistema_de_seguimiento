<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>ABC Logística - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <!-- header -->
    <?php require("./global/nav.php") ?>

    <!-- main content -->
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Registro de Empleado</h3>

                        <!-- Formulario de registro -->
                        <!-- Este formulario captura los datos para crear la cuenta -->
                        <form action="./app/service/usuarioService.php?action=registrar" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nombre Completo</label>
                                <input type="text" name="nombre_usuario" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Contraseña</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Asignar Rol</label>
                                <select name="id_rol" class="form-select">
                                    <option value="1">Administrador</option>
                                    <option value="2">Operario de Almacén</option>
                                    <option value="3">Despachador</option>
                                </select>
                            </div>
                            <!-- Se envian los datos del formulario que estan almacenados en los input/select al servicio -->
                            <button type="submit" class="btn btn-success w-100">Crear Cuenta</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>