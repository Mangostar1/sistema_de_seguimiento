<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Inventario - ABC Logística</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }
    </style>
</head>

<body>

    <!-- header -->
    <?php require("./global/nav.php") ?>

    <!-- main content -->
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card p-4">
                    <div class="card-body">
                        <h3 class="card-title text-center mb-4">📦 Nuevo Ingreso de Producto</h3>

                        <form action="./app/service/productoService.php?action=agregar_producto" method="POST">

                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre del Producto</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ej: Pallet Madera Premium" required>
                            </div>

                            <div class="mb-3">
                                <label for="sku" class="form-label">Código SKU</label>
                                <input type="text" class="form-control" id="sku" name="sku" placeholder="ABC-12345-CL" required>
                            </div>

                            <div class="mb-3">
                                <label for="ubicacion" class="form-label">Ubicación</label>
                                <input type="text" class="form-control" id="ubicacion" name="ubicacion" placeholder="Ej: Avenida Argentina 540, Valparaíso" required>
                            </div>

                            <div class="mb-3">
                                <label for="cantidad" class="form-label">Cantidad</label>
                                <input type="number" class="form-control" id="cantidad" name="cantidad" placeholder="0" required>
                            </div>

                            <div class="mb-3">
                                <label for="descripcion" class="form-label">Descripción</label>
                                <textarea class="form-control" id="descripcion" name="descripcion" rows="3" placeholder="Indique detalles o ubicación en el estante..."></textarea>
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">Registrar en Inventario</button>
                                <a href="http://localhost/programacion_8/seguimiento.php" class="btn btn-outline-secondary">Volver al Seguimiento</a>
                            </div>
                        </form>

                    </div>
                </div>
                <p class="text-center text-muted mt-3 small">Sistema de Gestión ABC Logística © 2026</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>