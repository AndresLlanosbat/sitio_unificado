<?php 
require 'config.php'; // conexión con la BD, debe crear $conn = new mysqli(...);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre   = trim($_POST['nombre']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rol_id   = intval($_POST['rol_id']); // forzamos a entero

    // Validamos que los campos no vengan vacíos
    if (!empty($nombre) && !empty($email) && !empty($_POST['password']) && $rol_id > 0) {
        // Preparamos la consulta segura
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, password, rol_id) VALUES (?, ?, ?, ?)");
        if ($stmt === false) {
            die("❌ Error en prepare: " . $conn->error);
        }

        $stmt->bind_param("sssi", $nombre, $email, $password, $rol_id);

        if ($stmt->execute()) {
            // Redirige al login si todo sale bien
            header("Location: index.php");
            exit;
        } else {
            echo "⚠️ Error en el registro: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "⚠️ Todos los campos son obligatorios.";
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <form method="POST">
        <h2>Registro</h2>
        <input type="text" name="nombre" placeholder="Nombre completo" required>
        <input type="email" name="email" placeholder="Correo" required>
        <input type="password" name="password" placeholder="Contraseña" required>

        <select name="rol_id" required>
            <option value="">Selecciona un rol</option>
            <?php
            // cargamos los roles desde la BD
            $roles = $conn->query("SELECT * FROM roles");
            if ($roles && $roles->num_rows > 0) {
                while ($rol = $roles->fetch_assoc()) {
                    echo "<option value='{$rol['id']}'>{$rol['nombre']}</option>";
                }
            }
            ?>
        </select>

        <button type="submit">Registrar</button>
        <p>¿Ya tienes cuenta? <a href="index.php">Inicia sesión aquí</a></p>
    </form>
</body>
</html>
