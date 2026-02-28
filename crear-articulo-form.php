<?php
session_start();
require_once 'actions/login.php';
$conn = new mysqli($servername, $username, $password, $dbname);

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['grupo_usuario'] !== 'administrador') {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_once 'actions/crear-articulo.php';
    if (isset($creation_error)) $error = $creation_error;
    if (isset($creation_success)) $success = $creation_success;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Crear Artículo - Admin Panel</title>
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
        <h2 class="text-left">Crear Artículo Nuevo</h2>
        <form method="POST" action="" style="max-width: 600px">
            <label>Código del artículo:</label>
            <input type="text" name="codigo_articulo" class="form-control" required>
            <br>
            <label>Descripción:</label>
            <input type="text" name="descripcion" class="form-control" required>
            <br>
            <label>Valor:</label>
            <input type="number" name="valor" class="form-control" required min="1" step="1">
            <br>
            <input type="submit" value="Crear Artículo" class="btn btn-success">
        </form>

        <?php
            /* Mostrar error o exito si se actualizan */
            echo "<p class='text-danger'>$error</p>";
            echo "<p class='text-success'>$success</p>";
        ?>

        
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
