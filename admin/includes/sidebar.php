<?php
$paginaActual = basename($_SERVER["PHP_SELF"]);

$menu = [
    "panel.php" => ["▦", "Dashboard"],
    "atractivos.php" => ["◆", "Atractivos turísticos"],
    "servicios.php" => ["▤", "Servicios"],
    "galeria.php" => ["▧", "Galería"],
    "experiencias.php" => ["✦", "Experiencias"],
    "reservas.php" => ["▣", "Reservas"],
    "consultas.php" => ["✉", "Consultas"],
    "registros.php" => ["▣", "Registros del proyecto"]
];
?>

<aside class="admin-sidebar">
    <div class="admin-brand">
        <div class="admin-logo">DT</div>
        <div>
            <h2>DescubreTarija</h2>
            <span>Administración</span>
        </div>
    </div>

    <p class="admin-menu-titulo">MENÚ PRINCIPAL</p>

    <nav class="admin-menu">
        <?php foreach ($menu as $archivo => $datos) { ?>
            <a href="<?php echo $archivo; ?>"
               class="<?php echo $paginaActual == $archivo ? 'activo' : ''; ?>">
                <span><?php echo $datos[0]; ?></span>
                <?php echo $datos[1]; ?>
            </a>
        <?php } ?>
    </nav>

    <div class="admin-sidebar-footer">
        <a href="../index.php">↗ Ver sitio web</a>
        <a href="cerrar_sesion.php">⇥ Cerrar sesión</a>
    </div>
</aside>
