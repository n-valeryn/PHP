<?php

session_start();
if (!isset($_SESSION["user_loggeado"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
<body>

<?php include_once "partials/header.php"; ?>
    
<h2>Bienvenid@, <?= $_SESSION["user_loggeado"];?></h2>

<h3>Rol: <?= $_SESSION["user_rol"] ; ?></h3>


<section class="funciones">

<a class="capsula" href="f-editar-data.php">Editar datos personales</a>
<a class="capsula" href="f-elegir-horario.php">Elegir horario</a>

<?php
if ($_SESSION["user_rol"]=="ADMIN"): ?>

<a class="capsula" href="f-crear-rutina.php">Crear rutina de ejercicios</a>
<a class="capsula" href="f-crear-horarios.php">Crear horarios</a>
<a class="capsula" href="f-editar-user-data.php">Editar datos personales de usuario</a>
<a class="capsula" href="f-asignar-rutina.php">Asignar rutina a usuario</a>
<a class="capsula" href="f-asignar-horario.php">Asignar horario a usuario</a>
</section>

<?php else: ?>
</section>
<?php endif; ?>

</body>
</html>

<!-- 
Los enlaces y las imágenes (href, src, action) los resuelve el navegador,
  y lo hace desde la URL de la página que está viendo, 
  no desde el archivo PHP donde está escrito el código. 
  En cambio, los include y require los resuelve PHP en el servidor.

Por eso header.php se puede incluir desde cualquier sitio, 
pero lo que genera (<a href="index.php">) acaba pegado en la página que lo incluyó.
     -->