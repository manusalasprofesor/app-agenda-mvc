<?php
// Cargamos configuración global (BASE_URL)
// Usamos require_once para evitar cargarlo varias veces
require_once __DIR__ . '/../config/config.php';
?>

<header>
    <nav class="menu">

        <!-- =========================
             MENÚ PRINCIPAL (NAVEGACIÓN)
        ========================= -->

        <div class="menu-left">
            <!-- 
                BASE_URL garantiza que los enlaces funcionen 
                desde cualquier parte del proyecto
            -->
            <a href="<?= BASE_URL ?>index.php">Inicio</a>
            <a href="<?= BASE_URL ?>views/listar.php">Contactos</a>

            <!-- 
                Setup es un script puntual (solo desarrollo)
                En producción normalmente no se muestra
            -->
            <a href="<?= BASE_URL ?>config/setup.php">Setup</a>
        </div>

        <!-- =========================
             USUARIO / SESIÓN
        ========================= -->

        <div class="menu-right">

            <?php if (isset($_SESSION['usuario'])): ?>

                <!-- 
                    Mostramos el usuario logueado
                    $_SESSION mantiene el estado entre páginas
                -->
                <span class="usuario"><?= $_SESSION['usuario'] ?></span>

                <!-- 
                    Logout → destruye la sesión
                -->
                <a href="<?= BASE_URL ?>logout.php" class="btn btn-secondary">
                    Salir
                </a>

            <?php endif; ?>

        </div>

    </nav>
</header>