<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Crear Estudiante</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<form action="crear.php" method="post">
    Nombre: <input type="text" name="nombre"><br>
    Correo: <input type="text" name="correo"><br>
    Carrera: <input type="text" name="carrera"><br>
    <input type="submit" value="Guardar">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $carrera = $_POST['carrera'];

    $sql = "INSERT INTO estudiantes (nombre, correo, carrera)
            VALUES ('$nombre', '$correo', '$carrera')";

    if ($conexion->query($sql)) {
        echo "Registro guardado correctamente. <a href='index.php'>Volver al listado</a>";
    } else {
        echo "Error: " . $conexion->error;
    }
}
?>

</body>
</html>

