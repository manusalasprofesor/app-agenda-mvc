<?php

$host = "localhost";
$db = "curso_php";
$user = "root";
$pass = "";

try {
    $conexion = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
} catch (PDOException $e) {
    $conexion = null;
    echo "<p class='error'>Error de conexión</p>";
}

// SÓLO CONEXIÓN A LA BBDD