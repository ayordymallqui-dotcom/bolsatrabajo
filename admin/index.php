<?php
session_start();

if(!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 1){
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Panel Administrador</title>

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

/* HEADER */

header{
background:linear-gradient(90deg,#005baa,#1b75bc);
color:white;
padding:35px;
text-align:center;
position:relative;
}

.volver{
position:absolute;
left:30px;
top:38px;
color:white;
text-decoration:none;
font-weight:bold;
font-size:17px;
}

.volver:hover{
color:#ffb347;
}

.logo{
position:absolute;
left:150px;
top:18px;
display:flex;
align-items:center;
gap:12px;
}

.logo img{
width:65px;
height:65px;
object-fit:contain;
}

.logo-texto{
display:flex;
flex-direction:column;
line-height:1;
}

.logo-texto span{
color:white;
font-size:20px;
font-weight:bold;
}

/* CONTENIDO */

.contenedor{
width:92%;
max-width:1200px;
margin:50px auto;
display:grid;
grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
gap:25px;
}

.card{
background:white;
padding:30px;
border-radius:18px;
text-align:center;
box-shadow:0 10px 25px rgba(0,0,0,.08);
transition:.3s;
}

.card:hover{
transform:translateY(-8px);
}

.card i{
font-size:60px;
color:#005baa;
margin-bottom:20px;
}

.card h2{
color:#003f87;
margin-bottom:15px;
}

.card p{
color:#666;
margin-bottom:25px;
line-height:1.5;
}

.btn{
display:inline-block;
padding:13px 28px;
background:#ff8c00;
color:white;
text-decoration:none;
border-radius:10px;
font-weight:bold;
transition:.3s;
}

.btn:hover{
background:#e67600;
}

.salir{
text-align:center;
margin:40px;
}

.salir a{
background:#dc3545;
color:white;
padding:14px 26px;
border-radius:10px;
text-decoration:none;
font-weight:bold;
}

.salir a:hover{
background:#b52b37;
}

</style>

</head>

<body>

<header>

<a href="../index.php" class="volver">
<i class="fas fa-arrow-left"></i>
Inicio
</a>

<div class="logo">

<img src="../img/logo.png" alt="Logo">

<div class="logo-texto">
<span>Conecta</span>
<span>Seoane</span>
</div>

</div>

<h1>Panel del Administrador</h1>

<p>Bienvenido <b><?= $_SESSION["nombres"] ?></b></p>

</header>

<div class="contenedor">

<div class="card">

<i class="fas fa-users"></i>

<h2>Usuarios</h2>

<p>Administra los usuarios registrados del sistema.</p>

<a href="usuarios.php" class="btn">
Administrar
</a>

</div>

<div class="card">

<i class="fas fa-building"></i>

<h2>Empresas</h2>

<p>Gestiona las empresas registradas y sus datos.</p>

<a href="empresas.php" class="btn">
Administrar
</a>

</div>

<div class="card">

<i class="fas fa-briefcase"></i>

<h2>Vacantes</h2>

<p>Consulta y administra todas las ofertas laborales.</p>

<a href="vacantes.php" class="btn">
Administrar
</a>

</div>

<div class="card">

<i class="fas fa-file-signature"></i>

<h2>Postulaciones</h2>

<p>Revisa las postulaciones realizadas por los egresados.</p>

<a href="postulaciones.php" class="btn">
Administrar
</a>

</div>

</div>

<div class="salir">

<a href="../logout.php">

<i class="fas fa-right-from-bracket"></i>

Cerrar sesión

</a>

</div>

</body>

</html>