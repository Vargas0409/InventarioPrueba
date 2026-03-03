<?php
session_start();
require 'vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$jwtSecret = "ClaveJWT_SuperSegura_2026_1234567890!@#";

if (!isset($_SESSION['jwt'])) {
    header("Location: login.php");
    exit;
}

try {
    $decoded = JWT::decode($_SESSION['jwt'], new Key($jwtSecret, 'HS256'));
} catch (Exception $e) {
    session_destroy();
    header("Location: login.php");
    exit;
}

include 'includes/conexion.php';
include 'classes/Producto.php';
include 'classes/Inventario.php';

$producto = new Producto($conn);
$inventario = new Inventario($conn);

$productos = $inventario->stockActual();
$totalProductos = count($productos);

$stockBajo = 0;
$categoriasCount = [];

foreach($productos as $p){
    if($p['stockActual'] < $p['stockMinimo']) $stockBajo++;
    if(!isset($categoriasCount[$p['categoria']])) $categoriasCount[$p['categoria']] = 0;
    $categoriasCount[$p['categoria']]++;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="css/index.css">
</head>
<body>

<h1 class="titulo-principal">💻 Inventario</h1>

<!-- Menú de navegación -->
<nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container-fluid justify-content-center">
    <div class="collapse navbar-collapse justify-content-center">
      <ul class="navbar-nav align-items-center gap-3">

        <li class="nav-item">
          <a class="nav-link" href="categorias.php">Categorías</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="productos.php">Productos</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="entradas.php">Registrar Entrada</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="salidas.php">Registrar Salida</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="stock.php">Stock</a>
        </li>

        <!-- Usuario -->
        <li class="nav-item dropdown usuario-dropdown">
          <button class="btn-user dropdown-toggle" data-bs-toggle="dropdown">
            👤 <?= $decoded->usuario ?>
          </button>

          <ul class="dropdown-menu dropdown-menu-custom">
            <li>
              <a class="dropdown-item text-danger" href="logout.php">
                Cerrar sesión
              </a>
            </li>
          </ul>
        </li>

      </ul>
    </div>
  </div>
</nav>

<hr>

<h2>Resumen General</h2>

<div class="cards">
    <div class="card">
        <h3><?= $totalProductos ?></h3>
        <p>Total Productos</p>
    </div>

    <div class="card alerta-card">
        <h3><?= $stockBajo ?></h3>
        <p>Stock Bajo</p>
    </div>
</div>

<h3>Productos por categoría</h3>

<ul class="lista-categorias">
<?php foreach($categoriasCount as $cat=>$count){ ?>
    <li><?= $cat ?>: <?= $count ?></li>
<?php } ?>
</ul>

<h3 class="titulo-tabla">Productos</h3>

<div class="tabla-container">
<table class="stock">
    <thead>
        <tr>
            <th>Producto</th>
            <th>SKU</th>
            <th>Categoría</th>
            <th>Stock</th>
            <th>Stock mínimo</th>
            <th>Alerta</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($productos as $p){ ?>
        <tr class="<?= $p['stockActual'] < $p['stockMinimo'] ? 'alerta' : '' ?>">
            <td><?= $p['nombre'] ?></td>
            <td><?= $p['sku'] ?></td>
            <td><?= $p['categoria'] ?></td>
            <td><?= $p['stockActual'] ?></td>
            <td><?= $p['stockMinimo'] ?></td>
            <td><?= $p['stockActual'] < $p['stockMinimo'] ? "¡Bajo!" : "" ?></td>
        </tr>
    <?php } ?>
    </tbody>
</table>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>