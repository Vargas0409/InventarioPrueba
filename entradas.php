<?php
include 'includes/conexion.php';
include 'classes/Inventario.php';
include 'classes/Producto.php';

$inventario = new Inventario($conn);
$producto = new Producto($conn);
$productos = $producto->listar();

$msg = "";

// Registrar entrada
if($_SERVER['REQUEST_METHOD']=="POST"){
    $idProducto = $_POST['idProducto'];
    $cantidad = $_POST['cantidad'];
    $nota = $_POST['nota'];
    $fecha = $_POST['fecha'];
    if($inventario->registrarEntrada($idProducto, $cantidad, $nota, $fecha)){
        $msg = "Entrada registrada correctamente.";
    } else {
        $msg = "Error al registrar la entrada. Verifica la cantidad.";
    }
}
?>

<h2 class="titulo-principal">Registrar Entrada</h2>
<link rel="stylesheet" href="css/entradas.css">

<?php if($msg != ""){ ?>
<p class="mensaje"><?= $msg ?></p>
<?php } ?>

<div class="form-container">
<form class="form-entrada" method="post">
    <label>Producto:</label>
    <select name="idProducto" required>
        <?php foreach($productos as $p){ ?>
            <option value="<?= $p['idProducto'] ?>"><?= $p['nombre'] ?> (<?= $p['sku'] ?>)</option>
        <?php } ?>
    </select>

    <label>Cantidad:</label>
    <input type="number" name="cantidad" min="1" required>

    <label>Nota:</label>
    <input type="text" name="nota">

    <label>Fecha:</label>
    <input type="date" name="fecha" required>

    <button type="submit">Registrar</button>
</form>
</div>

<a class="btn-regresar" href="index.php">Regresar</a>
<?php include 'includes/footer.php'; ?>