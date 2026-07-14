<?php
session_start();
require("../conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 1) {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Agregar Empresa</title>
</head>

<body>

<h1>Registrar Empresa</h1>

<form action="guardar_empresa.php" method="POST">

<p>
Nombre de la empresa:<br>
<input type="text" name="nombre_empresa" required>
</p>

<p>
Correo:<br>
<input type="email" name="correo" required>
</p>

<p>
Teléfono:<br>
<input type="text" name="telefono" required>
</p>

<p>
Dirección:<br>
<input type="text" name="direccion">
</p>

<p>
Descripción:<br>
<textarea name="descripcion" rows="5" cols="40"></textarea>
</p>

<button type="submit">Guardar Empresa</button>

</form>

<br>

<a href="empresas.php">← Volver</a>

</body>
</html>