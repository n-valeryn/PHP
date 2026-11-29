<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once "config.php";
include_once "data.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Catalogo</title>
    <link rel="icon" type="image/png" href="./img/favicon.png">
</head>
<body>
    <?php include_once "partials/header.php"; ?>
    <?php include_once "partials/nav.php"; ?>
    
    <?php include_once "partials/lista-catalogo.php"; ?>

<br>
<hr>
<?php include_once "./partials/footer.php"; ?>

</body>
</html>