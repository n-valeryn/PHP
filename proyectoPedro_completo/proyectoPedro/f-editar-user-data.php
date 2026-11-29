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
    <title>Editar datos de usuario</title>
    <link rel="stylesheet" type="text/css" href="./styles.css">
</head>
<body>

    <?php include_once "partials/header.php";?>

    <h2>Editar datos personales de usuario</h2>

    <section class="formulario-login">
    <form action="" method="POST">

        <div class="form-div">
            <label for="username">Usuario:</label>
            <select id="username" name="username">
                <?php foreach ($usuarios as $u): ?>
                    <?php if ($u["rol"] !== "ADMIN"): ?>
                        <option value="<?= $u["username"] ?>"><?= $u["username"] ?></option>
                    <?php endif; ?>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-div">
            <label for="edad">Edad:</label>
            <input type="number" id="edad" name="edad" min="14" max="100" required>
        </div>

        <div class="form-div">
            <label for="genero">Género:</label>
            <select id="genero" name="genero">
                <option value="M">Masculino</option>
                <option value="F">Femenino</option>
            </select>
        </div>

        <div class="form-div">
            <button class="capsula" type="submit">Guardar</button>
        </div>
    </form>
    </section>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST"){

        $username = $_POST["username"] ?? "";
        $edad = (int) ($_POST["edad"] ?? 0);
        $genero = $_POST["genero"] ?? "";

        $user_valido = false;
        foreach ($usuarios as $u) {
            if ($u["username"] === $username && $u["rol"] !== "ADMIN") {
                $user_valido = true;
            }
        }

        if (!$user_valido || $edad < 14 || $edad > 100 || ($genero !== "M" && $genero !== "F")){
            echo "<p class='error'>Datos no válidos</p>";
        } else {
            echo "<section class='resultado'>";
            echo "<h3>Datos del usuario actualizados (simulado)</h3>";
            echo "Usuario: " . htmlspecialchars($username) . "<br>";
            echo "Edad: " . $edad . "<br>";
            echo "Género: " . $genero . "<br>";
            echo "</section>";
        }
    }
    ?>

</body>
</html>