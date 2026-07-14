<?php
session_start();
require("../conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 2) {
    header("Location: ../login.php");
    exit;
}

if(isset($_GET["id_empresa"])){

    $id_empresa = intval($_GET["id_empresa"]);

    $sql = "SELECT
            v.*,
            e.nombre_empresa
            FROM vacantes v
            INNER JOIN empresas e
            ON v.id_empresa = e.id_empresa
            WHERE v.estado='Activa'
            AND v.id_empresa = $id_empresa
            ORDER BY v.fecha_publicacion DESC";

}else{

    $sql = "SELECT
            v.*,
            e.nombre_empresa
            FROM vacantes v
            INNER JOIN empresas e
            ON v.id_empresa = e.id_empresa
            WHERE v.estado='Activa'
            ORDER BY v.fecha_publicacion DESC";

}

$resultado = mysqli_query($conexion,$sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Vacantes Disponibles</title>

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

header h1{

    font-size:40px;
    margin-bottom:10px;

}

header p{

    font-size:18px;

}

.volver{

    position:absolute;
    left:30px;
    top:35px;
    color:white;
    text-decoration:none;
    font-weight:bold;

}

.contenedor{

    width:92%;
    max-width:1200px;
    margin:40px auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(340px,1fr));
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
    transform:translateY(-8px);

}

.empresa{

    display:inline-block;
    background:#005baa;
    color:white;
    padding:8px 18px;
    border-radius:30px;
    font-size:14px
    margin-bottom:18px;

}

.card h2{
    color:#003f87;
    margin-bottom:20px;

}

.info{
    display:flex;
    flex-direction:column;
    gap:10px;
    color:#555;
    margin-bottom:25px;
    }

.info i{
    color:#ff8c00;
    width:25px;

}

.btn{
    display:block;
    text-align:center;
    background:#ff8c00;
    padding:14px;
    color:white;
    text-decoration:none;
    border-radius:10px;
    font-weight:bold;
    transition:.3s;

}

.btn:hover{
    background:#e67600;
}

.mensaje-ok{
    width:90%;
    margin:30px auto;
    background:#d4edda;
    padding:15px;
    border-radius:10px;
    color:#155724;
    font-weight:bold;

}

.mensaje-error{
    width:90%;
    margin:30px auto;
    background:#f8d7da;
    padding:15px;
    border-radius:10px;
    color:#721c24;
    font-weight:bold;

}

.menu{
    text-align:center;
    margin:40px;

}

.menu a{
    text-decoration:none;
    background:#005baa;
    color:white;
    padding:12px 22px;
    border-radius:8px;
    margin:10px;
    display:inline-block;

}

.menu a:hover{
    background:#00458c;
}
.logo{
    position:absolute;
    left:130px;
    top:22px;
    display:flex;
    align-items:center;
    gap:12px;
}

.logo img{
    width:60px;
    height:60px;
}

.logo-texto span{
    display:block;
    color:white;
    font-size:18px;
    font-weight:bold;
    line-height:1.1;
}
.logo-texto{
    display: flex;
    flex-direction: column;
    line-height: 1;
}
</style>

</head>

<body>

<header>

<a href="../index.php" class="volver">
    <i class="fas fa-arrow-left"></i> Inicio
</a>
<div class="logo">
    <img src="../img/logo.png" alt="Logo">
    <div class="logo-texto">
        <span>Conecta</span>
         <span>Seoane</span>
    </div>
</div>

<h1>Vacantes Disponibles</h1>
<p>Bolsa Laboral - Conecta Seoane</p>

</header>

<?php

if(isset($_GET["mensaje"])){

if($_GET["mensaje"]=="ok"){

echo "<div class='mensaje-ok'>
✔ Postulación realizada correctamente.
</div>";

}

if($_GET["mensaje"]=="ya"){

echo "<div class='mensaje-error'>
⚠ Ya postulaste a esta vacante.
</div>";

}

}

?>

<div class="contenedor">

<?php while($fila=mysqli_fetch_assoc($resultado)){ ?>

<div class="card">

<div class="empresa">

<?= $fila["nombre_empresa"] ?>

</div>

<h2>

<?= $fila["titulo"] ?>

</h2>

<div class="info">

<div>
<i class="fas fa-location-dot"></i>

<?= $fila["ubicacion"] ?>

</div>

<div>
<i class="fas fa-money-bill-wave"></i>

S/ <?= number_format($fila["salario"],2) ?>

</div>

<div>
<i class="fas fa-briefcase"></i>

<?= $fila["modalidad"] ?>

</div>

</div>

<a class="btn" href="postular.php?id=<?= $fila["id_vacante"] ?>">

<i class="fas fa-paper-plane"></i>

Postular Ahora

</a>

</div>

<?php } ?>

</div>

<div class="menu">

<a href="mis_postulaciones.php">

<i class="fas fa-file"></i>

Mis Postulaciones

</a>

<a href="index.php">

<i class="fas fa-house"></i>

Panel del Egresado

</a>

</div>

</body>
</html>