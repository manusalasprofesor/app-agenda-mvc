<?php
require_once __DIR__ . '/config/config.php';
session_start();

// Si ya está logueado → redirigir
if (isset($_SESSION['usuario'])) {
    header("Location: " . BASE_URL . "views/listar.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
</head>
<body>

<main>

    <?php if (isset($_GET['logout'])): ?>
        <p class="ok">Sesión cerrada correctamente</p>
    <?php endif; ?>

    <h2>Acceso</h2>

    <?php if (isset($_GET['error'])): ?>
        <p class="error">Usuario o contraseña incorrectos</p>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>procesar_login.php" method="POST"> 

        <input type="email" name="email" placeholder="Email" required value="<?= $_GET['email'] ?? '' ?>"> 

        <input type="password" name="password" placeholder="Contraseña" required> 

        <button class="btn btn-primary" type="submit">Entrar</button> 

    </form>

</main>

</body>
</html>