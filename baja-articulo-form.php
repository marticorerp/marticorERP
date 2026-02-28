<?php
session_start();
require_once 'actions/login.php';

// Verificación de acceso
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['grupo_usuario'] !== 'administrador') {
    header("Location: index.php");
    exit();
}

// Conexión a DB
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Obtener artículos
$articulos = [];
$sql = "SELECT id, codigo_articulo, descripcion FROM articulos ORDER BY codigo_articulo"; 
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $articulos[] = $row;
    }
}
$conn->close();

// Procesar mensaje si viene de baja-articulo.php
$mensaje = isset($_SESSION['mensaje_baja']) ? $_SESSION['mensaje_baja'] : '';
unset($_SESSION['mensaje_baja']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dar de Baja Artículo</title>
    <meta name="author" content="Daniel Martinez">
    <!-- Fuente Google -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Css -->
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<?php include 'navbar/nav.php'; ?>

<div class="principal p-4">
    <h2 class="text-left">Dar de Baja Artículo</h2>
    <form method="POST" action="actions/baja-articulo.php" style="max-width: 600px">
        <label>Selecciona el artículo:</label>
        <select name="baja_articulo" class="form-select" required>
            <option value="" disabled selected>-- Selecciona artículo --</option>
            <?php foreach ($articulos as $articulo): ?>
                <option value="<?= $articulo['id'] ?>">
                    <?= htmlspecialchars($articulo['codigo_articulo'] . ' - ' . $articulo['descripcion']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <br>
        <input type="submit" value="Dar de Baja" class="btn btn-danger">
    </form>

    <?php if ($mensaje): ?>
        <br>
        <p class="text-left"><?= $mensaje ?></p>
    <?php endif; ?>
</div>

<!-- Script para confirmar antes de dar de baja -->
<script>
    document.querySelector('form').addEventListener('submit', function(e) {
        const select = document.querySelector('select[name="baja_articulo"]');
        const selectedOption = select.options[select.selectedIndex].text;

        if (!confirm(`¿Estás seguro de dar de baja el artículo "${selectedOption}"?`)) {
            e.preventDefault(); // Cancelar envío si se elige "Cancelar"
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
