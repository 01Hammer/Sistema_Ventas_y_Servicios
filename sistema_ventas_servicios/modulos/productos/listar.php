<?php include("../../conexion.php"); ?>

<a href="crear.php">Nuevo producto</a>

<table border="1">
<tr>
    <th>Producto</th>
    <th>Precio</th>
    <th>Acciones</th>
</tr>

<?php
$consulta = mysqli_query($conexion, "SELECT * FROM productos");
while ($p = mysqli_fetch_assoc($consulta)) {
?>
<tr>
    <td><?= $p['nombre'] ?></td>
    <td><?= $p['precio'] ?></td>
    <td>
        <a href="actualizar.php?id=<?= $p['id'] ?>">Editar</a>
        <a href="eliminar.php?id=<?= $p['id'] ?>">Eliminar</a>
    </td>
</tr>
<?php } ?>
</table>
