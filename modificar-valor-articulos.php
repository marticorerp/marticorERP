<?php
session_start();
require_once 'actions/login.php'; // Conexión y configuración login
$conn = new mysqli($servername, $username, $password, $dbname);

// Filtro Seguridad Login: Entramos si hay login hecho y somos administrador.
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['grupo_usuario'] !== 'administrador') {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}

$mensaje = '';
$valor_actual = null;
$codigo_seleccionado = '';

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Acción: seleccionar artículo para mostrar valor actual
    if (isset($_POST['accion']) && $_POST['accion'] === 'seleccionar') {
        $codigo_seleccionado = $_POST['codigo_articulo'];
        $stmt = $conn->prepare("SELECT valor FROM articulos WHERE codigo_articulo = ?");
        $stmt->bind_param('s', $codigo_seleccionado);
        $stmt->execute();
        $stmt->bind_result($valor_actual);
        $stmt->fetch();
        $stmt->close();

    // Acción: actualizar valor del artículo
    } elseif (isset($_POST['accion']) && $_POST['accion'] === 'actualizar') {
        $codigo_seleccionado = $_POST['codigo_articulo'];
        $nuevo_valor = intval($_POST['nuevo_valor']);

        if ($nuevo_valor < 0) {
            $mensaje = "<p style='color:red; text-align:center;'>⚠️ El valor debe ser un número positivo.</p>";
            // Obtener valor actual para mostrarlo
            $stmt = $conn->prepare("SELECT valor FROM articulos WHERE codigo_articulo = ?");
            $stmt->bind_param('s', $codigo_seleccionado);
            $stmt->execute();
            $stmt->bind_result($valor_actual);
            $stmt->fetch();
            $stmt->close();
        } else {
            // Actualizar valor en base de datos
            $stmt = $conn->prepare("UPDATE articulos SET valor = ? WHERE codigo_articulo = ?");
            $stmt->bind_param('is', $nuevo_valor, $codigo_seleccionado);

            if ($stmt->execute()) {
                $mensaje = "<p style='color:green; text-align:center;'>✅ Valor actualizado correctamente para el artículo $codigo_seleccionado.</p>";
                $valor_actual = $nuevo_valor; // Mostrar nuevo valor actualizado
            } else {
                $mensaje = "<p style='color:red; text-align:center;'>❌ Error al actualizar el valor: " . $conn->error . "</p>";
                // Obtener valor actual para mostrarlo en caso de error
                $stmt2 = $conn->prepare("SELECT valor FROM articulos WHERE codigo_articulo = ?");
                $stmt2->bind_param('s', $codigo_seleccionado);
                $stmt2->execute();
                $stmt2->bind_result($valor_actual);
                $stmt2->fetch();
                $stmt2->close();
            }
            $stmt->close();
        }
    }
}

// Obtener lista de artículos para el select
$result = $conn->query("SELECT codigo_articulo, descripcion FROM articulos ORDER BY codigo_articulo ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>Modificar Valor Artículos - Admin Panel</title>
    <meta name="author" content="Daniel Martinez">
    <!-- Fuente Google -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Css -->
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .principal {
            max-width: 600px;
            margin: 30px left;
        }
        label {
            font-weight: 600;
            margin-top: 15px;
        }
        .mensaje {
            margin: 20px 0;
            font-size: 1.1em;
        }
        input[readonly] {
            background-color: #e9ecef;
        }
    </style>
</head>
<body>
    <?php include 'navbar/nav.php'; ?>

    <div class="principal p-4">
        <h2 class="text-center">Modificar Valor de Artículos</h2>

        <form method="POST" action="" id="form_articulos" onsubmit="return validarNuevoValor();">
            <label for="codigo_articulo">Selecciona el artículo:</label>
            <select name="codigo_articulo" id="codigo_articulo" class="form-select" required onchange="submitSeleccion()">
                <option value="" disabled <?php if ($codigo_seleccionado === '') echo 'selected'; ?>>-- Selecciona artículo --</option>
                <?php while ($row = $result->fetch_assoc()) : ?>
                    <option value="<?php echo htmlspecialchars($row['codigo_articulo']); ?>" <?php if ($codigo_seleccionado === $row['codigo_articulo']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($row['codigo_articulo'] . ' - ' . $row['descripcion']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <!-- Input oculto para identificar la acción del formulario -->
            <input type="hidden" name="accion" id="accion" value="seleccionar">

            <?php if ($codigo_seleccionado !== ''): ?>
                <label for="valor_actual">Valor actual:</label>
                <input type="number" id="valor_actual" value="<?php echo intval($valor_actual); ?>" readonly class="form-control">

                <label for="nuevo_valor">Nuevo valor:</label>
                <input type="number" name="nuevo_valor" id="nuevo_valor" min="0" class="form-control" required>

                <!-- Botón para actualizar valor, cambia la acción antes de enviar -->
                <button type="submit" class="btn btn-primary mt-3" onclick="setAccionActualizar()">Actualizar valor</button>
            <?php endif; ?>
        </form>

        <!-- Mostrar mensajes de éxito o error -->
        <?php if ($mensaje !== ''): ?>
            <div class="mensaje text-center"><?php echo $mensaje; ?></div>
        <?php endif; ?>

    </div>

    

    <!-- Scripts Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Función para enviar el formulario cuando se selecciona un artículo
        function submitSeleccion() {
            document.getElementById('accion').value = 'seleccionar'; // Establecer acción para selección
            document.getElementById('form_articulos').submit();
        }

        // Cambia la acción a actualizar justo antes de enviar el formulario
        function setAccionActualizar() {
            document.getElementById('accion').value = 'actualizar';
        }

        // Validación simple para el nuevo valor (opcional)
        function validarNuevoValor() {
            const nuevoValor = document.getElementById('nuevo_valor').value;
            if (nuevoValor === '' || nuevoValor < 0) {
                alert('Por favor ingresa un valor numérico positivo.');
                return false;
            }
            return true;
        }
    </script>
</body>
</html>

<?php $conn->close(); // Cerrar conexión ?>
