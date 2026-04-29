<?php
// Cargamos configuración, sesión y conexión a la BD
require_once __DIR__ . '/../config/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../config/conexion.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de contactos</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<main>

    <h2>Listado de contactos</h2>

    <!-- 
        Enlace para crear un nuevo contacto
        Nos lleva al formulario principal (index.php)
    -->
    <a href="<?= BASE_URL ?>index.php" class="btn btn-primary">Nuevo contacto</a>

    <?php
    try {

        // =========================
        // CONSULTA A LA BASE DE DATOS
        // =========================

        // Obtenemos todos los contactos
        $sql = "SELECT * FROM contactos";

        // query() se usa cuando no hay parámetros
        $stmt = $conexion->query($sql);

        // Convertimos el resultado en un array asociativo
        $contactos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // =========================
        // MOSTRAR RESULTADOS
        // =========================

        if (count($contactos) > 0) {

            echo "<table class='tabla'>";

            // Cabecera de la tabla
            echo "<tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th colspan='3'>Acciones</th>
                  </tr>";

            // Recorremos los resultados (cada contacto)
            foreach ($contactos as $contacto) {

                echo "<tr>";

                // Mostramos los datos
                echo "<td>{$contacto['id']}</td>";
                echo "<td>{$contacto['nombre']}</td>";
                echo "<td>{$contacto['correo']}</td>";
                echo "<td>{$contacto['telefono']}</td>";

                // =========================
                // ACCIONES (CRUD)
                // =========================

                // Editar → abre formulario con datos cargados
                echo "<td>
                        <a href='" . BASE_URL . "views/editar.php?id={$contacto['id']}' class='btn btn-primary'>
                            Editar
                        </a>
                      </td>";

                // Eliminar → borra el registro (y su avatar si existe)
                echo "<td>
                        <a href='" . BASE_URL . "actions/eliminar.php?id={$contacto['id']}' class='btn btn-danger' data-eliminar='true'>
                            Eliminar
                        </a>
                      </td>";

                // Ver → muestra detalle del contacto
                echo "<td>
                        <a href='" . BASE_URL . "views/ver.php?id={$contacto['id']}' class='btn btn-secondary'>
                            Ver
                        </a>
                      </td>";

                echo "</tr>";
            }

            echo "</table>";

        } else {
            // Si no hay datos en la BD
            echo "<p>No hay contactos registrados</p>";
        }

    } catch (PDOException $e) {
        echo "<p class='error'>Error al obtener los datos</p>";
    }
    ?>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<!-- Scripts JS -->
<script src="<?= BASE_URL ?>js/main.js"></script>

</body>
</html>