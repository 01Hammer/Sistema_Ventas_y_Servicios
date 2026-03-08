<?php include("../../conexion.php"); ?>

<a href="crear.php">Nuevo usuario</a>

<table border="1">
<tr>
    <th>Nombre</th>
    <th>Correo</th>
    <th>Acciones</th>
</tr>

<?php
$consulta = mysqli_query($conexion, "SELECT * FROM usuarios");
while ($u = mysqli_fetch_assoc($consulta)) {
?>
<tr>
    <td><?= $u['nombre'] ?></td>
    <td><?= $u['correo'] ?></td>
    <td>
        <a href="actualizar.php?id=<?= $u['id'] ?>">Editar</a>
        <a href="eliminar.php?id=<?= $u['id'] ?>">Eliminar</a>
    </td>
</tr>
<?php } ?>
</table>
