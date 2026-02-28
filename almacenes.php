<?php
// Iniciamos sesión
session_start();

require_once 'actions/login.php'; // Login para conectar con db  
$conn = new mysqli($servername, $username, $password, $dbname); 

if ($conn->connect_error) {
    die("Fatal Error: " . $conn->connect_error);
}

// Filtro Seguridad Login: Entramos si hay login hecho.
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Marticor ERP - Almacenes</title>
    <meta name="author" content="Daniel Martinez">
    <!-- Fuente Google -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Css -->
    <link rel="stylesheet" href="css/styles.css">

    <!-- Estilo para dejar "marcada" la pestaña donde estamos -->
    <style>
        .almacenes{
            border-bottom: 3px solid white;
            text-decoration: none;
        }

        .page-header {
            background: linear-gradient(135deg, #5585ff 0%, #55a3fc 100%);
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>

<body>   
    <!-- NAVBAR -->
    <?php include 'navbar/nav.php'; ?>

    <div class="principal p-4">

       <div class="page-header">
            <h2>🏪 Almacenes</h2>
            <h3>Gestiona y consulta todos los almacenes disponibles</h3>
        </div>

        <?php
            /* Consulta obtener almacenes */           
            $query = 'SELECT * FROM almacenes';
            $result = $conn->query($query);
            if (!$result) die("Fatal Error");
            $rows = $result->num_rows;

            /* Mostrar almacenes */
            echo '<div class="contenido">';
                echo '<table class="tabla" style="width:100%;">';
                    echo "<thead><tr>";
                        echo '<th style="width:20%;">Almacén</th>';
                        echo '<th style="width:40%;">Nombre</th>';
                        echo '<th style="width:40%;">Descripción</th>';
                    echo "</tr></thead><tbody>";

                    for ($j = 0; $j < $rows; ++$j){
                        $row = $result->fetch_assoc();
                        echo "<tr>";
                            echo "<td>".$row['id']."</td>";
                            echo "<td>".$row['nombre']."</td>";
                            echo "<td>".$row['descripcion']."</td>";
                        echo "</tr>"; 
                    }
                echo "</tbody></table>";
            echo "</div>";

            $result->close();
        ?> 

        <hr class="my-4">

        <!-- Buscador de stock por artículo -->
        <h2>Buscar artículo en almacenes:</h2>

        <!-- Formulario de búsqueda de artículo manual 
        <form method="get" class="mb-4">
            <div class="input-group" style="max-width: 400px;">
                <input type="text" name="codigo" class="form-control" placeholder="Código del artículo..." value="<?= htmlspecialchars($_GET['codigo'] ?? '') ?>">
                <button type="submit" class="btn btn-primary">Busqueda Manual</button>
            </div>
        </form>
        -->

        <!-- Formulario de búsqueda con select -->
        <form method="get" class="mb-4">
            <div class="input-group" style="max-width:700px;">
                <select name="codigo" class="form-select">
                    <option value="">-- Selecciona un artículo --</option>
                    <?php
                        $articulosQuery = "SELECT codigo_articulo, descripcion FROM articulos ORDER BY codigo_articulo ASC";
                        $articulosResult = $conn->query($articulosQuery);
                        if ($articulosResult && $articulosResult->num_rows > 0) {
                            while ($art = $articulosResult->fetch_assoc()) {
                                $selected = (isset($_GET['codigo']) && $_GET['codigo'] === $art['codigo_articulo']) ? 'selected' : '';
                                echo "<option value='" . htmlspecialchars($art['codigo_articulo']) . "' $selected>" 
                                    . htmlspecialchars($art['codigo_articulo']) . " - " . htmlspecialchars($art['descripcion']) . 
                                    "</option>";
                            }
                        }
                    ?>
                </select>
                <button type="submit" class="btn btn-primary">Busqueda</button>
            </div>
        </form>

        <?php
            if (!empty($_GET['codigo'])) {
                $codigo = $conn->real_escape_string($_GET['codigo']);

                // Buscamos el artículo
                $articuloQuery = "SELECT id, descripcion, valor FROM articulos WHERE codigo_articulo = '$codigo' LIMIT 1";
                $articuloResult = $conn->query($articuloQuery);

                if ($articuloResult && $articuloResult->num_rows > 0) {
                    $articulo = $articuloResult->fetch_assoc();
                    $id_articulo = (int)$articulo['id'];
                    $descripcion = $articulo['descripcion'];
                    $valor = (float)$articulo['valor'];

                    echo "<h4 class='mt-3'> <strong>$codigo</strong><br>$descripcion</h4>";

                    // Consultamos el stock del artículo en los almacenes
                    $stockQuery = "
                        SELECT al.id AS id_almacen, al.nombre AS almacen, st.cantidad, st.pasillo, st.ubicacion
                        FROM stock st
                        JOIN almacenes al ON st.id_almacen = al.id
                        WHERE st.id_articulo = $id_articulo AND st.cantidad > 0
                    ";
                    $stockResult = $conn->query($stockQuery);

                    if ($stockResult && $stockResult->num_rows > 0) {
                        echo "<h5 class='text-success'>Stock disponible del artículo:</h5>";
                        echo "<table class='tabla' style='width:80%;'>";
                        echo "<thead><tr>
                                <th>Almacén</th>
                                <th>Cantidad</th>
                                <th>Valor total (€)</th>
                              </tr></thead><tbody>";

                        while ($row = $stockResult->fetch_assoc()) {
                            $cantidad = (int)$row['cantidad'];
                            $valorTotal = $cantidad * $valor;
                            $almacen = $row['almacen'] . " ({$row['id_almacen']})";

                            if ((int)$row['id_almacen'] === 99) {
                                $almacen .= " - Pasillo: {$row['pasillo']}, Ubicación: {$row['ubicacion']}";
                            }

                            echo "<tr>";
                            echo "<td>$almacen</td>";
                            echo "<td>$cantidad</td>";
                            echo "<td>" . number_format($valorTotal, 2) . " €</td>";
                            echo "</tr>";
                        }

                        echo "</tbody></table>";
                    } else {
                        echo "<h5 class='text-danger mt-3'>No hay stock disponible de este artículo en ningún almacén.</h5>";
                    }
                } else {
                    echo "<h5 class='text-danger mt-3'>Artículo no encontrado con código <strong>$codigo</strong>.</h5>";
                }
            }

            $conn->close();
        ?>
    </div>

    <!-- Bootstrap Popper.js para el navbar colapsable -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
