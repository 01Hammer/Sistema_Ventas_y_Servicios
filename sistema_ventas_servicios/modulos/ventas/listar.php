<?php include("../../conexion.php"); ?>

<a href="crear.php">Nueva venta</a>

<table border="1">
<tr>
    <th>Producto</th>
    <th>Cantidad</th>
    <th>Total</th>
    <th>Acciones</th>
</tr>

<?php
$consulta = mysqli_query($conexion, "SELECT * FROM ventas");
while ($v = mysqli_fetch_assoc($consulta)) {
?>
<tr>
    <td><?= $v['producto'] ?></td>
    <td><?= $v['cantidad'] ?></td>
    <td><?= $v['total'] ?></td>
    <td>
        <a href="actualizar.php?id=<?= $v['id'] ?>">Editar</a>
        <a href="eliminar.php?id=<?= $v['id'] ?>">Eliminar</a>
    </td>
</tr>
<?php } ?>
</table>
