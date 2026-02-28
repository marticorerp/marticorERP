<?php
/* Filtro Seguridad Login: 
Entramos si hay login hecho y si somos grupo_usuario administrador o almacen */
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || ($_SESSION['grupo_usuario'] !== 'administrador' && $_SESSION['grupo_usuario'] !== 'almacen')) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}

// Obtener id y nombre de los almacenes, y ordenar por nombre
$almacenes = [];
$result = $conn->query("SELECT id, nombre FROM almacenes ORDER BY nombre");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $almacenes[] = $row;
    }
    $result->close();
}

// Obtener artículos
$articulos = [];
$result2 = $conn->query("SELECT * FROM articulos ORDER BY codigo_articulo");
if ($result2) {
    while ($row2 = $result2->fetch_assoc()) {
        $articulos[] = $row2;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_articulo = (int) $_POST['articulos'];
    $origen = (int) $_POST['origen'];
    $destino = (int) $_POST['destino'];
    $cantidad = (int) $_POST['cantidad'];

    // Solo recoger pasillo/ubicacion si el almacén es 99 (estantería), sino null
    $pasillo_origen = ($origen === 99 && isset($_POST['pasillo_origen'])) ? (int)$_POST['pasillo_origen'] : null;
    $ubicacion_origen = ($origen === 99 && isset($_POST['ubicacion_origen'])) ? (int)$_POST['ubicacion_origen'] : null;

    $pasillo_destino = ($destino === 99 && isset($_POST['pasillo_destino'])) ? (int)$_POST['pasillo_destino'] : null;
    $ubicacion_destino = ($destino === 99 && isset($_POST['ubicacion_destino'])) ? (int)$_POST['ubicacion_destino'] : null;

    // Validar que no se mueve dentro del mismo almacén
    if ($origen === $destino) {
        echo "<p style='color:red'>No se puede mover de un almacén al mismo almacén.</p>";
        return;
    }

    // Validar pasillo y ubicación para origen
    if ($origen === 99 && ($pasillo_origen === null || $ubicacion_origen === null)) {
        echo "<p style='color:red'>Debe indicar pasillo y ubicación en el almacén origen para la estantería.</p>";
        return;
    }
    // Validar pasillo y ubicación para destino
    if ($destino === 99 && ($pasillo_destino === null || $ubicacion_destino === null)) {
        echo "<p style='color:red'>Debe indicar pasillo y ubicación en el almacén destino para la estantería.</p>";
        return;
    }

    // Verificar existencia del artículo
    $stmt = $conn->prepare("SELECT id FROM articulos WHERE id = ?");
    $stmt->bind_param("i", $id_articulo);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 0) {
        echo "<p style='color:red'>Error: artículo no encontrado.</p>";
        return;
    }

    $stmt->close();
    $conn->begin_transaction();

    // Restar stock del almacén origen
    if ($origen === 99) {
        // Considerar pasillo y ubicación en origen para restar stock correcto
        $stmt1 = $conn->prepare("UPDATE stock SET cantidad = cantidad - ? WHERE id_articulo = ? AND id_almacen = ? AND pasillo = ? AND ubicacion = ? AND cantidad >= ?");
        $stmt1->bind_param("iiiiii", $cantidad, $id_articulo, $origen, $pasillo_origen, $ubicacion_origen, $cantidad);
    } else {
        // Sin pasillo y ubicación
        $stmt1 = $conn->prepare("UPDATE stock SET cantidad = cantidad - ? WHERE id_articulo = ? AND id_almacen = ? AND pasillo IS NULL AND ubicacion IS NULL AND cantidad >= ?");
        $stmt1->bind_param("iiii", $cantidad, $id_articulo, $origen, $cantidad);
    }
    $stmt1->execute();

    if ($stmt1->affected_rows === 0) {
        echo "<p style='color:red'>Error: stock insuficiente en el almacén origen.</p>";
        $conn->rollback();
        return;
    }

    // Verificar si ya existe stock en el destino
    if ($destino === 99) {
        $stmt2 = $conn->prepare("SELECT id FROM stock WHERE id_articulo = ? AND id_almacen = ? AND pasillo = ? AND ubicacion = ?");
        $stmt2->bind_param("iiii", $id_articulo, $destino, $pasillo_destino, $ubicacion_destino);
    } else {
        $stmt2 = $conn->prepare("SELECT id FROM stock WHERE id_articulo = ? AND id_almacen = ? AND pasillo IS NULL AND ubicacion IS NULL");
        $stmt2->bind_param("ii", $id_articulo, $destino);
    }

    $stmt2->execute();
    $stmt2->store_result();

    if ($stmt2->num_rows > 0) {
        // Ya existe: actualizar stock
        if ($destino === 99) {
            $stmt3 = $conn->prepare("UPDATE stock SET cantidad = cantidad + ? WHERE id_articulo = ? AND id_almacen = ? AND pasillo = ? AND ubicacion = ?");
            $stmt3->bind_param("iiiii", $cantidad, $id_articulo, $destino, $pasillo_destino, $ubicacion_destino);
        } else {
            $stmt3 = $conn->prepare("UPDATE stock SET cantidad = cantidad + ? WHERE id_articulo = ? AND id_almacen = ? AND pasillo IS NULL AND ubicacion IS NULL");
            $stmt3->bind_param("iii", $cantidad, $id_articulo, $destino);
        }
        $stmt3->execute();
    } else {
        // No existe: insertar nuevo
        $stmt4 = $conn->prepare("INSERT INTO stock (id_articulo, id_almacen, pasillo, ubicacion, cantidad) VALUES (?, ?, ?, ?, ?)");
        $stmt4->bind_param("iiiii", $id_articulo, $destino, $pasillo_destino, $ubicacion_destino, $cantidad);
        $stmt4->execute();
    }

    $conn->commit();
    echo "<p style='color:green'>Movimiento realizado con éxito.</p>";
}
?>
