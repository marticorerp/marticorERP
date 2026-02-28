<?php
// Seguridad
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['grupo_usuario'] !== 'administrador') {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['codigo_articulo'], $_POST['descripcion'], $_POST['valor'])) {
    $codigo_articulo = trim($_POST['codigo_articulo']);
    $descripcion = trim($_POST['descripcion']);
    $valor = intval($_POST['valor']); // int

    if ($codigo_articulo === '' || $descripcion === '' || $valor <= 0) {
        $creation_error = "⚠️ Por favor, rellena todos los campos correctamente.";
        return;
    }

    // Comprobar si el código_articulo ya existe
    $check_stmt = $conn->prepare("SELECT id FROM articulos WHERE codigo_articulo = ?");
    $check_stmt->bind_param("s", $codigo_articulo);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        $creation_error = "⚠️ El código de artículo ya existe.";
    } else {
        // Insertar nuevo artículo
        $insert_stmt = $conn->prepare("INSERT INTO articulos (codigo_articulo, descripcion, valor) VALUES (?, ?, ?)");
        $insert_stmt->bind_param("ssi", $codigo_articulo, $descripcion, $valor);

        if ($insert_stmt->execute()) {
            $creation_success = "✅ Artículo creado exitosamente.";
        } else {
            $creation_error = "❌ Error al crear el artículo: " . $conn->error;
        }
        $insert_stmt->close();
    }

    $check_stmt->close();
    $conn->close();
}
?>
