<?php
include 'includes/conexion.php';
include 'classes/Producto.php';
include 'classes/Categoria.php';

$producto = new Producto($conn);
$categoria = new Categoria($conn);
$categorias = $categoria->listar();

$mensaje = '';
$tipoMensaje = 'success'; 

//Agregar un producto nuevo
if(isset($_POST['agregar'])){
    $nombre = $_POST['nombre'];
    $sku = $_POST['sku'];
    $descripcion = $_POST['descripcion'];
    $idCategoria = $_POST['idCategoria'];
    $precio = $_POST['precio'];
    $unidadMedida = $_POST['unidadMedida'];
    $stockMinimo = $_POST['stockMinimo'];

    //Validacion de stock y productos
    if($stockMinimo < 0){
        $mensaje = "El stock mínimo no puede ser negativo.";
        $tipoMensaje = "error";
    } elseif($producto->skuExiste($sku)){
        $mensaje = "El SKU ya existe, elige otro.";
        $tipoMensaje = "error";
    } else {
        $producto->agregar($nombre, $sku, $descripcion, $idCategoria, $precio, $unidadMedida, $stockMinimo);
        $mensaje = "Producto agregado correctamente.";
        $tipoMensaje = "success";
    }
}

//Editar producto
if(isset($_POST['editar'])){
    $id = $_POST['idProducto'];
    $nombre = $_POST['nombre'];
    $sku = $_POST['sku'];
    $idCategoria = $_POST['idCategoria'];
    $precio = $_POST['precio'];
    $unidadMedida = $_POST['unidadMedida'];
    $stockMinimo = $_POST['stockMinimo'];

    if($stockMinimo < 0){
        $mensaje = "El stock mínimo no puede ser negativo.";
        $tipoMensaje = "error";
    } elseif($producto->skuExiste($sku, $id)){
        $mensaje = "El SKU ya existe, elige otro.";
        $tipoMensaje = "error";
    } else {
        $producto->editar($id, $nombre, $sku, '', $idCategoria, $precio, $unidadMedida, $stockMinimo);
        $mensaje = "Producto editado correctamente.";
        $tipoMensaje = "success";
    }
}

// Eliminar producto
if(isset($_GET['eliminar'])){
    $producto->eliminar($_GET['eliminar']);
    $mensaje = "Producto eliminado.";
    $tipoMensaje = "success";
}

//Lista de los productos
$productos = $producto->listar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Productos</title>
<link rel="stylesheet" href="css/productos.css">
<style>

</style>
</head>
<body>

<h2>Productos</h2>

<?php if($mensaje): ?>
<div class="toast <?= $tipoMensaje ?>" id="toast"><?= $mensaje ?></div>
<script>
    const toast = document.getElementById('toast');
    toast.style.display = 'block';
    setTimeout(() => { toast.style.display = 'none'; }, 3000);
</script>
<?php endif; ?>

<h3 class="titulo-agregar">Agregar Producto</h3>
<form method="post" class="form-agregar">
    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="text" name="sku" placeholder="SKU" required>
    <input type="text" name="descripcion" placeholder="Descripción" required>
    <select name="idCategoria" required>
        <?php foreach($categorias as $c){ ?>
            <option value="<?= $c['idCategoria'] ?>"><?= $c['nombre'] ?></option>
        <?php } ?>
    </select>
    <input type="number" step="0.01" name="precio" placeholder="Precio" required>
    <input type="text" name="unidadMedida" placeholder="Unidad de medida" required>
    <input type="number" name="stockMinimo" min="0" placeholder="Stock mínimo" required>
    <button type="submit" name="agregar">Agregar</button>
</form>

<a href="index.php" class="btn-regresar">Regresar</a>

<h3>Listado de Productos</h3>
<table class="tabla-productos">
<tr>
    <th>ID</th><th>Nombre</th><th>SKU</th><th>Categoría</th><th>Precio</th>
    <th>Unidad</th><th>Stock mínimo</th><th>Acciones</th>
</tr>

<?php foreach($productos as $p): ?>
<tr>
    <form method="post">
        <td><?= $p['idProducto'] ?>
            <input type="hidden" name="idProducto" value="<?= $p['idProducto'] ?>">
        </td>
        <td><input type="text" name="nombre" value="<?= $p['nombre'] ?>" required></td>
        <td><input type="text" name="sku" value="<?= $p['sku'] ?>" required></td>
        <td>
            <select name="idCategoria" required>
                <?php foreach($categorias as $c): ?>
                    <option value="<?= $c['idCategoria'] ?>" <?= $c['idCategoria']==$p['idCategoria']?'selected':'' ?>>
                        <?= $c['nombre'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </td>
        <td><input type="number" step="0.01" name="precio" value="<?= $p['precio'] ?>" required></td>
        <td><input type="text" name="unidadMedida" value="<?= $p['unidadMedida'] ?>" required></td>
        <td><input type="number" name="stockMinimo" min="0" value="<?= $p['stockMinimo'] ?>" required></td>
        <td>
            <button type="submit" name="editar" class="btn-editar">Editar</button>
            <a href="?eliminar=<?= $p['idProducto'] ?>" onclick="return confirm('Eliminar?')" class="btn-eliminar">Eliminar</a>
        </td>
    </form>
</tr>
<?php endforeach; ?>
</table>

<?php include 'includes/footer.php'; ?>
</body>
</html>
