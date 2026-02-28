<?php

// Iniciar sesión (debe estar iniciada en el formulario, pero por seguridad la iniciamos aquí también)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Comprobar permisos de administrador
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['grupo_usuario'] !== 'administrador') {
    session_unset();
    session_destroy();
    header("Location: ../index.php");
    exit();
}

require_once 'login.php';

// Conectar a la base de datos
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    $delete_message = "❌ Error de conexión: " . $conn->connect_error;
    return;
}

// Obtener el login a borrar
$login = $_POST['delete_login'] ?? '';

if (empty($login)) {
    $delete_message = "❌ No se especificó el usuario a borrar.";
} else {
    // Preparar la consulta para borrar usuario
    $stmt = $conn->prepare("DELETE FROM usuarios WHERE login = ?");
    if (!$stmt) {
        $delete_message = "❌ Error en la preparación de la consulta: " . $conn->error;
    } else {
        $stmt->bind_param("s", $login);
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $delete_message = "✅ Usuario '$login' eliminado correctamente.";
            } else {
                $delete_message = "⚠️ El usuario '$login' no existe o ya fue eliminado.";
            }
        } else {
            $delete_message = "❌ Error al ejecutar la consulta: " . $stmt->error;
        }
        $stmt->close();
    }
}

?>
