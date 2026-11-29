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
    <title>Asignar rutina</title>
    <link rel="stylesheet" type="text/css" href="./styles.css">
</head>
<body>

    <?php include_once "partials/header.php";?>

    <h2>Asignar rutina a usuario</h2>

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
            <label for="rutina">Rutina:</label>
            <select id="rutina" name="rutina">
                <?php foreach ($rutinas as $x): ?>
                    <option value="<?= $x ?>"><?= $x ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-div">
            <button class="capsula" type="submit">Asignar</button>
        </div>
    </form>
    </section>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST"){

        $username = $_POST["username"] ?? "";
        $nuevo = $_POST["rutina"] ?? "";

        $user_valido = false;
        foreach ($usuarios as $u) {
            if ($u["username"] === $username && $u["rol"] !== "ADMIN") {
                $user_valido = true;
            }
        }

        if (!$user_valido || !in_array($nuevo, $rutinas)){
            echo "<p class='error'>Datos no válidos</p>";
        } else {

            // Cambio simulado: solo se modifica el array en memoria durante esta petición
            $encontrado = false;
            foreach ($asignaciones as $i => $a) {
                if ($a["username"] === $username) {
                    $asignaciones[$i]["rutina"] = $nuevo;
                    $encontrado = true;
                }
            }
            if (!$encontrado) {
                $asignaciones[] = ["username" => $username, "rutina" => "Sin rutina", "horario" => "Sin horario", "rutina" => $nuevo];
            }

            echo "<section class='resultado'>";
            echo "<h3>Rutina asignada (simulado)</h3>";
            echo htmlspecialchars($username) . " &rarr; " . htmlspecialchars($nuevo) . "<br><br>";
            echo "<b>Asignaciones actuales:</b>";
            echo "<table class='tabla'>";
            echo "<tr><th>username</th><th>rutina</th><th>horario</th></tr>";
            foreach ($asignaciones as $a) {
                echo "<tr><td>" . htmlspecialchars($a["username"]) . "</td><td>" . htmlspecialchars($a["rutina"]) . "</td><td>" . htmlspecialchars($a["horario"]) . "</td></tr>";
            }
            echo "</table>";
            echo "</section>";
        }
    }
    ?>

</body>
</html>