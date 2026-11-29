<?php
session_start();
require_once "./data.php";

if (!isset($_SESSION["user_loggeado"])){
    header("Location: ./login.php");
    exit();
}

$horario_actual = "Sin horario";
foreach ($asignaciones as $a) {
    if ($a["username"] === $_SESSION["user_loggeado"]) {
        $horario_actual = $a["horario"];
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elegir horario</title>
    <link rel="stylesheet" type="text/css" href="./styles.css">
</head>
<body>

    <?php include_once "partials/header.php";?>

    <h2>Elegir horario</h2>
    <p class="centrado">Horario actual: <?= $horario_actual ?></p>

    <section class="formulario-login">
    <form action="" method="POST">

        <div class="form-div">
            <label for="horario">Horario:</label>
            <select id="horario" name="horario">
                <?php foreach ($horarios as $h): ?>
                    <option value="<?= $h ?>"><?= $h ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-div">
            <button class="capsula" type="submit">Elegir</button>
        </div>
    </form>
    </section>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST"){

        $horario = $_POST["horario"] ?? "";

        if (!in_array($horario, $horarios)){
            echo "<p class='error'>Horario no válido</p>";
        } else {
            echo "<section class='resultado'>";
            echo "<h3>Horario elegido (simulado)</h3>";
            echo "Usuario: " . htmlspecialchars($_SESSION["user_loggeado"]) . "<br>";
            echo "Horario: " . $horario . "<br>";
            echo "</section>";
        }
    }
    ?>

</body>
</html>