<?php
session_start();
require("conexion.php");

$sql = "SELECT * FROM empresas ORDER BY nombre_empresa ASC";
$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Empresas Aliadas</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#f4f7fb;
}

header{
background:linear-gradient(90deg,#1d4ed8,#4f46e5);
color:white;
padding:35px;
text-align:center;
}

header h1{
font-size:36px;
margin-bottom:10px;
}

header p{
font-size:18px;
opacity:.9;
}

header{
background:linear-gradient(90deg,#005baa,#1b75bc);
color:white;
padding:35px;
text-align:center;
position:relative;
}

.logo-conecta{
position:absolute;
left:150px;
top:18px;
display:flex;
align-items:center;
gap:12px;
}

.logo-conecta img{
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
.contenedor{
width:90%;
max-width:1200px;
margin:40px auto;
display:grid;
grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
gap:25px;
}

.card{
background:white;
border-radius:15px;
padding:25px;
box-shadow:0 10px 25px rgba(0,0,0,.08);
transition:.3s;
}

.card:hover{
transform:translateY(-6px);
}

.logo{
width:70px;
height:70px;
background:#2563eb;
border-radius:50%;
display:flex;
align-items:center;
justify-content:center;
font-size:28px;
color:white;
font-weight:bold;
margin-bottom:20px;
}

.card h2{
color:#1d4ed8;
margin-bottom:15px;
}

.card p{
margin:8px 0;
color:#555;
}

.btn{
display:inline-block;
margin-top:18px;
padding:12px 22px;
background:#ff6b00;
color:white;
text-decoration:none;
border-radius:8px;
font-weight:bold;
}

.btn:hover{
background:#e45f00;
}

.volver{
position:absolute;
left:30px;
top:38px;
color:white;
text-decoration:none;
font-weight:bold;
font-size:17px;
transition:.3s;
}

.volver:hover{
color:#ffb347;
}

</style>

</head>

<body>

<header>

<header>


<div class="logo-conecta">

    <img src="img/logo.png" alt="Logo">

    <div class="logo-texto">
        <span>Conecta</span>
        <span>Seoane</span>
    </div>

</div>

<h1>Empresas Aliadas</h1>

<p>Conoce las empresas que publican ofertas laborales en Conecta Seoane.</p>

</header>

</header>

<a class="volver" href="index.php">
← Volver al inicio
</a>

<div class="contenedor">

<?php while($empresa=mysqli_fetch_assoc($resultado)){ ?>

<div class="card">

<div class="logo">
<?= strtoupper(substr($empresa["nombre_empresa"],0,1)); ?>
</div>

<h2><?= $empresa["nombre_empresa"]; ?></h2>

<p><strong>Correo:</strong> <?= $empresa["correo"]; ?></p>

<?php if(!empty($empresa["direccion"])){ ?>
<p><strong>Dirección:</strong> <?= $empresa["direccion"]; ?></p>
<?php } ?>

<a class="btn" href="egresado/vacantes.php?id_empresa=<?= $empresa["id_empresa"] ?>">
    Ver Vacantes
</a>

</div>

<?php } ?>

</div>

</body>

</html>