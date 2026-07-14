<?php
session_start();
require("../conexion.php");

if(!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"]!=2){
    header("Location: ../login.php");
    exit;
}

$id_usuario=$_SESSION["id_usuario"];

$sql="SELECT * FROM cvs WHERE id_usuario=$id_usuario";
$resultado=mysqli_query($conexion,$sql);
$cv=mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Mi Currículum</title>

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
text-align:center;
color:white;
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
font-size:18px;
font-weight:bold;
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
max-width:700px;
margin:50px auto;
}

.card{
background:white;
padding:40px;
border-radius:18px;
box-shadow:0 10px 25px rgba(0,0,0,.08);
text-align:center;
}

.icono{
font-size:80px;
color:#005baa;
margin-bottom:20px;
}

h2{
color:#005baa;
margin-bottom:20px;
}

p{
    font-size:18px;
    color: with;
    margin-bottom:25px;
}

input[type=file]{
width:100%;
padding:15px;
border:2px dashed #005baa;
border-radius:10px;
margin-bottom:25px;
}

.btn{
display:inline-block;
background:#ff8c00;
color:white;
padding:14px 28px;
border:none;
border-radius:10px;
font-size:16px;
font-weight:bold;
cursor:pointer;
text-decoration:none;
transition:.3s;
}

.btn:hover{
background:#e67600;
}

.menu{
text-align:center;
margin-top:40px;
}

.menu a{
display:inline-block;
background:#005baa;
color:white;
text-decoration:none;
padding:14px 25px;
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

<h1>Mi Currículum Vitae</h1>

<p>Gestiona tu CV profesional</p>

</header>

<div class="contenedor">

<div class="card">

<div class="icono">
<i class="fas fa-file-pdf"></i>
</div>

<?php if($cv){ ?>

<h2>Currículum registrado</h2>

<p>Tu CV ya fue cargado correctamente.</p>

<a class="btn" href="../uploads/<?= $cv["archivo"] ?>" target="_blank">
<i class="fas fa-eye"></i>
Ver CV
</a>

<?php }else{ ?>

<h2>Subir Currículum</h2>

<p>Solo se permiten archivos PDF.</p>

<form action="subir_cv.php" method="POST" enctype="multipart/form-data">

<input type="file" name="cv" accept=".pdf" required>

<button class="btn" type="submit">
<i class="fas fa-upload"></i>
Subir CV
</button>

</form>

<?php } ?>

</div>

<div class="menu">

<a href="vacantes.php">
<i class="fas fa-briefcase"></i>
Vacantes
</a>

<a href="mis_postulaciones.php">
<i class="fas fa-file"></i>
Mis Postulaciones
</a>

<a href="index.php">
<i class="fas fa-house"></i>
Panel del Egresado
</a>

</div>

</div>

</body>
</html>