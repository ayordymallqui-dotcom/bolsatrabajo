<?php
session_start();

if(!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 3){
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Panel de la Empresa</title>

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
padding:35px;
text-align:center;
color:white;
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

header h1{
font-size:42px;
margin-bottom:10px;
}

header p{
font-size:18px;
}

/* CONTENIDO */

.contenedor{

width:90%;
max-width:1100px;

margin:50px auto;

display:grid;

grid-template-columns:repeat(auto-fit,minmax(300px,1fr));

gap:30px;

}

.card{

background:white;

border-radius:18px;

padding:35px;

text-align:center;

box-shadow:0 10px 25px rgba(0,0,0,.08);

transition:.3s;

}

.card:hover{

transform:translateY(-8px);

}

.card i{

font-size:65px;

color:#005baa;

margin-bottom:20px;

}

.card h2{

color:#003f87;

margin-bottom:15px;

}

.card p{

color:#666;

line-height:1.6;

margin-bottom:25px;

}

.btn{

display:inline-block;

background:#ff8c00;

color:white;

padding:13px 28px;

border-radius:10px;

text-decoration:none;

font-weight:bold;

transition:.3s;

}

.btn:hover{

background:#e67600;

}

.salir{

text-align:center;

margin:45px;

}

.salir a{

background:#dc3545;

color:white;

padding:14px 25px;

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

<h1>Panel de la Empresa</h1>

<p>Bienvenido <b><?= $_SESSION["nombres"] ?></b></p>

</header>

<div class="contenedor">

<div class="card">

<i class="fas fa-briefcase"></i>

<h2>Publicar Vacante</h2>

<p>
Publica nuevas oportunidades laborales para los egresados del
Instituto Manuel Seoane Corrales.
</p>

<a href="publicar_vacante.php" class="btn">

Publicar Vacante

</a>

</div>

<div class="card">

<i class="fas fa-users"></i>

<h2>Ver Postulantes</h2>

<p>
Consulta los egresados que postularon a tus vacantes y revisa sus perfiles.
</p>

<a href="postulantes.php" class="btn">

Ver Postulantes

</a>

</div>
<div class="card">

<i class="fas fa-building"></i>

<h2>Mi Empresa</h2>

<p>
Actualiza la información de tu empresa, dirección, teléfono, correo y logo.
</p>

<a href="mi_empresa.php" class="btn">

Editar Empresa

</a>

</div>
<div class="card">

<i class="fas fa-list"></i>

<h2>Mis Vacantes</h2>

<p>
Visualiza todas las vacantes que has publicado, edítalas o desactívalas.
</p>

<a href="mis_vacantes.php" class="btn">

Ver Vacantes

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