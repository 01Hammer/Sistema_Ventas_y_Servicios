<?php
include("../../conexion.php");
$id = $_GET['id'];

$venta = mysqli_fetch_assoc(
    mysqli_query($conexion, "SELECT * FROM ventas WHERE id=$id")
);
?>

<form method="POST">
    <input type="text" name="producto" value="<?= $venta['producto'] ?>">
    <input type="number" name="cantidad" value="<?= $venta['cantidad'] ?>">
    <input type="number" step="0.01" name="total" value="<?= $venta['total'] ?>">
    <button type="submit">Actualizar</button>
</form>

<?php
if ($_POST) {
    $producto = $_POST['producto'];
    $cantidad = $_POST['cantidad'];
    $total = $_POST['total'];

    mysqli_query($conexion, 
        "UPDATE ventas SET producto='$producto', cantidad='$cantidad', total='$total' WHERE id=$id"
    );
    header("Location: listar.php");
}
?>
