<?php
session_start();
require("../conexion.php");

if(!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"]!=2){
    header("Location: ../login.php");
    exit;
}

$id_usuario=$_SESSION["id_usuario"];

$sql="
SELECT
v.titulo,
e.nombre_empresa,
p.estado,
p.fecha_postulacion

FROM postulaciones p

INNER JOIN vacantes v
ON p.id_vacante=v.id_vacante

INNER JOIN empresas e
ON v.id_empresa=e.id_empresa

WHERE p.id_usuario=?

ORDER BY p.fecha_postulacion DESC
";

$stmt=mysqli_prepare($conexion,$sql);
mysqli_stmt_bind_param($stmt,"i",$id_usuario);
mysqli_stmt_execute($stmt);

$resultado=mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Mis Postulaciones</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#eef3fb;
}

header{
background:linear-gradient(90deg,#005baa,#1b75bc);
padding:35px;
color:white;
text-align:center;
position:relative;
}

.volver{
position:absolute;
left:25px;
top:35px;
color:white;
text-decoration:none;
font-weight:bold;
}

.logo{
position:absolute;
left:130px;
top:20px;
display:flex;
align-items:center;
gap:10px;
}

.logo img{
width:60px;
}

.logo-texto span{
display:block;
font-weight:bold;
font-size:18px;
line-height:1;
color:white;
}

header h1{
font-size:42px;
margin-bottom:10px;
}

header p{
font-size:18px;
}

.contenedor{
width:90%;
max-width:1200px;
margin:40px auto;
display:grid;
gap:25px;
}

.card{
background:white;
border-radius:18px;
padding:25px;
box-shadow:0 10px 25px rgba(0,0,0,.08);
transition:.3s;
}

.card:hover{
transform:translateY(-5px);
}

h2{
color:#005baa;
margin-bottom:15px;
}

.info{
display:flex;
flex-direction:column;
gap:12px;
color:#555;
margin-bottom:20px;
}

.info i{
color:#ff8c00;
width:22px;
}

.estado{
display:inline-block;
padding:10px 18px;
border-radius:30px;
font-weight:bold;
margin-top:15px;
}

.enviado{
background:#fff3cd;
color:#856404;
}

.revisado{
background:#cce5ff;
color:#004085;
}

.aprobado{
background:#d4edda;
color:#155724;
}

.rechazado{
background:#f8d7da;
color:#721c24;
}

.fecha{
margin-top:15px;
color:#777;
}

.menu{
text-align:center;
margin:40px;
}

.menu a{
display:inline-block;
text-decoration:none;
background:#005baa;
color:white;
padding:14px 24px;
border-radius:8px;
margin:10px;
font-weight:bold;
}

.menu a:hover{
background:#00458c;
}

</style>

</head>

<body>

<header>

<a href="index.php" class="volver">
<i class="fas fa-arrow-left"></i> Panel
</a>

<div class="logo">

<img src="../img/logo.png">

<div class="logo-texto">
<span>Conecta</span>
<span>Seoane</span>
</div>

</div>

<h1>Mis Postulaciones</h1>

<p>Consulta el estado de tus postulaciones</p>

</header>

<div class="contenedor">

<?php while($fila=mysqli_fetch_assoc($resultado)){ ?>

<div class="card">

<h2><?= $fila["titulo"] ?></h2>

<div class="info">

<div>
<i class="fas fa-building"></i>
<?= $fila["nombre_empresa"] ?>
</div>

<div>
<i class="fas fa-calendar"></i>
<?= $fila["fecha_postulacion"] ?>
</div>

</div>

<?php

$clase="enviado";

if($fila["estado"]=="Revisado") $clase="revisado";
if($fila["estado"]=="Aprobado") $clase="aprobado";
if($fila["estado"]=="Rechazado") $clase="rechazado";

?>

<span class="estado <?= $clase ?>">

<?= $fila["estado"] ?>

</span>

</div>

<?php } ?>

</div>

<div class="menu">

<a href="vacantes.php">
<i class="fas fa-briefcase"></i>
Ver Vacantes
</a>

<a href="index.php">
<i class="fas fa-house"></i>
Panel del Egresado
</a>

</div>

</body>
</html>