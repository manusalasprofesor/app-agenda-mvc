<?php
require_once __DIR__ . '/config/config.php';
session_start();

// eliminamos todas las variables de sesión
$_SESSION = [];

// destruimos la sesión
session_destroy();

// redirigimos al login
header("Location: " . BASE_URL . "login.php?logout=1");
exit();