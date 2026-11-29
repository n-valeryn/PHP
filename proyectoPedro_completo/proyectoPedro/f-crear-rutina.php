<?php
session_start();
require_once "./data.php";

if (isset($_SESSION["user_loggeado"])){
    if ($_SESSION["user_rol"] != "ADMIN"){

        header("Location: ./dashboard.php");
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
    <title>Crear rutina</title>
    <link rel="stylesheet" type="text/css" href="./styles.css">
</head>
<body>

    <?php include_once "partials/header.php";?>

    <h2>Crear rutina de ejercicios</h2>

    <section class="formulario-login">
    <form action="" method="POST">

        <div class="form-div">
            <label for="nombre">Nombre de la rutina:</label>
            <input type="text" id="nombre" name="nombre" required>
        </div>

        <div class="form-div">
            <label for="ejercicios">Ejercicios:</label>
            <textarea id="ejercicios" name="ejercicios" rows="4" required></textarea>
        </div>

        <div class="form-div">
            <button class="capsula" type="submit">Crear</button>
        </div>
    </form>
    </section>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST"){

        $nombre = trim($_POST["nombre"] ?? "");
        $ejercicios = trim($_POST["ejercicios"] ?? "");

        if ($nombre === "" || $ejercicios === ""){
            echo "<p class='error'>Rellena todos los campos</p>";
        } else {
            echo "<section class='resultado'>";
            echo "<h3>Rutina creada (simulado)</h3>";
            echo "Nombre: " . htmlspecialchars($nombre) . "<br>";
            echo "Ejercicios: " . nl2br(htmlspecialchars($ejercicios)) . "<br>";
            echo "</section>";
        }
    }
    ?>

</body>
</html>