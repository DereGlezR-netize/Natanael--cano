<?php

include("conexion.php");

$nombre = $_POST["nombre"];
$favorita = $_POST["favorita"];

$sql = "INSERT INTO fans(nombre, cancion_favorita)
VALUES('$nombre','$favorita')";

mysqli_query($conexion,$sql);

header("Location: index.php");
exit();

?>