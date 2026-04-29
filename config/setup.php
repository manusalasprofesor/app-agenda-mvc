<?php
require __DIR__ . '/../config/config.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Setup</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<main>

<h2>Preparar sistema</h2>

<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "curso_php";

try {

    // 1. Conexión sin BD
    $conexion = new PDO("mysql:host=$host", $user, $pass);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Crear BD
    $conexion->exec("CREATE DATABASE IF NOT EXISTS $db");

    // 3. Usar BD
    $conexion->exec("USE $db");

    // 4. Tabla contactos
    $conexion->exec("
        CREATE TABLE IF NOT EXISTS contactos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(100) NOT NULL,
            correo VARCHAR(100) NOT NULL UNIQUE,
            telefono VARCHAR(20) NOT NULL,
            avatar VARCHAR(255) DEFAULT NULL,
            descripcion TEXT
        )
    ");

    // 5. Tabla usuarios
    $conexion->exec("
        CREATE TABLE IF NOT EXISTS usuarios (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL
        )
    ");

    // 6. Crear usuario admin si no existe
    $email = "admin@test.com";
    $passwordPlano = "1234";
    $passwordHash = password_hash($passwordPlano, PASSWORD_DEFAULT);

    $sql = "SELECT COUNT(*) FROM usuarios WHERE email = :email";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->fetchColumn() == 0) {

        $sql = "INSERT INTO usuarios (email, password) VALUES (:email, :password)";
        $stmt = $conexion->prepare($sql);

        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $passwordHash);

        $stmt->execute();

        echo "<p class='ok'>Usuario admin creado</p>";
        echo "<p>Email: $email</p>";
        echo "<p>Password: $passwordPlano</p>";

    } else {
        echo "<p>El usuario admin ya existe</p>";
    }

    echo "<p class='ok'>Sistema preparado correctamente</p>";

} catch (PDOException $e) {
    echo "<p class='error'>Error en setup</p>";
}

?>

<a href="<?= BASE_URL ?>index.php" class="btn btn-secondary">← Volver</a>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>