<?php
session_start();
require("../conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 1) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET["id"];

$sql = "SELECT * FROM empresas WHERE id_empresa = ?";
$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$empresa = mysqli_fetch_assoc($resultado);

if (!$empresa) {
    die("Empresa no encontrada.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Empresa</title>
</head>

<body>

<h1>Editar Empresa</h1>

<form action="actualizar_empresa.php" method="POST">

<input type="hidden" name="id_empresa" value="<?php echo $empresa["id_empresa"]; ?>">

<p>
Nombre Empresa:<br>
<input type="text" name="nombre_empresa" value="<?php echo htmlspecialchars($empresa["nombre_empresa"]); ?>" required>
</p>

<p>
Correo:<br>
<input type="email" name="correo" value="<?php echo htmlspecialchars($empresa["correo"]); ?>">
</p>

<p>
Teléfono:<br>
<input type="text" name="telefono" value="<?php echo htmlspecialchars($empresa["telefono"]); ?>">
</p>

<p>
Dirección:<br>
<input type="text" name="direccion" value="<?php echo htmlspecialchars($empresa["direccion"]); ?>">
</p>

<p>
Descripción:<br>
<textarea name="descripcion"><?php echo htmlspecialchars($empresa["descripcion"]); ?></textarea>
</p>

<button type="submit">Actualizar Empresa</button>

</form>

<br>

<a href="empresas.php">Volver</a>

</body>
</html>