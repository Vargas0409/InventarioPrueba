<?php
include 'includes/conexion.php';
include 'classes/Inventario.php';
include 'classes/Producto.php';
include 'classes/Categoria.php';

$inventario = new Inventario($conn);
$producto = new Producto($conn);
$categoria = new Categoria($conn);

$categorias = $categoria->listar();
$filtroCategoria = isset($_GET['categoria']) ? $_GET['categoria'] : '';
$busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : '';

$productosStock = $inventario->stockActual();

// Filtrar por categoría
if($filtroCategoria){
    $productosStock = array_filter($productosStock, function($p) use ($filtroCategoria){
        return $p['categoria'] == $filtroCategoria;
    });
}

// Filtrar por búsqueda
if($busqueda){
    $productosStock = array_filter($productosStock, function($p) use ($busqueda){
        return stripos($p['nombre'],$busqueda)!==false || stripos($p['sku'],$busqueda)!==false;
    });
}
?>

<h2 class="titulo-principal">Stock Actual</h2>
<link rel="stylesheet" href="css/stock.css">

<div class="form-container">
<form method="get" class="form-agregar">
    <input type="text" name="busqueda" placeholder="Buscar" value="<?= $busqueda ?>">
    <select name="categoria">
        <option value="">--Todas--</option>
        <?php foreach($categorias as $c){ ?>
            <option value="<?= $c['nombre'] ?>" <?= $c['nombre']==$filtroCategoria?'selected':'' ?>><?= $c['nombre'] ?></option>
        <?php } ?>
    </select>
    <button type="submit">Filtrar</button>
    <a class="btn-regresar" href="index.php">Regresar</a>
</form>
</div>

<div class="tabla-container">
<table class="tabla-stock">
<tr>
    <th>Producto</th><th>SKU</th><th>Categoría</th><th>Stock</th><th>Stock mínimo</th><th>Alerta</th>
</tr>
<?php foreach($productosStock as $p){ ?>
<tr class="<?= $p['stockActual'] < $p['stockMinimo'] ? 'stock-bajo' : '' ?>">
    <td><?= $p['nombre'] ?></td>
    <td><?= $p['sku'] ?></td>
    <td><?= $p['categoria'] ?></td>
    <td><?= $p['stockActual'] ?></td>
    <td><?= $p['stockMinimo'] ?></td>
    <td><?= $p['stockActual'] < $p['stockMinimo'] ? "¡Bajo!" : "" ?></td>
</tr>
<?php } ?>
</table>
</div>

<?php include 'includes/footer.php'; ?>