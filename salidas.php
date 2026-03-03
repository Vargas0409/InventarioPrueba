<?php
include 'includes/conexion.php';
include 'classes/Inventario.php';
include 'classes/Producto.php';

$inventario = new Inventario($conn);
$producto = new Producto($conn);
$productos = $producto->listar();

$msg = "";

// Registrar salida
if($_SERVER['REQUEST_METHOD']=="POST"){
    $idProducto = $_POST['idProducto'];
    $cantidad = $_POST['cantidad'];
    $motivo = $_POST['motivo'];
    $fecha = $_POST['fecha'];

    if($inventario->registrarSalida($idProducto, $cantidad, $motivo, $fecha)){
        $msg = "Salida registrada correctamente.";
    } else {
        $msg = "Error al registrar la salida. Verifica la cantidad.";
    }
}
?>

<h2 class="titulo-principal">Registrar Salida</h2>
<link rel="stylesheet" href="css/salidas.css">

<?php if($msg != ""){ ?>
<p class="mensaje"><?= $msg ?></p>
<?php } ?>

<div class="form-container">
<form class="form-salida" method="post">
    <label>Producto:</label>
    <select name="idProducto" required>
        <?php foreach($productos as $p){ ?>
            <option value="<?= $p['idProducto'] ?>"><?= $p['nombre'] ?> (<?= $p['sku'] ?>)</option>
        <?php } ?>
    </select>

    <label>Cantidad:</label>
    <input type="number" name="cantidad" min="1" required>

    <label>Motivo:</label>
    <input type="text" name="motivo"  required>

    <label>Fecha:</label>
    <input type="date" name="fecha" required>

    <button type="submit">Registrar</button>
</form>
</div>

<a class="btn-regresar" href="index.php">Regresar</a>
<?php include 'includes/footer.php'; ?>