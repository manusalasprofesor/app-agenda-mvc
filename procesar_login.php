<?php
require_once __DIR__ . '/config/config.php';
session_start();
require __DIR__ . '/config/conexion.php';

$email = $_POST['email'] ?? null;
$password = $_POST['password'] ?? null;

$sql = "SELECT * FROM usuarios WHERE email = :email";
$stmt = $conexion->prepare($sql);
$stmt->bindParam(':email', $email);
$stmt->execute();

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if ($usuario && password_verify($password, $usuario['password'])) {

    $_SESSION['usuario'] = $usuario['email'];

    // REDIRECCIÓN CORRECTA
    header("Location: " . BASE_URL . "views/listar.php");
    exit();

} else {

    // REDIRECCIÓN A LOGIN CON ERROR
    header("Location: " . BASE_URL . "login.php?error=1&email=" . urlencode($email));
    exit();
}