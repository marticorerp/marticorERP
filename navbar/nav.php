<nav class="navbar navbar-expand-lg bg-dark px-3">
    <div class="container-fluid">
        <div class="d-flex align-items-center">
            <p class="text-white mb-0 me-3">🟢 <?= $_SESSION['login']; ?></p>
            <img src="img/mainlogo-blanco.png" alt="Logo" style="width:40px;">
        </div>

        <button class="navbar-toggler text-white border border-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContenido" aria-controls="navbarContenido" aria-expanded="false" aria-label="Toggle navegación">
            <span class="text-white">MENU</span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContenido">
            <div class="d-flex justify-content-between align-items-center w-100">
                <div class="navbar-nav">
                    <a href="inicio.php" class="nav-link text-white inicio">INICIO</a>
                    <a href="almacenes.php" class="nav-link text-white almacenes">ALMACENES</a>
                    <a href="articulos.php" class="nav-link text-white articulos">ARTICULOS</a>
                    <a href="etiquetas.php" class="nav-link text-white etiquetas">ETIQUETAS</a>

                    <!-- Pestañas del Navbar que sólo se muestran si somos administrador o almacen -->
                    <?php 
                        /* Administrador y Almacén */
                        if ($_SESSION['grupo_usuario'] == "administrador" || $_SESSION['grupo_usuario'] == "almacen") {
                            echo '<a href="movimientos.php" class="nav-link text-white movimientos">MOVIMIENTOS</a>';
                            echo '<a href="recepcion.php" class="nav-link text-white recepcion">RECEPCION</a>';
                        }

                        /* Administrador */
                        if ($_SESSION['grupo_usuario'] == "administrador") {
                            echo '<a href="admin-panel.php" class="nav-link text-white admin">ADMIN</a>';
                        }
                    ?>

                    <!-- Ayuda: Documentacion -->
                    <li class="nav-item">
                        <a class="nav-link text-info" href="documentacion.html" target="_blank">
                            <i class="bi bi-question-circle"></i> AYUDA
                        </a>
                    </li>
                </div>
                <div>
                    <a href="actions/logout.php" class="btn btn-outline-light" onclick="return confirm('¿Estás seguro que deseas salir?')">EXIT</a>
                </div>
            </div>
        </div>
    </div>
</nav>