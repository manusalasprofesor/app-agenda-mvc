<?php 
require_once __DIR__ . '/config/config.php';
require __DIR__ . '/includes/auth.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
</head>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main>
        
    <h2>Nuevo usuario</h2>

    <form method="POST" action="<?= BASE_URL ?>actions/procesar.php" enctype="multipart/form-data">

        <input type="text" name="nombre" placeholder="Nombre de usuario" required>
        <input type="email" name="correo" placeholder="E-mail" required>
        <input type="tel" name="telefono" placeholder="Teléfono" required>

        <input type="file" name="avatar" accept="image/*">

        <textarea name="descripcion" placeholder="Información adicional"></textarea>

        <button type="submit" class="btn btn-primary">Enviar</button>

    </form>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

</body>
</html>