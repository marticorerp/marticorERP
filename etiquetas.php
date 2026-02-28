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
    // Si no está logueado, redirigir al login
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}

// Obtener todos los artículos
$articulos = [];
$result = $conn->query("SELECT * FROM articulos ORDER BY codigo_articulo");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $articulos[] = $row;
    }
}

// Si se envió el formulario, obtenemos los datos del artículo
$etiqueta = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_articulo = (int) $_POST['articulos'];
    $cantidad = (int) $_POST['cantidad'];

    $stmt = $conn->prepare("SELECT codigo_articulo, descripcion FROM articulos WHERE id = ?");
    $stmt->bind_param("i", $id_articulo);
    $stmt->execute();
    $stmt->bind_result($codigo, $descripcion);
    if ($stmt->fetch()) {
        $etiqueta = [
            'codigo' => $codigo,
            'descripcion' => $descripcion,
            'cantidad' => $cantidad,
            'fecha' => date('d/m/Y')
        ];
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Marticor ERP - Etiquetas</title>
    <meta name="author" content="Daniel Martinez">
    <!-- Fuente Google -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Css -->
    <link rel="stylesheet" href="css/styles.css">

    <!-- Estilo para dejar "marcada" la pestaña donde estamos -->
    <style>
        .etiquetas{              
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
            <h2>🗎 Etiquetas</h2>
            <h3>Imprimir etiquetas de artículos con su cantidad.</h3>
        </div>

        <!-- Formulario -->
        <form method="POST">
            <label><b>Código de Artículo:</b></label>
            <select name="articulos" class="form-select w-input" required>
                <option value="">-- Selecciona un artículo --</option>
                <?php foreach ($articulos as $articulo): ?>
                    <option value="<?= $articulo['id'] ?>">
                        <?= htmlspecialchars($articulo['codigo_articulo']) ?> - <?= htmlspecialchars($articulo['descripcion']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <br>

            <label><b>Cantidad:</b></label>
            <input type="number" name="cantidad" class="form-control w-50" required min="0">
            <br>

            <input class="btn btn-primary" type="submit" value="Previsualizar">
        </form>
        <br>
        <p style="color:blue;">Se recomienda utilizar Diseño Horizontal y 120% de Escala</p>            
        
        <!-- Etiqueta generada -->     
        <?php if ($etiqueta): ?>
            <div class="etiqueta shadow mt-0">
                <h1><?= htmlspecialchars($etiqueta['codigo']) ?></h1>
                <h2><?= htmlspecialchars($etiqueta['descripcion']) ?></h2>

                <div class="grid-cuadros">
                    <?php for ($i = 0; $i < 8; $i++): ?>
                        <div class="cuadro">
                            <?php if ($i === 0): ?>
                                <div class="fecha"><?= $etiqueta['fecha'] ?></div>
                                <div class="cantidad"><?= htmlspecialchars($etiqueta['cantidad']) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
                                
            <div class="text-center mt-3">
                <button class="btn btn-primary" onclick="window.print()">Imprimir Etiqueta</button>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
