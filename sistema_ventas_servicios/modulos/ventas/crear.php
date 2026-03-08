<?php include("../../conexion.php"); ?>

<form method="POST">
    <input type="text" name="producto" placeholder="Producto" required>
    <input type="number" name="cantidad" placeholder="Cantidad" required>
    <input type="number" step="0.01" name="total" placeholder="Total" required>
    <button type="submit">Guardar</button>
</form>

<?php
if ($_POST) {
    $producto = $_POST['producto'];
    $cantidad = $_POST['cantidad'];
    $total = $_POST['total'];

    mysqli_query($conexion, "INSERT INTO ventas VALUES (NULL,'$producto','$cantidad','$total')");
    header("Location: listar.php");
}
?>
