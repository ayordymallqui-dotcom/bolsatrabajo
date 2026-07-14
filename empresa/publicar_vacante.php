<?php
session_start();
require("../conexion.php");

if(!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 3){
    header("Location: ../login.php");
    exit;
}

if(isset($_POST["publicar"])){

$titulo=$_POST["titulo"];
$descripcion=$_POST["descripcion"];
$salario=$_POST["salario"];
$modalidad=$_POST["modalidad"];
$ubicacion=$_POST["ubicacion"];

$id_usuario=$_SESSION["id_usuario"];

/* Buscar la empresa del usuario */
$sql="SELECT id_empresa FROM empresas WHERE id_usuario=?";
$stmt=mysqli_prepare($conexion,$sql);
mysqli_stmt_bind_param($stmt,"i",$id_usuario);
mysqli_stmt_execute($stmt);
$res=mysqli_stmt_get_result($stmt);
$empresa=mysqli_fetch_assoc($res);

if($empresa){

$id_empresa=$empresa["id_empresa"];

$sql="INSERT INTO vacantes
(id_empresa,titulo,descripcion,salario,modalidad,ubicacion,estado,fecha_publicacion)
VALUES(?,?,?,?,? ?, 'Activa',NOW())";

$stmt=mysqli_prepare($conexion,$sql);
mysqli_stmt_bind_param($stmt,"issdss",
$id_empresa,
$titulo,
$descripcion,
$salario,
$modalidad,
$ubicacion);

mysqli_stmt_execute($stmt);

$mensaje="Vacante publicada correctamente.";

}

}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Publicar Vacante</title>
</head>

<body>

<h1>Publicar Vacante</h1>

<?php
if(isset($mensaje)){
echo "<p style='color:green'><b>$mensaje</b></p>";
}
?>

<form method="POST">

<p>Título</p>
<input type="text" name="titulo" required>

<br><br>

<p>Descripción</p>
<textarea name="descripcion" rows="6" cols="50" required></textarea>

<br><br>

<p>Salario</p>
<input type="number" step="0.01" name="salario" required>

<br><br>

<p>Modalidad</p>

<select name="modalidad">

<option>Presencial</option>

<option>Remoto</option>

<option>Híbrido</option>

</select>

<br><br>

<p>Ubicación</p>
<input type="text" name="ubicacion" required>

<br><br>

<button name="publicar">
Publicar Vacante
</button>

</form>

<br>

<a href="index.php">Volver al Panel</a>

</body>
</html>