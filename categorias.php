<?php
include 'includes/conexion.php';
include 'classes/Categoria.php';

$categoria = new Categoria($conn);

// Agregar categoría
if(isset($_POST['agregar'])){
    $nombre = $_POST['nombre'];
    $categoria->agregar($nombre);
}

// Editar categoría
if(isset($_POST['editar'])){
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $categoria->editar($id,$nombre);
}

// Eliminar categoría
if(isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];
    $categoria->eliminar($id);
}

// Listar categorías
$categorias = $categoria->listar();
?>

<h2 class="titulo-principal">Categorías</h2>
<link rel="stylesheet" href="css/categorias.css">

<!-- Formulario para agregar nueva categoría -->
<div class="form-container">
<h3 class="subtitulo">Agregar Categoría</h3>
<form class="form-agregar" method="post">
    <input type="text" name="nombre" placeholder="Nombre de la categoría" required>
    <button type="submit" name="agregar">Agregar</button>
</form>
</div>

<a class="btn-regresar" href="index.php">Regresar</a>

<!-- Tabla de categorías -->
<h3 class="subtitulo">Listado de Categorías</h3>
<div class="tabla-container">
<table class="tabla-categorias">
<tr>
    <th>ID</th><th>Nombre</th><th>Acciones</th>
</tr>
<?php foreach($categorias as $c){ ?>
<tr>
    <td><?= $c['idCategoria'] ?></td>
    <td><?= $c['nombre'] ?></td>
    <td>
    <div class="acciones">
        <form method="post" class="form-inline">
            <input type="hidden" name="id" value="<?= $c['idCategoria'] ?>">
            <input type="text" name="nombre" value="<?= $c['nombre'] ?>" required>
            <button type="submit" name="editar">Editar</button>
        </form>
        <a href="?eliminar=<?= $c['idCategoria'] ?>" class="btn-eliminar" onclick="return confirm('Eliminar?')">Eliminar</a>
    </div>
</td>
</tr>
<?php } ?>
</table>
</div>

<?php include 'includes/footer.php'; ?>