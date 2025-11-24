<?php 
require 'config.php';
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="css/style-unificado.css">
  <style>
    /* ======= Estilos Generales ======= */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      background: #f4f6f9;
      color: #333;
    }

    header {
      background: #4a90e2;
      color: white;
      padding: 20px;
      text-align: center;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }

    header h2 {
      margin: 0;
      font-size: 24px;
    }

    .dashboard {
      display: flex;
      justify-content: center;
      gap: 30px;
      margin: 50px auto;
      max-width: 800px;
      flex-wrap: wrap;
    }

    .card {
      background: white;
      padding: 30px;
      border-radius: 12px;
      text-align: center;
      width: 250px;
      transition: 0.3s;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0,0,0,0.15);
    }

    .card a {
      display: inline-block;
      text-decoration: none;
      color: white;
      background: #4a90e2;
      padding: 12px 20px;
      border-radius: 8px;
      margin-top: 15px;
      transition: 0.3s;
    }

    .card a:hover {
      background: #357abd;
    }

    footer {
      text-align: center;
      padding: 15px;
      margin-top: 50px;
      background: #eee;
      font-size: 14px;
      color: #555;
    }
  </style>
</head>
<body>
  <header>
    <h2>Bienvenido, <?= $_SESSION['usuario']['nombre'] ?> 👋</h2>
  </header>

  <section class="dashboard">
    <div class="card">
      <h3>Gestión de Productos</h3>
      <p>Agrega, edita o elimina los productos de tu sistema.</p>
      <a href="productos.php">Ir a Productos</a>
    </div>

    <div class="card">
      <h3>Cerrar Sesión</h3>
      <p>Finaliza tu sesión de manera segura.</p>
      <a href="logout.php">Cerrar Sesión</a>
    </div>
  </section>

  <footer>
    <p>Panel de Control &copy; <?= date("Y") ?> - Desarrollado con ❤️</p>
  </footer>
</body>
</html>
