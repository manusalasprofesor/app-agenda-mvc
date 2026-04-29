<?php
// Cargamos configuración (BASE_URL), control de sesión y conexión a BD
require_once __DIR__ . '/../config/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../config/conexion.php';

// Comprobamos si el formulario se ha enviado mediante POST
$formEnviado = $_SERVER["REQUEST_METHOD"] === "POST";

// Función de validación básica
// htmlspecialchars → evita que se inyecte HTML o scripts (XSS)
function validaDato($data){
    return (!empty($data)) ? htmlspecialchars($data) : null;
}

if ($formEnviado) {

    // =========================
    // VALIDACIÓN DE DATOS
    // =========================

    // Recogemos y validamos los datos del formulario
    $nombre = validaDato($_POST['nombre'] ?? null);
    $correo = validaDato($_POST['correo'] ?? null);
    $telefono = validaDato($_POST['telefono'] ?? null);

    // La descripción no es obligatoria, por eso no se valida igual
    $descripcion = $_POST['descripcion'] ?? null;

    // Si falta algún campo obligatorio → volvemos al formulario
    if (!$nombre || !$correo || !$telefono) {
        header("Location: " . BASE_URL . "index.php?error=1");
        exit();
    }

    // =========================
    // SUBIDA DE AVATAR
    // =========================

    // Por defecto no hay imagen
    $avatarRuta = null;

    // Comprobamos si el usuario ha subido un archivo válido
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === 0) {

        // IMPORTANTE:
        // Ruta física → donde se guarda el archivo en el servidor
        $directorioFisico = __DIR__ . '/../uploads/';

        // Ruta lógica → la que guardamos en BD y usamos en el navegador
        $directorioBD = 'uploads/';

        // Si la carpeta no existe, la creamos
        if (!is_dir($directorioFisico)) {
            mkdir($directorioFisico, 0777, true);
        }

        // Generamos un nombre único para evitar sobrescribir archivos
        // time() añade una marca temporal
        $nombreArchivo = time() . "_" . basename($_FILES['avatar']['name']);

        // Construimos ambas rutas
        $rutaFisica = $directorioFisico . $nombreArchivo;
        $rutaBD = $directorioBD . $nombreArchivo;

        // Movemos el archivo desde la carpeta temporal de PHP al destino final
        move_uploaded_file($_FILES['avatar']['tmp_name'], $rutaFisica);

        // Guardamos la ruta que usará el navegador (no la física)
        $avatarRuta = $rutaBD;
    }

    // =========================
    // INSERT EN BASE DE DATOS
    // =========================

    // Usamos consulta preparada → evita inyección SQL
    $sql = "INSERT INTO contactos (nombre, correo, telefono, avatar, descripcion)
            VALUES (:nombre, :correo, :telefono, :avatar, :descripcion)";

    $stmt = $conexion->prepare($sql);

    // Asociamos variables a los parámetros de la consulta
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':correo', $correo);
    $stmt->bindParam(':telefono', $telefono);
    $stmt->bindParam(':avatar', $avatarRuta);
    $stmt->bindParam(':descripcion', $descripcion);

    try {
        $stmt->execute();

        // Si todo ha ido bien → redirigimos al listado
        header("Location: " . BASE_URL . "views/listar.php");
        exit();

    } catch (PDOException $e) {

        // 23000 → error de clave única (correo duplicado)
        if ($e->getCode() == 23000) {
            header("Location: " . BASE_URL . "index.php?error=duplicado");
        } else {
            header("Location: " . BASE_URL . "index.php?error=general");
        }
        exit();
    }
}