<?php
// Cargamos configuración, sesión y conexión
require_once __DIR__ . '/../config/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../config/conexion.php';

// =========================
// OBTENER ID DEL CONTACTO
// =========================

// Recuperamos el ID desde la URL (?id=...)
$id = $_GET['id'] ?? null;

// =========================
// CONSULTA A LA BD
// =========================

// Buscamos el contacto correspondiente
$sql = "SELECT * FROM contactos WHERE id = :id";
$stmt = $conexion->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();

$contacto = $stmt->fetch(PDO::FETCH_ASSOC);

// Si no existe → mostramos error
if (!$contacto) {
    echo "<p class='error'>Contacto no encontrado</p>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar contacto</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<main>

<h2>Editar contacto</h2>

<!-- 
    IMPORTANTE:
    enctype="multipart/form-data" permite subir archivos (avatar)
-->
<form action="<?= BASE_URL ?>actions/actualizar.php" method="POST" enctype="multipart/form-data">

    <!-- 
        Campo oculto:
        Necesario para saber qué registro actualizar
    -->
    <input type="hidden" name="id" value="<?= $contacto['id'] ?>">

    <!-- 
        PRE-RELLENADO:
        Mostramos los datos actuales para que el usuario los pueda modificar
    -->
    <input type="text" name="nombre" value="<?= $contacto['nombre'] ?>" required>
    <input type="email" name="correo" value="<?= $contacto['correo'] ?>" required>
    <input type="text" name="telefono" value="<?= $contacto['telefono'] ?>" required>

    <!-- =========================
         AVATAR ACTUAL
    ========================= -->

    <?php if ($contacto['avatar']): ?>
        <!-- 
            Mostramos la imagen actual
            BASE_URL + ruta BD → ruta válida para el navegador
        -->
        <img src="<?= BASE_URL . $contacto['avatar'] ?>" class="avatar-grande">
    <?php endif; ?>

    <!-- 
        Subida opcional:
        Si el usuario no selecciona archivo → se mantiene el avatar actual
    -->
    <input type="file" name="avatar" accept="image/*">

    <!-- =========================
         DESCRIPCIÓN
    ========================= -->

    <!-- 
        IMPORTANTE:
        No usar nl2br() aquí → rompería el textarea
        Solo se usa al mostrar (ver.php)
    -->
    <textarea name="descripcion"><?= $contacto['descripcion'] ?></textarea>

    <button type="submit">Actualizar</button>
</form>

<a href="<?= BASE_URL ?>views/listar.php" class="btn-volver">← Volver</a>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>