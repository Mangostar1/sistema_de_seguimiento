<?php
// Importamos el modelo que ya creaste
require_once "./app/model/Productos.php";

// Obtenemos todos los productos usando tu método estático
$productos = Productos::getAllProducts();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguimiento de Inventario - ABC Logística</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        .table-container {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .status-badge {
            font-size: 0.85rem;
            padding: 5px 10px;
            border-radius: 20px;
        }
    </style>
</head>

<body class="bg-light">

    <!-- header -->
    <?php require("./global/nav.php") ?>

    <!-- main content -->
    <div class="container py-5">
        <div class="row mb-4">
            <div class="col-md-8">
                <h2 class="display-6 fw-bold text-dark">📦 Seguimiento de Productos</h2>
                <p class="text-muted">Monitoreo en tiempo real del inventario en el almacén principal.</p>
            </div>
            <div class="col-md-4 text-md-end align-self-center">
                <a href="http://localhost/programacion_8/inventario.php" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Nuevo Ingreso
                </a>
            </div>
        </div>

        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Numero de seguimiento</th>
                            <th>Producto</th>
                            <th>SKU / Referencia</th>
                            <th>Ubicación</th>
                            <th>Cantidad</th>
                            <th>Descripción</th>
                            <th>Fecha de llegada</th>
                            <th>Estado</th>
                            <th>Fecha de despacho</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($productos)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    No hay productos registrados actualmente.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($productos as $p): ?>
                                <tr>
                                    <!-- ID -->
                                    <td>
                                        <span class="fw-bold text-primary">
                                            #<?= $p['numero_seguimiento'] ?>
                                        </span>
                                    </td>

                                    <!-- Nombre -->
                                    <td><?= htmlspecialchars($p['nombre']) ?></td>

                                    <!-- SKU -->
                                    <td>
                                        <code class="text-dark">
                                            <?= htmlspecialchars($p['sku']) ?>
                                        </code>
                                    </td>

                                    <!-- Ubicación -->
                                    <td>
                                        <code class="text-dark">
                                            <?= htmlspecialchars($p['ubicacion']) ?>
                                        </code>
                                    </td>

                                    <!-- Cantidad -->
                                    <td>
                                        <code class="text-dark">
                                            <?= htmlspecialchars($p['cantidad']) ?>
                                        </code>
                                    </td>

                                    <!-- Descripción -->
                                    <td>
                                        <span class="text-muted">
                                            <?= htmlspecialchars($p['descripcion']) ?>
                                        </span>
                                    </td>

                                    <!-- Fecha de llegada -->
                                    <td>
                                        <code class="text-dark">
                                            <?= htmlspecialchars($p['fecha_llegada']) ?>
                                        </code>
                                    </td>

                                    <!-- Estado -->
                                    <td>
                                        <?php if ($p['estado_id'] == 1): ?>
                                            <span class="badge bg-success-subtle text-success status-badge">
                                                En almacén
                                            </span>
                                        <?php elseif ($p['estado_id'] == 2): ?>
                                            <span class="badge bg-warning-subtle text-warning status-badge">
                                                En tránsito
                                            </span>
                                        <?php elseif ($p['estado_id'] == 3): ?>
                                            <span class="badge bg-primary-subtle text-primary status-badge">
                                                Despachado
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary-subtle text-secondary status-badge">
                                                Sin seguimiento
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Fecha de despacho -->
                                    <td>
                                        <code class="text-dark">
                                            <?= htmlspecialchars($p['fecha_despacho']) ?>
                                        </code>
                                    </td>

                                    <!-- Acciones -->
                                    <td class="text-center">
                                        <div class="btn-group" role="group">

                                            <!-- EDITAR -->
                                            <button
                                                class="btn btn-sm btn-outline-warning"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditar"
                                                data-id="<?= $p['producto_id'] ?>"
                                                data-nombre="<?= htmlspecialchars($p['nombre']) ?>"
                                                data-sku="<?= htmlspecialchars($p['sku']) ?>"
                                                data-seguimiento="<?= $p['numero_seguimiento'] ?>"
                                                data-ubicacion="<?= $p['ubicacion'] ?>"
                                                data-cantidad="<?= $p['cantidad'] ?>"
                                                data-estado="<?= $p['estado_id'] ?>"
                                                data-despacho="<?= $p['fecha_despacho'] ?>"
                                                data-descripcion="<?= htmlspecialchars($p['descripcion']) ?>">
                                                <i class="bi bi-pencil"></i>
                                            </button>

                                            <!-- ELIMINAR -->
                                            <button
                                                class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEliminar"
                                                data-id="<?= $p['producto_id'] ?>"
                                                data-nombre="<?= htmlspecialchars($p['nombre']) ?>"
                                                data-sku="<?= htmlspecialchars($p['sku']) ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>

    <!-- modal que muestra informacion del producto a editar -->
    <?php require("./seguimiento/modalEditar.php") ?>

    <!-- modal que muestra informacion del producto a eliminar -->
    <?php require("./seguimiento/modalEliminar.php") ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const modalEditar = document.getElementById('modalEditar');
        modalEditar.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;

            document.getElementById('edit-id').value = button.getAttribute('data-id');
            document.getElementById('edit-nombre').value = button.getAttribute('data-nombre');
            document.getElementById('edit-sku').value = button.getAttribute('data-sku');
            document.getElementById('edit-descripcion').value = button.getAttribute('data-descripcion');
            document.getElementById('edit-ubicacion').value = button.getAttribute('data-ubicacion');
            document.getElementById('edit-cantidad').value = button.getAttribute('data-cantidad');
            document.getElementById('edit-estado').value = button.getAttribute('data-estado');
            document.getElementById('edit-fecha-despacho').value = button.getAttribute('data-despacho');
            document.getElementById('edit-seguimiento').value = button.getAttribute('data-seguimiento');
        });

        const modalEliminar = document.getElementById('modalEliminar');
        modalEliminar.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;

            document.getElementById('delete-id').value = button.getAttribute('data-id');
            document.getElementById('delete-nombre').textContent = button.getAttribute('data-nombre');
            document.getElementById('delete-sku').textContent = button.getAttribute('data-sku');
        });
    </script>

</body>

</html>