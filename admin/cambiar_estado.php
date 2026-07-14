<?php
session_start();
require("../conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 1) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET["id"];

$sql = "SELECT * FROM postulaciones WHERE id_postulacion=?";
$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$postulacion = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Cambiar Estado</title>
</head>

<body>

<h1>Cambiar Estado</h1>

<form action="guardar_estado.php" method="POST">

<input type="hidden" name="id_postulacion" value="<?= $postulacion["id_postulacion"] ?>">

<select name="estado">

<option value="En revisión" <?= $postulacion["estado"]=="En revisión"?"selected":"" ?>>En revisión</option>

<option value="Seleccionado" <?= $postulacion["estado"]=="Seleccionado"?"selected":"" ?>>Seleccionado</option>

<option value="Rechazado" <?= $postulacion["estado"]=="Rechazado"?"selected":"" ?>>Rechazado</option>

</select>

<br><br>

<button type="submit">
Guardar
</button>

</form>

</body>
</html>