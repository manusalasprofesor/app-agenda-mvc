<?php

// Cargamos configuración, sesión y conexión
require_once __DIR__ . '/../config/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../config/conexion.php';

// Solo permitimos acceso por POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // =========================
    // RECOGIDA DE DATOS
    // =========================

    $id = $_POST['id'] ?? null;
    $nombre = $_POST['nombre'] ?? null;
    $correo = $_POST['correo'] ?? null;
    $telefono = $_POST['telefono'] ?? null;
    $descripcion = $_POST['descripcion'] ?? null;

    // Por defecto no hay nueva imagen
    $avatarRuta = null;

    // =========================
    // SUBIDA DE NUEVO AVATAR
    // =========================

    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === 0) {

        // Ruta física (servidor)
        $directorioFisico = __DIR__ . '/../uploads/';

        // Ruta para BD (web)
        $directorioBD = 'uploads/';

        if (!is_dir($directorioFisico)) {
            mkdir($directorioFisico, 0777, true);
        }

        // Nombre único para evitar sobrescrituras
        $nombreArchivo = time() . "_" . basename($_FILES['avatar']['name']);

        $rutaFisica = $directorioFisico . $nombreArchivo;
        $rutaBD = $directorioBD . $nombreArchivo;

        // Movemos archivo
        move_uploaded_file($_FILES['avatar']['tmp_name'], $rutaFisica);

        // Guardamos la ruta para BD
        $avatarRuta = $rutaBD;
    }

    try {

        // =========================
        // OBTENER AVATAR ACTUAL
        // =========================

        // Necesario para poder eliminar el archivo antiguo después
        $sqlOld = "SELECT avatar FROM contactos WHERE id = :id";
        $stmtOld = $conexion->prepare($sqlOld);
        $stmtOld->bindParam(':id', $id);
        $stmtOld->execute();

        $contactoOld = $stmtOld->fetch(PDO::FETCH_ASSOC);
        $avatarAnterior = $contactoOld['avatar'] ?? null;

        // =========================
        // CONSTRUIR CONSULTA
        // =========================

        // Si hay nueva imagen → actualizamos avatar
        // Si no → mantenemos el anterior
        if ($avatarRuta) {

            $sql = "UPDATE contactos 
                    SET nombre = :nombre, correo = :correo, telefono = :telefono, avatar = :avatar, descripcion = :descripcion
                    WHERE id = :id";

        } else {

            $sql = "UPDATE contactos 
                    SET nombre = :nombre, correo = :correo, telefono = :telefono, descripcion = :descripcion
                    WHERE id = :id";
        }

        $stmt = $conexion->prepare($sql);

        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':correo', $correo);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':id', $id);

        if ($avatarRuta) {
            $stmt->bindParam(':avatar', $avatarRuta);
        }

        // Ejecutamos update
        $stmt->execute();

        // =========================
        // ELIMINAR AVATAR ANTIGUO
        // =========================

        // Solo si hay uno anterior y es distinto del nuevo
        if ($avatarRuta && $avatarAnterior && $avatarAnterior !== $avatarRuta) {

            // Ruta física del archivo antiguo
            $rutaFisicaVieja = __DIR__ . '/../' . $avatarAnterior;

            // Verificamos que exista antes de borrar
            if (file_exists($rutaFisicaVieja)) {
                unlink($rutaFisicaVieja);
            }
        }

        // Redirección final
        header("Location: " . BASE_URL . "views/listar.php");
        exit();

    } catch (PDOException $e) {
        echo "<p class='error'>Error al actualizar</p>";
    }

} else {
    echo "<p class='error'>Acceso no permitido</p>";
}