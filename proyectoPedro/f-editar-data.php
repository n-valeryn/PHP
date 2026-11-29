<?php
session_start();
require_once "./data.php";

if (isset($_SESSION["user_loggeado"])){
    if ($_SESSION["user_rol"] != "ADMIN"){

        header("Location: ./index.php");
        exit();
    }
} else {
    header("Location: ./login.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar datos</title>
    <link rel="stylesheet" type="text/css" href="./styles.css">
</head>
<body>
    
    <?php include_once "partials/header.php";?>

    <h1>Usuarios</h1>
    <?php
    foreach ($usuarios as $u) {
        foreach ($u as $key => $value) {

        if ($u["rol"]!=="ADMIN"){
            echo $key .": ". $value;
            echo "<br>";
        }
        }
            echo "<br>";

    }?>
</body>
</html>