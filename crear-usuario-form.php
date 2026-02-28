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
    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';
    $repeat_password = $_POST['repeat_password'] ?? '';
    $grupo_usuario = $_POST['grupo_usuario'] ?? '';

    if ($password !== $repeat_password) {
        $error = 'Las contraseñas no coinciden';
    } else {
        require_once 'actions/crear-usuario.php';
        if (isset($creation_error)) $error = $creation_error;
        if (isset($creation_success)) $success = $creation_success;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Crear Usuario - Admin Panel</title>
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
        <h2 class="text-left">Crear nuevo usuario</h2>
        <form method="POST" action="" style="max-width: 600px">
            <label>Login:</label>
            <input type="text" name="login" class="form-control" required>
            <br>
            <label>Password:</label>
            <input type="password" name="password" class="form-control" required>
            <br>
            <label>Rep. Password:</label>
            <input type="password" name="repeat_password" class="form-control" required>
            <br>
            <label>Grupo de Usuario:</label>
            <select name="grupo_usuario" class="form-select" required>
                <option value="administrador">administrador</option>
                <option value="almacen">almacen</option>
                <option value="operario">operario</option>
            </select>
            <br><br>
            <input type="submit" value="Crear Usuario" class="btn btn-primary">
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
