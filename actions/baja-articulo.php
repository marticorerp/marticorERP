<?php
session_start();
require_once 'login.php';

// Verificación de acceso
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['grupo_usuario'] !== 'administrador') {
    header("Location: ../index.php");
    exit();
}

// Conexión
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['baja_articulo'])) {
    $id = intval($_POST['baja_articulo']);

    // Verificar existencia
    $check = $conn->prepare("SELECT id FROM articulos WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows === 0) {
        $_SESSION['mensaje_baja'] = "<span style='color:red;'>⚠️ El artículo no existe.</span>";
    } else {
        $delete = $conn->prepare("DELETE FROM articulos WHERE id = ?");
        $delete->bind_param("i", $id);
        if ($delete->execute()) {
            $_SESSION['mensaje_baja'] = "<span style='color:green;'>✅ Artículo eliminado correctamente.</span>";
        } else {
            $_SESSION['mensaje_baja'] = "<span style='color:red;'>❌ Error al eliminar: " . htmlspecialchars($conn->error) . "</span>";
        }
        $delete->close();
    }
    $check->close();
}
$conn->close();

// Redirigir de vuelta al formulario
header("Location: ../baja-articulo-form.php");
exit();
