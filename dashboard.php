<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Inventario - ABC Logística</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">ABC Logística</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="#">Inventario</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Seguimiento</a></li>
                </ul>
                <span class="navbar-text me-3">Bienvenido, Usuario</span>
                <a href="../controllers/LogoutController.php" class="btn btn-outline-danger btn-sm">Salir</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between mb-3">
            <h2>Gestión de Inventario en Tiempo Real</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalProducto">
                + Agregar Producto
            </button>
        </div>

        <table class="table table-hover shadow-sm">
            <thead class="table-secondary">
                <tr>
                    <th>SKU</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Ubicación</th>
                    <th>Estado</th>
                    <th>Acciones (CRUD)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>PROD-001</td>
                    <td>Caja de Herramientas</td>
                    <td>50</td>
                    <td>Pasillo A-12</td>
                    <td><span class="badge bg-success">En Stock</span></td>
                    <td>
                        <button class="btn btn-sm btn-warning">Editar</button>
                        <button class="btn btn-sm btn-danger">Eliminar</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>