<?php 
require 'config.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

// ----- CREAR O ACTUALIZAR -----
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {
    $id = $_POST['id'] ?? null;
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $categoria_id = $_POST['categoria_id'];

    $imagen = "";
    if (!empty($_FILES['imagen']['name'])) {
        $carpeta = "uploads/";
        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0777, true);
        }
        $nombreArchivo = time() . "_" . basename($_FILES['imagen']['name']);
        $ruta = $carpeta . $nombreArchivo;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta)) {
            $imagen = $ruta;
        }
    }

    if ($id) {
        // EDITAR
        if ($imagen != "") {
            $sql = "UPDATE productos 
                    SET nombre='$nombre', descripcion='$descripcion', precio='$precio', 
                        categoria_id='$categoria_id', imagen='$imagen'
                    WHERE id=$id";
        } else {
            $sql = "UPDATE productos 
                    SET nombre='$nombre', descripcion='$descripcion', precio='$precio', 
                        categoria_id='$categoria_id'
                    WHERE id=$id";
        }
    } else {
        // CREAR
        $sql = "INSERT INTO productos (nombre, descripcion, precio, imagen, categoria_id) 
                VALUES ('$nombre', '$descripcion', '$precio', '$imagen', '$categoria_id')";
    }
    $conn->query($sql);
    header("Location: productos.php");
    exit;
}

// ----- ELIMINAR -----
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $conn->query("DELETE FROM productos WHERE id=$id");
    header("Location: productos.php");
    exit;
}

// ----- EDITAR (cargar datos) -----
$editData = null;
if (isset($_GET['editar'])) {
    $id = $_GET['editar'];
    $res = $conn->query("SELECT * FROM productos WHERE id=$id");
    $editData = $res->fetch_assoc();
}

$result = $conn->query("SELECT p.*, c.nombre AS categoria 
                        FROM productos p 
                        JOIN categorias c ON p.categoria_id=c.id");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Productos</title>
<link rel="stylesheet" href="css/style-unificado.css">
</head>
<body>
<h2>Gestión de Productos</h2>
<a href="dashboard.php">⬅ Volver a Bienvenidos</a> <!-- LINK A BIENVENIDOS -->

<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">
    <input type="text" name="nombre" placeholder="Nombre" required 
           value="<?= $editData['nombre'] ?? '' ?>">
    <textarea name="descripcion" placeholder="Descripción"><?= $editData['descripcion'] ?? '' ?></textarea>
    <input type="number" step="0.01" name="precio" placeholder="Precio" required 
           value="<?= $editData['precio'] ?? '' ?>">
    <select name="categoria_id">
        <?php
        $cats = $conn->query("SELECT * FROM categorias");
        while ($cat = $cats->fetch_assoc()) {
            $selected = ($editData && $editData['categoria_id'] == $cat['id']) ? "selected" : "";
            echo "<option value='{$cat['id']}' $selected>{$cat['nombre']}</option>";
        }
        ?>
    </select>
    <input type="file" name="imagen" accept="image/*">
    <?php if ($editData && !empty($editData['imagen'])): ?>
        <p>Imagen actual: <img src="<?= $editData['imagen'] ?>" width="80"></p>
    <?php endif; ?>
    <button type="submit" name="guardar">
        <?= $editData ? "Actualizar" : "Guardar" ?>
    </button>
</form>

<table border="1">
    <tr>
        <th>Imagen</th><th>Nombre</th><th>Descripción</th><th>Precio</th><th>Categoría</th><th>Acciones</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td>
                <?php 
                if (!empty($row['imagen']) && file_exists($row['imagen'])) {
                    echo "<img src='{$row['imagen']}' width='80'>";
                } else {
                    echo "Sin imagen";
                }
                ?>
            </td>
            <td><?= $row['nombre'] ?></td>
            <td><?= $row['descripcion'] ?></td>
            <td>$<?= number_format($row['precio'], 2) ?></td>
            <td><?= $row['categoria'] ?></td>
            <td>
                <a href="productos.php?editar=<?= $row['id'] ?>">Editar</a> | 
                <a href="productos.php?eliminar=<?= $row['id'] ?>" onclick="return confirm('¿Seguro de eliminar?')">Eliminar</a>
            </td>
        </tr>
    <?php } ?>
</table>
</body>
</html>
