<?php include("../../conexion.php"); ?>

<form method="POST">
    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="email" name="correo" placeholder="Correo" required>
    <button type="submit">Guardar</button>
</form>

<?php
if ($_POST) {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];

    mysqli_query($conexion, "INSERT INTO usuarios VALUES (NULL,'$nombre','$correo')");
    header("Location: listar.php");
}
?>
