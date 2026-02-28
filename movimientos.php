<?php
// Iniciamos sesión
session_start();

require_once 'actions/login.php'; // Conexión DB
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

// Obtener artículos
$articulos = [];
$articulosResult = $conn->query("SELECT id, codigo_articulo, descripcion FROM articulos ORDER BY codigo_articulo");
while ($row = $articulosResult->fetch_assoc()) {
    $articulos[] = $row;
}
$articulosResult->close();

// Obtener almacenes
$almacenes = [];
$almacenesResult = $conn->query("SELECT id, nombre FROM almacenes ORDER BY nombre");
while ($row = $almacenesResult->fetch_assoc()) {
    $almacenes[] = $row;
}
$almacenesResult->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Marticor ERP - Movimientos</title>
    <meta name="author" content="Daniel Martinez">
    <!-- Fuente Google -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Css -->
    <link rel="stylesheet" href="css/styles.css">

    <!-- Estilo para dejar "marcada" la pestaña donde estamos -->
    <style>
        .movimientos{
            border-bottom: 3px solid white;
            text-decoration: none;
        }

        /* Estilos profesionales para movimientos */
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
            font-size: 1.8rem;
        }

        .form-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: 1px solid #e0e0e0;
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .form-select, .form-control {
            border-radius: 8px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s ease;
        }

        .form-select:focus, .form-control:focus {
            border-color: #4facfe;
            box-shadow: 0 0 0 0.2rem rgba(79, 172, 254, 0.15);
        }

        .btn-primary {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            border: none;
            border-radius: 8px;
            padding: 12px 35px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(79, 172, 254, 0.3);
        }

        .ubicacion-section {
            background: #f0f8ff;
            border-radius: 8px;
            padding: 15px;
            margin: 15px 0;
            border-left: 4px solid #4facfe;
        }

        .alert {
            border-radius: 8px;
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
    </style>
</head>

<body>
    <!-- NAVBAR -->
    <?php include 'navbar/nav.php'; ?>

    <div class="principal p-4">
        <!-- Mensajes de acción -->
        <?php require_once 'actions/consultas-movimientos.php'; ?>

        <div class="page-header">
            <h2>🔄 Movimientos entre Almacenes</h2>
            <p class="mb-0">Transfiere artículos de un almacén a otro</p>
        </div>

        <div class="form-section">
            <form method="POST" id="formMovimientos">
                <div class="mb-3">
                    <label for="articulos" class="form-label">📦 Código de Artículo:</label>
                    <select name="articulos" id="articulos" class="form-select" required>
                        <option value="">-- Selecciona un artículo --</option>
                        <?php foreach ($articulos as $articulo): ?>
                            <option value="<?= htmlspecialchars($articulo['id']) ?>">
                                <?= htmlspecialchars($articulo['codigo_articulo']) ?> - <?= htmlspecialchars($articulo['descripcion']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="origen" class="form-label">📍 Almacén Origen:</label>
                    <select name="origen" id="origen" class="form-select" required>
                        <?php foreach ($almacenes as $almacen): ?>
                            <option value="<?= htmlspecialchars($almacen['id']) ?>"><?= htmlspecialchars($almacen['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Pasillo y Ubicación Origen -->
                <div id="ubicacionOrigen" class="ubicacion-section" style="display:none;">
                    <div class="mb-3">
                        <label for="pasillo_origen" class="form-label">Pasillo Origen:</label>
                        <input type="number" name="pasillo_origen" id="pasillo_origen" min="0" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="ubicacion_origen" class="form-label">Ubicación Origen:</label>
                        <input type="number" name="ubicacion_origen" id="ubicacion_origen" min="0" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="destino" class="form-label">🎯 Almacén Destino:</label>
                    <select name="destino" id="destino" class="form-select" required>
                        <?php foreach ($almacenes as $almacen): ?>
                            <option value="<?= htmlspecialchars($almacen['id']) ?>"><?= htmlspecialchars($almacen['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Pasillo y Ubicación Destino -->
                <div id="ubicacionDestino" class="ubicacion-section" style="display:none;">
                    <div class="mb-3">
                        <label for="pasillo_destino" class="form-label">Pasillo Destino:</label>
                        <input type="number" name="pasillo_destino" id="pasillo_destino" min="0" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="ubicacion_destino" class="form-label">Ubicación Destino:</label>
                        <input type="number" name="ubicacion_destino" id="ubicacion_destino" min="0" class="form-control">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="cantidad" class="form-label">🔢 Cantidad a Transferir:</label>
                    <input type="number" name="cantidad" id="cantidad" class="form-control" style="max-width: 200px;" required min="1">
                </div>

                <button type="submit" class="btn btn-primary">
                    ✅ Realizar Transferencia
                </button>
            </form>
        </div>
    </div>

    <script>
        //Función para que se muestre pasillo y ubicacion al seleccionar Estantería en Origen y Destino
        function toggleUbicacion() {
            const origen = document.getElementById("origen").value;
            const destino = document.getElementById("destino").value;

            const ubicacionOrigenDiv = document.getElementById("ubicacionOrigen");
            const ubicacionDestinoDiv = document.getElementById("ubicacionDestino");

            const pasilloOrigenInput = document.getElementById("pasillo_origen");
            const ubicacionOrigenInput = document.getElementById("ubicacion_origen");
            const pasilloDestinoInput = document.getElementById("pasillo_destino");
            const ubicacionDestinoInput = document.getElementById("ubicacion_destino");

            // Mostrar / ocultar bloques y controlar required para origen
            if (origen === "99") {
                ubicacionOrigenDiv.style.display = "block";
                pasilloOrigenInput.setAttribute("required", "required");
                ubicacionOrigenInput.setAttribute("required", "required");
            } else {
                ubicacionOrigenDiv.style.display = "none";
                pasilloOrigenInput.removeAttribute("required");
                ubicacionOrigenInput.removeAttribute("required");
                pasilloOrigenInput.value = "";
                ubicacionOrigenInput.value = "";
            }

            // Mostrar / ocultar bloques y controlar required para destino
            if (destino === "99") {
                ubicacionDestinoDiv.style.display = "block";
                pasilloDestinoInput.setAttribute("required", "required");
                ubicacionDestinoInput.setAttribute("required", "required");
            } else {
                ubicacionDestinoDiv.style.display = "none";
                pasilloDestinoInput.removeAttribute("required");
                ubicacionDestinoInput.removeAttribute("required");
                pasilloDestinoInput.value = "";
                ubicacionDestinoInput.value = "";
            }
        }

        document.getElementById("origen").addEventListener("change", toggleUbicacion);
        document.getElementById("destino").addEventListener("change", toggleUbicacion);
        window.addEventListener("DOMContentLoaded", toggleUbicacion);

    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
