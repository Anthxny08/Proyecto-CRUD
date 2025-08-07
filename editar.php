<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Editar Estudiante</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<?php
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $carrera = $_POST['carrera'];

    $sql = "UPDATE estudiantes SET nombre='$nombre', correo='$correo', carrera='$carrera' WHERE id=$id";
    if ($conexion->query($sql)) {
        echo "Registro actualizado. <a href='index.php'>Volver</a>";
    } else {
        echo "Error: " . $conexion->error;
    }
} else {
    $res = $conexion->query("SELECT * FROM estudiantes WHERE id=$id");
    $data = $res->fetch_assoc();
?>
<form method="post">
    Nombre: <input type="text" name="nombre" value="<?= $data['nombre'] ?>"><br>
    Correo: <input type="text" name="correo" value="<?= $data['correo'] ?>"><br>
    Carrera: <input type="text" name="carrera" value="<?= $data['carrera'] ?>"><br>
    <input type="submit" value="Actualizar">
</form>
<?php } ?>

</body>
</html>
