<?php
session_start();
require("../conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 1) {
    header("Location: ../login.php");
    exit;
}

$empresas = mysqli_query($conexion, "SELECT id_empresa, nombre_empresa FROM empresas ORDER BY nombre_empresa");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Agregar Vacante</title>
</head>
<body>

<h1>Nueva Vacante</h1>

<form action="guardar_vacante.php" method="POST">

<p>
Empresa:<br>
<select name="id_empresa" required>

<?php while($empresa = mysqli_fetch_assoc($empresas)){ ?>

<option value="<?php echo $empresa["id_empresa"]; ?>">
<?php echo $empresa["nombre_empresa"]; ?>
</option>

<?php } ?>

</select>
</p>

<p>
Título:<br>
<input type="text" name="titulo" required>
</p>

<p>
Descripción:<br>
<textarea name="descripcion"></textarea>
</p>

<p>
Salario (S/):<br>
<input type="number" step="0.01" min="0" name="salario" placeholder="Ejemplo: 2500.00">
</p>

<p>
Modalidad:<br>
<select name="modalidad">
<option value="Presencial">Presencial</option>
<option value="Remoto">Remoto</option>
<option value="Híbrido">Híbrido</option>
</select>
</p>

<p>
Ubicación:<br>
<input type="text" name="ubicacion">
</p>

<p>
Fecha de cierre:<br>
<input type="date" name="fecha_cierre">
</p>

<button type="submit">Guardar Vacante</button>

</form>

<br>

<a href="vacantes.php">Volver</a>

</body>
</html>