<?php
// Comprobación Seguridad: Si no somos admin no continuaremos
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['grupo_usuario'] !== 'administrador') {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}

// Solo ejecutamos si vienen POST y datos válidos
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['login'], $_POST['password'], $_POST['repeat_password'], $_POST['grupo_usuario'])) {

    $login = $_POST['login'];
    $user_password = $_POST['password'];  
    $grupo_usuario = $_POST['grupo_usuario'];
    $password_hash = password_hash($user_password, PASSWORD_DEFAULT);

    // Comprobar si el login ya existe
    $check_stmt = $conn->prepare("SELECT id FROM usuarios WHERE login = ?");
    $check_stmt->bind_param("s", $login);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        $creation_error = "⚠️ El usuario ya existe.";
    } else {
        // Insertar nuevo usuario
        $insert_stmt = $conn->prepare("INSERT INTO usuarios (login, password, grupo_usuario) VALUES (?, ?, ?)");
        $insert_stmt->bind_param("sss", $login, $password_hash, $grupo_usuario);

        if ($insert_stmt->execute()) {
            $creation_success = "✅ Usuario creado exitosamente.";
        } else {
            $creation_error = "❌ Error al crear el usuario: " . $conn->error;
        }
        $insert_stmt->close();
    }

    $check_stmt->close();
    $conn->close();
}
?>
