<?php
// ARCHIVO TEMPORAL
// Se usa UNA SOLA VEZ para crear el usuario administrador
// Después debe eliminarse por seguridad

require __DIR__ . '/config/conexion.php';

// Datos del usuario administrador
$email = "admin@test.com";
$passwordPlano = "1234";

// Generamos hash seguro de la contraseña
// Nunca se guarda la contraseña en texto plano en la base de datos
$passwordHash = password_hash($passwordPlano, PASSWORD_DEFAULT);

try {

    // =========================
    // COMPROBAR SI EL USUARIO YA EXISTE
    // =========================

    $sql = "SELECT COUNT(*) FROM usuarios WHERE email = :email";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->fetchColumn() > 0) {

        // Si ya existe, no lo duplicamos
        echo "<p>El usuario ya existe</p>";

    } else {

        // =========================
        // INSERTAR NUEVO USUARIO
        // =========================

        $sql = "INSERT INTO usuarios (email, password) VALUES (:email, :password)";
        $stmt = $conexion->prepare($sql);

        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $passwordHash);

        $stmt->execute();

        echo "<p>Usuario admin creado correctamente</p>";
        echo "<p>Email: $email</p>";

        // SOLO PARA DESARROLLO:
        // mostramos la contraseña en pantalla
        echo "<p>Password: $passwordPlano</p>";
    }

} catch (PDOException $e) {
    echo "<p>Error al crear usuario</p>";
}