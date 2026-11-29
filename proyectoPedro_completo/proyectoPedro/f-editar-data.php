<?php
session_start();
require_once "./data.php";

if (!isset($_SESSION["user_loggeado"])){
    header("Location: ./login.php");
    exit();
}

$usuario = [];
foreach ($usuarios as $u) {
    if ($u["username"] === $_SESSION["user_loggeado"]) {
        $usuario = $u;
    }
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

    <h2>Editar mis datos personales</h2>

    <section class="formulario-login">
    <form action="" method="POST">

        <div class="form-div">
            <label for="edad">Edad:</label>
            <input type="number" id="edad" name="edad" min="14" max="100" value="<?= $usuario["edad"] ?>" required>
        </div>

        <div class="form-div">
            <label for="genero">Género:</label>
            <select id="genero" name="genero">
                <option value="M" <?= $usuario["genero"] === "M" ? "selected" : "" ?>>Masculino</option>
                <option value="F" <?= $usuario["genero"] === "F" ? "selected" : "" ?>>Femenino</option>
            </select>
        </div>

        <div class="form-div">
            <button class="capsula" type="submit">Guardar</button>
        </div>
    </form>
    </section>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST"){

        $edad = (int) ($_POST["edad"] ?? 0);
        $genero = $_POST["genero"] ?? "";

        if ($edad < 14 || $edad > 100 || ($genero !== "M" && $genero !== "F")){
            echo "<p class='error'>Datos no válidos</p>";
        } else {
            echo "<section class='resultado'>";
            echo "<h3>Datos actualizados (simulado)</h3>";
            echo "Usuario: " . htmlspecialchars($usuario["username"]) . "<br>";
            echo "Edad: " . $edad . "<br>";
            echo "Género: " . $genero . "<br>";
            echo "</section>";
        }
    }
    ?>

</body>
</html>