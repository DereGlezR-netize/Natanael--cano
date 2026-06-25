<?php

$servidor = "sql201.infinityfree.com";
$usuario = "if0_42266152";
$password = "Nata500O";
$bd = "f0_42266152_XXX";

$conexion = mysqli_connect(
    $servidor,
    $usuario,
    $password,
    $bd
);

if(!$conexion){
    die("Error de conexión");
}

?>