<?php
//iniciamos session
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
    <title>Marticor ERP - Artículos</title>
    <meta name="author" content="Daniel Martinez">
    <!-- Fuente Google -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Css -->
    <link rel="stylesheet" href="css/styles.css">

    <!-- Defino un style para que los artículos tengan scroll y no ocupen mucho más de 500px de altura -->
    <style>
        .tabla-scroll {
            max-height: 500px;
            overflow-y: auto;
            margin-top: 1rem;
            border: 1px solid #ddd;
        }
        .tabla-scroll table {
            width: 100%;
        }

        /*Estilo para dejar "marcada" la pestaña donde estamos*/
        .articulos{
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
    <?php include 'navbar/nav.php'; ?>

    <div class="principal p-4">
        <div class="page-header">
            <h2>📦 Articulos</h2>
            <h3>Gestiona y consulta todos los artículos disponibles</h3>
        </div>

        <!-- Consulta para obtener artículos , ordenados por código_articulo -->
        <?php
            $query = 'SELECT * FROM articulos ORDER BY codigo_articulo';
            $result = $conn->query($query);
            if (!$result) die("Fatal Error");
            $rows = $result->num_rows;

            /* Mostramos tabla con artículos disponibles */
            echo "<div class='tabla-scroll'>";
            echo "<table class='tabla'>";
            echo "<thead><tr>
                    <th style='width:20%;'>Código Artículo</th>
                    <th style='width:35%;'>Descripción</th>
                    <th style='width:15%;'>Ver Stock</th>
                    <th>Valor por unidad (€)</th>
                  </tr></thead>";
            echo "<tbody>";
            for ($j = 0 ; $j < $rows ; ++$j){
                $row = $result->fetch_assoc();
                echo "<tr>";
                echo "<td>".$row['codigo_articulo']."</td>";
                echo "<td>".$row['descripcion']."</td>";
                echo "<td class='stock'><a href='?articulo=".$row['codigo_articulo']."'>Ver Stock🔎</a></td>";
                echo "<td>".$row['valor']." €</td>";
                echo "</tr>"; 
            }
            echo "</tbody>";
            echo "</table>";
            echo "</div>";
            $result->close();

            /* Si los artículos estan definidos, obtenemos todo sobre ellos */
            if (isset($_GET['articulo'])) {
                $codigo = $conn->real_escape_string($_GET['articulo']);

                $articuloQuery = "SELECT id, descripcion, valor FROM articulos WHERE codigo_articulo = '$codigo' LIMIT 1";
                $articuloResult = $conn->query($articuloQuery);

                if ($articuloResult && $articuloResult->num_rows > 0) {
                    $articuloRow = $articuloResult->fetch_assoc();
                    $id_articulo = (int)$articuloRow['id'];
                    $descripcion = $articuloRow['descripcion'];
                    $valor = (float)$articuloRow['valor'];

                    echo "<h4 class='mt-3'> <strong>$codigo</strong><br>$descripcion</h4>";

                    $stockQuery = "
                        SELECT al.id AS id_almacen, al.nombre AS almacen, st.cantidad, st.pasillo, st.ubicacion
                        FROM stock st
                        JOIN almacenes al ON st.id_almacen = al.id
                        WHERE st.id_articulo = $id_articulo AND st.cantidad > 0
                    ";
                    $stockResult = $conn->query($stockQuery);

                    if ($stockResult && $stockResult->num_rows > 0) {
                        echo "<table class='tabla' style='width:80%;'>";
                        echo "<thead><tr>
                                <th>Almacén</th>
                                <th>Cantidad</th>
                                <th>Valor total (€)</th>
                              </tr></thead><tbody>";

                        /* Mensaje en verde de Stock Disponible */
                        echo "<h5 class='text-success'>Stock disponible del artículo:</h5>";

                        while ($stockRow = $stockResult->fetch_assoc()) {
                            $cantidad = (int)$stockRow['cantidad'];
                            $valorTotalAlmacen = $cantidad * $valor;
                            $id_almacen = (int)$stockRow['id_almacen'];
                            $nombreAlmacen = $stockRow['almacen'] . " ($id_almacen)";

                            if ($id_almacen === 99) {
                                $pasillo = $stockRow['pasillo'];
                                $ubicacion = $stockRow['ubicacion'];
                                $nombreAlmacen .= " - Pasillo: $pasillo, Ubicación: $ubicacion";
                            }
                            
                            echo "<tr>";
                            echo "<td>" . $nombreAlmacen . "</td>";
                            echo "<td>$cantidad</td>";
                            echo "<td>" . number_format($valorTotalAlmacen, 2) . " €</td>";
                            echo "</tr>";
                        }

                        echo "</tbody></table>";
                    } else {
                        echo "<h5 class='mt-3 text-danger'>No hay stock disponible de este artículo en ningún almacén.</h5>";
                    }
                } else {
                    echo "<h5 class='text-danger mt-3'>Artículo no encontrado con código <strong>$codigo</strong>.</h5>";
                }
            }

            $conn->close();
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
