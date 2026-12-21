<?php
$paginaActual = basename($_SERVER['PHP_SELF']);
?>

<header class="cabecera">
    <div class="contenedor barra">

        <a class="logo logo-marca" href="index.php">
            <span class="logo-icono">DT</span>
            <span class="logo-texto">
                <strong>DescubreTarija</strong>
                <small>Turismo que enamora</small>
            </span>
        </a>

        <button
            class="hamburguesa"
            id="btnMenu"
            aria-label="Abrir menú"
            aria-expanded="false"
            aria-controls="menu">
            &#9776;
        </button>

        <nav aria-label="Menú principal">
            <ul class="menu" id="menu">
                <li><a href="index.php" class="<?php echo $paginaActual == 'index.php' ? 'activo' : ''; ?>">Inicio</a></li>
                <li><a href="historia.php" class="<?php echo $paginaActual == 'historia.php' ? 'activo' : ''; ?>">Historia</a></li>
                <li><a href="atractivos.php" class="<?php echo $paginaActual == 'atractivos.php' ? 'activo' : ''; ?>">Atractivos</a></li>
                <li><a href="galeria.php" class="<?php echo $paginaActual == 'galeria.php' ? 'activo' : ''; ?>">Galería</a></li>
                <li><a href="como-llegar.php" class="<?php echo $paginaActual == 'como-llegar.php' ? 'activo' : ''; ?>">Cómo llegar</a></li>
                <li><a href="experiencias.php" class="<?php echo $paginaActual == 'experiencias.php' ? 'activo' : ''; ?>">Experiencias</a></li>
                <li><a href="herramientas.php" class="<?php echo $paginaActual == 'herramientas.php' ? 'activo' : ''; ?>">Herramientas</a></li>
                <li><a href="servicios.php" class="<?php echo $paginaActual == 'servicios.php' ? 'activo' : ''; ?>">Gastronomía</a></li>
                <li><a href="contacto.php" class="<?php echo $paginaActual == 'contacto.php' ? 'activo' : ''; ?>">Contacto</a></li>
            </ul>
        </nav>

        <a href="admin/login.php" class="boton boton-login">
            Acceso admin
        </a>

    </div>
</header>
