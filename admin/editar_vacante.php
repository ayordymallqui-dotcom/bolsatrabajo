<?php
session_start();
require("../conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 1) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET["id"];

$sql = "SELECT * FROM vacantes WHERE id_vacante=?";
$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$vacante = mysqli_fetch_assoc($resultado);

$empresas = mysqli_query($conexion, "SELECT id_empresa,nombre_empresa FROM empresas ORDER BY nombre_empresa");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Vacante</title>
</head>

<body>

<h1>Editar Vacante</h1>

<form action="actualizar_vacante.php" method="POST">

<input type="hidden" name="id_vacante" value="<?php echo $vacante["id_vacante"]; ?>">

<p>
Empresa:<br>

<select name="id_empresa">

<?php while($empresa=mysqli_fetch_assoc($empresas)){ ?>

<option
value="<?php echo $empresa["id_empresa"]; ?>"
<?php if($empresa["id_empresa"]==$vacante["id_empresa"]) echo "selected"; ?>>

<?php echo $empresa["nombre_empresa"]; ?>

</option>

<?php } ?>

</select>

</p>

<p>
Título:<br>
<input
type="text"
name="titulo"
value="<?php echo $vacante["titulo"]; ?>"
required>
</p>

<p>
Descripción:<br>
<textarea name="descripcion"><?php echo $vacante["descripcion"]; ?></textarea>
</p>

<p>
Salario (S/):<br>
<input
type="number"
step="0.01"
name="salario"
value="<?php echo $vacante["salario"]; ?>">
</p>

<p>
Modalidad:<br>

<select name="modalidad">

<option value="Presencial" <?php if($vacante["modalidad"]=="Presencial") echo "selected"; ?>>Presencial</option>

<option value="Remoto" <?php if($vacante["modalidad"]=="Remoto") echo "selected"; ?>>Remoto</option>

<option value="Híbrido" <?php if($vacante["modalidad"]=="Híbrido") echo "selected"; ?>>Híbrido</option>

</select>

</p>

<p>
Ubicación:<br>
<input
type="text"
name="ubicacion"
value="<?php echo $vacante["ubicacion"]; ?>">
</p>

<p>
Fecha de cierre:<br>
<input
type="date"
name="fecha_cierre"
value="<?php echo $vacante["fecha_cierre"]; ?>">
</p>

<button type="submit">
Actualizar
</button>

</form>

<br>

<a href="vacantes.php">Volver</a>

</body>
</html>