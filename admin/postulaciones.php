<?php
session_start();
require("../conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 1) {
    header("Location: ../login.php");
    exit;
}

$sql = "SELECT
p.id_postulacion,
e.nombre_empresa,
v.titulo,
u.correo,
p.fecha_postulacion,
p.estado
FROM postulaciones p
INNER JOIN usuarios u ON p.id_usuario = u.id_usuario
INNER JOIN vacantes v ON p.id_vacante = v.id_vacante
INNER JOIN empresas e ON v.id_empresa = e.id_empresa
ORDER BY p.fecha_postulacion DESC";

$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Postulaciones</title>
</head>

<body>

<h1>Postulaciones</h1>

<table border="1" cellpadding="8">

<tr>
<th>ID</th>
<th>Egresado</th>
<th>Empresa</th>
<th>Vacante</th>
<th>Fecha</th>
<th>Estado</th>
<th>Acción</th>
</tr>

<?php while($fila=mysqli_fetch_assoc($resultado)){ ?>

<tr>

<td><?= $fila["id_postulacion"] ?></td>
<td><?= $fila["correo"] ?></td>
<td><?= $fila["nombre_empresa"] ?></td>
<td><?= $fila["titulo"] ?></td>
<td><?= $fila["fecha_postulacion"] ?></td>
<td><?= $fila["estado"] ?></td>

<td>
<a href="cambiar_estado.php?id=<?= $fila["id_postulacion"] ?>">Cambiar Estado</a>
</td>

</tr>

<?php } ?>

</table>

<br>

<a href="index.php">Volver</a>

</body>
</html>