<?php
// Cargamos configuración, sesión y conexión
require_once __DIR__ . '/../config/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../config/conexion.php';

// =========================
// OBTENER ID DESDE LA URL
// =========================

// Recuperamos el ID del contacto (?id=...)
$id = $_GET['id'] ?? null;

// Validamos que exista
if (!$id) {
    echo "<p class='error'>ID no válido</p>";
    exit();
}

// =========================
// CONSULTA A LA BD
// =========================

// Buscamos el contacto correspondiente
$sql = "SELECT * FROM contactos WHERE id = :id";
$stmt = $conexion->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();

$contacto = $stmt->fetch(PDO::FETCH_ASSOC);

// Si no existe el contacto → error
if (!$contacto) {
    echo "<p class='error'>Contacto no encontrado</p>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del contacto</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<main>

<div class="card-contacto">

    <!-- =========================
         AVATAR
    ========================= -->

    <?php if ($contacto['avatar']): ?>
        <!-- 
            Mostramos la imagen del contacto
            BASE_URL + ruta BD → ruta válida para el navegador
        -->
        <img src="<?= BASE_URL . $contacto['avatar'] ?>" class="avatar-grande">
    <?php else: ?>
        <!-- 
            Si no hay imagen, mostramos un placeholder
        -->
        <div class="avatar-placeholder">👤</div>
    <?php endif; ?>

    <!-- =========================
         DATOS PRINCIPALES
    ========================= -->

    <h2><?= $contacto['nombre'] ?></h2>

    <p class="dato"><strong>Correo:</strong> <?= $contacto['correo'] ?></p>
    <p class="dato"><strong>Teléfono:</strong> <?= $contacto['telefono'] ?></p>

    <!-- =========================
         DESCRIPCIÓN
    ========================= -->

    <?php if ($contacto['descripcion']): ?>
        <!-- 
            nl2br() convierte saltos de línea en <br>
             Solo se usa al mostrar, NO en textarea
        -->
        <p class="descripcion"><?= nl2br($contacto['descripcion']) ?></p>
    <?php endif; ?>

    <!-- =========================
         ACCIONES
    ========================= -->

    <div class="acciones">

        <!-- Editar → abre el formulario con datos cargados -->
        <a href="<?= BASE_URL ?>views/editar.php?id=<?= $contacto['id'] ?>" class="btn btn-primary">
            Editar
        </a>

        <!-- Volver → regresa al listado -->
        <a href="<?= BASE_URL ?>views/listar.php" class="btn btn-secondary">
            ← Volver
        </a>

    </div>

</div>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>