<?php
include("../../conexion.php");
$id = $_GET['id'];

$usuario = mysqli_fetch_assoc(
    mysqli_query($conexion, "SELECT * FROM usuarios WHERE id=$id")
);
?>

<form method="POST">
    <input type="text" name="nombre" value="<?= $usuario['nombre'] ?>">
    <input type="email" name="correo" value="<?= $usuario['correo'] ?>">
    <button type="submit">Actualizar</button>
</form>

<?php
if ($_POST) {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];

    mysqli_query($conexion, 
        "UPDATE usuarios SET nombre='$nombre', correo='$correo' WHERE id=$id"
    );
    header("Location: listar.php");
}
?>
