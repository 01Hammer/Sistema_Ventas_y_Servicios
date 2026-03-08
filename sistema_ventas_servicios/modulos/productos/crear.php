<?php include("../../conexion.php"); ?>

<form method="POST">
    <input type="text" name="nombre" placeholder="Producto" required>
    <input type="number" step="0.01" name="precio" placeholder="Precio" required>
    <button type="submit">Guardar</button>
</form>

<?php
if ($_POST) {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];

    mysqli_query($conexion, "INSERT INTO productos VALUES (NULL,'$nombre','$precio')");
    header("Location: listar.php");
}
?>
