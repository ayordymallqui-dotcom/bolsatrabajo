<?php
session_start();
require("../conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 1) {
    header("Location: ../login.php");
    exit;
}

$sql = "SELECT v.*, e.nombre_empresa
FROM vacantes v
INNER JOIN empresas e ON v.id_empresa = e.id_empresa
ORDER BY v.id_vacante DESC";

$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Vacantes</title>
</head>
<body>

<h1>Gestión de Vacantes</h1>

<a href="agregar_vacante.php">+ Nueva Vacante</a>

<br><br>

<table border="1" cellpadding="8">

<tr>
<th>ID</th>
<th>Empresa</th>
<th>Título</th>
<th>Modalidad</th>
<th>Ubicación</th>
<th>Estado</th>
<th>Acciones</th>
</tr>

<?php while($fila=mysqli_fetch_assoc($resultado)){ ?>

<tr>

<td><?= $fila["id_vacante"] ?></td>
<td><?= $fila["nombre_empresa"] ?></td>
<td><?= $fila["titulo"] ?></td>
<td><?= $fila["modalidad"] ?></td>
<td><?= $fila["ubicacion"] ?></td>
<td><?= $fila["estado"] ?></td>

<td>

<a href="editar_vacante.php?id=<?= $fila["id_vacante"] ?>">Editar</a>

|

<a href="eliminar_vacante.php?id=<?= $fila["id_vacante"] ?>" onclick="return confirm('¿Eliminar vacante?')">Eliminar</a>

</td>

</tr>

<?php } ?>

</table>

<br>

<a href="index.php">Volver</a>

</body>
</html>