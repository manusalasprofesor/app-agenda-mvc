<?php

// Cargamos configuración, sesión y conexión
require_once __DIR__ . '/../config/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../config/conexion.php';

// Solo actuamos si recibimos un ID por GET
if (isset($_GET['id'])) {

    $id = $_GET['id'];

    try {

        // =========================
        // 1. OBTENER DATOS DEL CONTACTO
        // =========================

        // Antes de borrar en BD, necesitamos saber si tiene avatar
        // para poder eliminar también el archivo físico
        $sql = "SELECT avatar FROM contactos WHERE id = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        $contacto = $stmt->fetch(PDO::FETCH_ASSOC);

        // =========================
        // 2. BORRAR ARCHIVO FÍSICO
        // =========================

        // IMPORTANTE:
        // Si existe avatar → eliminamos el archivo del servidor
        if ($contacto && $contacto['avatar']) {

            // Construimos la ruta física (no la de BD)
            $rutaAvatar = __DIR__ . '/../' . $contacto['avatar'];

            // Verificamos que el archivo existe antes de borrarlo
            if (file_exists($rutaAvatar)) {
                unlink($rutaAvatar); // elimina el archivo
            }
        }

        // =========================
        // 3. BORRAR REGISTRO EN BD
        // =========================

        // Ahora sí eliminamos el contacto de la base de datos
        $sql = "DELETE FROM contactos WHERE id = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        // =========================
        // 4. REDIRECCIÓN
        // =========================

        // Volvemos al listado tras eliminar
        header("Location: " . BASE_URL . "views/listar.php");
        exit();

    } catch (PDOException $e) {
        echo "Error al eliminar";
    }

} else {
    echo "ID no válido";
}