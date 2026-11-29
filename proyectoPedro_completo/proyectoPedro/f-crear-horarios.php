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

$dias = ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo"];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear horarios</title>
    <link rel="stylesheet" type="text/css" href="./styles.css">
</head>
<body>

    <?php include_once "partials/header.php";?>

    <h2>Crear horarios</h2>

    <section class="formulario-login">
    <form action="" method="POST">

        <div class="form-div">
            <label for="dia">Día:</label>
            <select id="dia" name="dia">
                <?php foreach ($dias as $d): ?>
                    <option value="<?= $d ?>"><?= $d ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-div">
            <label for="hora">Hora:</label>
            <input type="time" id="hora" name="hora" required>
        </div>

        <div class="form-div">
            <button class="capsula" type="submit">Crear</button>
        </div>
    </form>
    </section>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST"){

        $dia = $_POST["dia"] ?? "";
        $hora = $_POST["hora"] ?? "";

        if (!in_array($dia, $dias) || $hora === ""){
            echo "<p class='error'>Datos no válidos</p>";
        } else {
            echo "<section class='resultado'>";
            echo "<h3>Horario creado (simulado)</h3>";
            echo "Día: " . $dia . "<br>";
            echo "Hora: " . htmlspecialchars($hora) . "<br>";
            echo "</section>";
        }
    }
    ?>

</body>
</html>