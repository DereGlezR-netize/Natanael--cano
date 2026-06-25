<div class="contenedor">

<h2>Registro de Fans</h2>

<form action="guardar.php" method="POST">

<input
type="text"
name="nombre"
placeholder="Nombre"
required>

<br><br>

<input
type="text"
name="favorita"
placeholder="Canción favorita"
required>

<br><br>

<button type="submit">
Registrar Fan
</button>

</form>

<?php
include("conexion.php");

$sql = "SELECT * FROM fans";
$resultado = mysqli_query($conexion,$sql);

while($fila = mysqli_fetch_assoc($resultado)){
?>
<div class="registro">
    <strong>ID:</strong> <?php echo $fila['id']; ?><br>
    <strong>Nombre:</strong> <?php echo $fila['nombre']; ?><br>
    <strong>Canción favorita:</strong> <?php echo $fila['cancion_favorita']; ?>
</div>
<?php
}
?>

</div>