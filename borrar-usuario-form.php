<?php
session_start();
require_once 'actions/login.php';
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificación de acceso
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['grupo_usuario'] !== 'administrador') {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}

/* defino ambos mensajes vacios */
$error = '';
$success = '';

/* Lógica para definir si el mensaje será de éxito o error */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['delete_login'])) {
        require_once 'actions/borrar-usuario.php';
        if (isset($delete_message)) {
            if (strpos($delete_message, '✅') !== false) {
                $success = $delete_message;
            } else {
                $error = $delete_message;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Borrar Usuario - Admin Panel</title>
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
        <h2 class="text-left">Borrar Usuario</h2>
        <form method="POST" action="" id="borrarUsuarioForm">
            <label>Selecciona el usuario:</label>
            <select name="delete_login" id="usuarioSelect" class="form-select" style="max-width: 600px" required>
                <option value="" disabled selected>-- Selecciona usuario --</option>
                <?php
                $result = $conn->query("SELECT login FROM usuarios WHERE grupo_usuario != 'administrador' ORDER BY login");
                while ($row = $result->fetch_assoc()) {
                    echo '<option value="' . htmlspecialchars($row['login']) . '">' . htmlspecialchars($row['login']) . '</option>';
                }
                ?>
            </select>
            <br>
            <input type="submit" value="Borrar Usuario" class="btn btn-danger">
        </form>

        <!-- Mostrar mensajes en rojo o verde -->
        <?php
            echo "<p class='text-danger'>$error</p>";
            echo "<p class='text-success'>$success</p>";
        ?>
    </div>

<!-- Script para confirmar antes de borrar -->
<script>
    /* confirmación antes de enviar el formulario, mostrando el nombre del usuario */
    document.getElementById('borrarUsuarioForm').addEventListener('submit', function(e) {
        const select = document.getElementById('usuarioSelect');
        const usuario = select.value;

        // mostrar mensaje de confirmación personalizado
        if (!confirm(`¿Estás seguro de borrar el usuario "${usuario}"?`)) {
            e.preventDefault(); // si se cancela, no se envía el formulario
        }
    });
</script>

<!-- Bootstrap Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
