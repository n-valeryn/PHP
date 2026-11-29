<?php

$usuarios = [
    ["id" => "user1", "username" => "Carlos", "password" => "passwd1", "rol" =>"USER", "edad" => 23, "genero" => "M"],
    ["id" => "user2", "username" => "Mariana", "password" => "passwd2", "rol" =>"ADMIN", "edad" => 20, "genero" => "F"],
    ["id" => "user3", "username" => "Felipe", "password" => "passwd3", "rol" =>"USER", "edad" => 27, "genero" => "M"],
    ["id" => "user4", "username" => "Angel", "password" => "passwd4", "rol" =>"USER", "edad" => 19, "genero" => "M"],
]; 

$rutinas = ["biceps", "pecho", "pierna", "espalda", "cardio"];

$horarios = ["09:00", "10:30", "12:00", "18:00", "20:00"];

$asignaciones = [
    ["username" => "Carlos", "rutina" => "pecho", "horario" => "09:00"],
    ["username" => "Felipe", "rutina" => "pierna", "horario" => "18:00"],
    ["username" => "Angel", "rutina" => "biceps", "horario" => "10:30"]
];

?>