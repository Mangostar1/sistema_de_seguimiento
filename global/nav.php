<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="http://localhost/programacion_8/">
            <i class="bi bi-box-seam"></i> ABC Logística
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <!-- <li class="nav-item">
                    <a class="nav-link" href="http://localhost/programacion_8/index.php">Inicio</a>
                </li> -->

                <li class="nav-item">
                    <a class="nav-link" href="http://localhost/programacion_8/inventario.php">Inventario</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="http://localhost/programacion_8/seguimiento.php">Seguimiento</a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">

                <?php if (isset($_SESSION['nombre'])): ?>

                    <li class="nav-item d-flex align-items-center text-white me-3">
                        <span class="nav-link disabled text-white">
                            Usuario ingresado: <?= htmlspecialchars($_SESSION['nombre']) ?>
                        </span>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light btn-sm px-3"
                            href="http://localhost/programacion_8/app/service/logout.php">
                            Cerrar sesión
                        </a>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light btn-sm px-3 me-2"
                            href="http://localhost/programacion_8/login.php">
                            Iniciar Sesión
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link btn btn-primary btn-sm px-3 text-white"
                            href="http://localhost/programacion_8/registro.php">
                            Registrarse
                        </a>
                    </li>

                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>