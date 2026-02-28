<?php
    // Iniciamos sesión
    session_start();

    require_once 'actions/login.php'; // Login para conectar con db  
    $conn = new mysqli($servername, $username, $password, $dbname); 

    if ($conn->connect_error) {
        die("Fatal Error: " . $conn->connect_error);
    }

    /* Filtro Seguridad Login: 
    Entramos si hay login hecho y si somos grupo_usuario administrador o almacen */
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || ($_SESSION['grupo_usuario'] !== 'administrador' && $_SESSION['grupo_usuario'] !== 'almacen')) {
        // Si no está logueado, redirigir al login
        session_unset();
        session_destroy();
        header("Location: index.php");
        exit();
    }

    // Inicializamos variables para mensajes de "Realizar Entrada"
    $error = '';
    $success = '';

    // Inicializamos variables para mensajes de "Realizar Salida"
    $error2 = '';
    $success2 = '';

    // PROCESAR FORMULARIO ENTRADA
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'entrada') {
        // Limpiar y validar entrada
        $id_articulo = isset($_POST['id_articulo']) ? (int)$_POST['id_articulo'] : 0;
        $cantidad = isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : 0;
        $id_almacen = 1; // Almacén recepción fijo

        if ($id_articulo > 0 && $cantidad > 0) {
            // Comprobar si ya existe stock para ese artículo y almacén
            $stmt = $conn->prepare("SELECT cantidad FROM stock WHERE id_articulo = ? AND id_almacen = ?");
            $stmt->bind_param("ii", $id_articulo, $id_almacen);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                // Existe: actualizar sumando
                $stmt->bind_result($cantidad_actual);
                $stmt->fetch();
                $nueva_cantidad = $cantidad_actual + $cantidad;

                $stmt_update = $conn->prepare("UPDATE stock SET cantidad = ? WHERE id_articulo = ? AND id_almacen = ?");
                $stmt_update->bind_param("iii", $nueva_cantidad, $id_articulo, $id_almacen);
                $stmt_update->execute();
                $stmt_update->close();
            } else {
                // No existe: insertar nuevo registro
                $stmt_insert = $conn->prepare("INSERT INTO stock (id_articulo, id_almacen, cantidad) VALUES (?, ?, ?)");
                $stmt_insert->bind_param("iii", $id_articulo, $id_almacen, $cantidad);
                $stmt_insert->execute();
                $stmt_insert->close();
            }

            $stmt->close();

            // Mensaje de éxito
            $success = "<h5 style='color:green;'>Entrada registrada correctamente.</h5>";
        } else {
            // Mensaje de error
            $error = "<h5 style='color:red;'>Por favor, selecciona un artículo válido y/o una cantidad mayor que cero.</h5>";
        }
    }

    // PROCESAR FORMULARIO SALIDA
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'salida') {
        // Limpiar y validar entrada
        $id_articulo = isset($_POST['id_articulo_salida']) ? (int)$_POST['id_articulo_salida'] : 0;
        $cantidad = isset($_POST['cantidad_salida']) ? (int)$_POST['cantidad_salida'] : 0;
        $id_almacen = 1; // Almacén recepción fijo

        if ($id_articulo > 0 && $cantidad > 0) {
            // Comprobar si existe stock suficiente para ese artículo y almacén
            $stmt = $conn->prepare("SELECT cantidad FROM stock WHERE id_articulo = ? AND id_almacen = ?");
            $stmt->bind_param("ii", $id_articulo, $id_almacen);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $stmt->bind_result($cantidad_actual);
                $stmt->fetch();

                if ($cantidad_actual >= $cantidad) {
                    // Suficiente: actualizar restando
                    $nueva_cantidad = $cantidad_actual - $cantidad;

                    $stmt_update = $conn->prepare("UPDATE stock SET cantidad = ? WHERE id_articulo = ? AND id_almacen = ?");
                    $stmt_update->bind_param("iii", $nueva_cantidad, $id_articulo, $id_almacen);
                    $stmt_update->execute();
                    $stmt_update->close();

                    // Mensaje de éxito
                    $success2 = "<h5 style='color:green;'>Salida registrada correctamente.</h5>";
                } else {
                    // No hay stock suficiente
                    $error2 = "<h5 style='color:red;'>Cantidad superior al stock disponible. Movimiento no realizado.</h5>";
                }
            } else {
                // No hay stock del artículo
                $error2 = "<h5 style='color:red;'>No existe stock de este artículo en el almacén. Movimiento no realizado.</h5>";
            }

            $stmt->close();
        } else {
            // Datos inválidos
            $error2 = "<h5 style='color:red;'>Por favor, selecciona un artículo válido y/o una cantidad mayor que cero.</h5>";
        }
    }
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Marticor ERP - Entradas y Salidas Almacén</title>
        <meta name="author" content="Daniel Martinez">
        <!-- Fuente Google -->
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
        <!-- Bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Css -->
        <link rel="stylesheet" href="css/styles.css">

        <!-- Estilo para dejar "marcada" la pestaña donde estamos -->
        <style>
            .recepcion{
                border-bottom: 3px solid white;
                text-decoration: none;
            }

            /* Estilos profesionales para recepción */
            .page-header {
                background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
                color: white;
                padding: 25px;
                border-radius: 12px;
                margin-bottom: 25px;
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            }

            .page-header h2 {
                margin: 0;
                font-weight: 700;
                font-size: 1.6rem;
            }

            .page-header p {
                margin: 3px 0 0 0;
                font-size: 0.9rem;
                opacity: 0.95;
            }

            .section-container {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 20px;
                margin-top: 20px;
            }

            @media (max-width: 992px) {
                .section-container {
                    grid-template-columns: 1fr;
                }
            }

            .form-card {
                background: white;
                border-radius: 12px;
                padding: 20px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.05);
                border: 1px solid #e0e0e0;
                border-top: 4px solid;
            }

            .form-card.entrada {
                border-top-color: #28a745;
            }

            .form-card.salida {
                border-top-color: #dc3545;
            }

            .form-card h3 {
                font-size: 1.2rem;
                font-weight: 700;
                margin-bottom: 15px;
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .form-card.entrada h3 {
                color: #28a745;
            }

            .form-card.salida h3 {
                color: #dc3545;
            }

            .form-label {
                font-weight: 600;
                color: #333;
                margin-bottom: 6px;
                font-size: 0.9rem;
            }

            .form-select, .form-control {
                border-radius: 8px;
                border: 2px solid #e0e0e0;
                transition: all 0.3s ease;
                font-size: 0.9rem;
            }

            .form-select:focus, .form-control:focus {
                border-color: #fa709a;
                box-shadow: 0 0 0 0.2rem rgba(250, 112, 154, 0.15);
            }

            .btn {
                border-radius: 8px;
                padding: 10px 25px;
                font-weight: 600;
                transition: all 0.3s ease;
                font-size: 0.9rem;
            }

            .btn-primary {
                background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
                border: none;
            }

            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
            }

            .btn-danger {
                background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
                border: none;
            }

            .btn-danger:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
            }

            .alert {
                border-radius: 8px;
                border: none;
                box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                padding: 12px 15px;
                margin: 10px 0;
                font-size: 0.9rem;
            }

            .form-card form {
                margin-bottom: 0;
            }
        </style>
    </head>

    <body>   
        <!-- NAVBAR -->
        <?php include 'navbar/nav.php'; ?>

        <div class="principal p-4">
            <div class="page-header">
                <h2>📥 Recepción de Almacén</h2>
                <p>Gestión de entradas y salidas (Almacén 1)</p>
            </div>

            <div class="section-container">
                <!-- ENTRADAS ALMACEN -->
                <div class="form-card entrada">
                    <h3>
                        <span>✅</span> Entrada de Mercancía
                    </h3>
                    
                    <form method="POST" action="">
                        <input type="hidden" name="accion" value="entrada">

                        <?php           
                            $query = 'SELECT id, codigo_articulo, descripcion FROM articulos ORDER BY codigo_articulo';
                            $result = $conn->query($query);
                            if (!$result) die("Fatal Error");
                            $rows = $result->num_rows;

                            echo '<div class="mb-3">';
                            echo '<label class="form-label">Artículo:</label>';
                            echo '<select name="id_articulo" class="form-select" required>';
                            echo '<option value="">-- Selecciona un artículo --</option>';
                            for ($j = 0 ; $j < $rows ; ++$j){
                                $row = $result->fetch_assoc();
                                $texto = $row['codigo_articulo'] . ' - ' . $row['descripcion'];
                                echo '<option value="'.$row['id'].'">'.htmlspecialchars($texto).'</option>';
                            }
                            echo '</select>';
                            echo '</div>';
                            $result->close();
                        ?>

                        <div class="mb-3">
                            <label class="form-label">Cantidad:</label>
                            <input type="number" class="form-control" name="cantidad" required min="1">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            ➕ Realizar Entrada
                        </button>
                    </form>

                    <?php if ($success): ?>
                        <div class="alert alert-success mt-3"><?= $success ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger mt-3"><?= $error ?></div>
                    <?php endif; ?>
                </div>

                <!-- SALIDAS DE ALMACEN -->
                <div class="form-card salida">
                    <h3>
                        <span>❌</span> Salida de Mercancía
                    </h3>
                    
                    <form method="POST" action="">
                        <input type="hidden" name="accion" value="salida">

                        <?php           
                            $query = 'SELECT id, codigo_articulo, descripcion FROM articulos ORDER BY codigo_articulo';
                            $result = $conn->query($query);
                            if (!$result) die("Fatal Error");
                            $rows = $result->num_rows;

                            echo '<div class="mb-3">';
                            echo '<label class="form-label">Artículo:</label>';
                            echo '<select name="id_articulo_salida" class="form-select" required>';
                            echo '<option value="">-- Selecciona un artículo --</option>';
                            for ($j = 0 ; $j < $rows ; ++$j){
                                $row = $result->fetch_assoc();
                                $texto = $row['codigo_articulo'] . ' - ' . $row['descripcion'];
                                echo '<option value="'.$row['id'].'">'.htmlspecialchars($texto).'</option>';
                            }
                            echo '</select>';
                            echo '</div>';
                            $result->close();
                        ?>

                        <div class="mb-3">
                            <label class="form-label">Cantidad:</label>
                            <input type="number" class="form-control" name="cantidad_salida" required min="1">
                        </div>

                        <button type="submit" class="btn btn-danger w-100">
                            ➖ Realizar Salida
                        </button>
                    </form>

                    <?php if ($success2): ?>
                        <div class="alert alert-success mt-3"><?= $success2 ?></div>
                    <?php endif; ?>
                    <?php if ($error2): ?>
                        <div class="alert alert-danger mt-3"><?= $error2 ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Bootstrap Popper.js para el navbar colapsable -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
