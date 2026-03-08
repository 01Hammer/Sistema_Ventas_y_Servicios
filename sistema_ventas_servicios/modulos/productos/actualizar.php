<?php
include("../../conexion.php");
$id = $_GET['id'];

$producto = mysqli_fetch_assoc(
    mysqli_query($conexion, "SELECT * FROM productos WHERE id=$id")
);
?>

<form method="POST">
    <input type="text" name="nombre" value="<?= $producto['nombre'] ?>">
    <input type="number" step="0.01" name="precio" value="<?= $producto['precio'] ?>">
    <button type="submit">Actualizar</button>
</form>

<?php
if ($_POST) {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];

    mysqli_query($conexion, 
        "UPDATE productos SET nombre='$nombre', precio='$precio' WHERE id=$id"
    );
    header("Location: listar.php");
}
?>
