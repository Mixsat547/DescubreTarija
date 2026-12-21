<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

include("../conexion.php");

function contarRegistros($conexion, $tabla) {
    $tablasPermitidas = [
        "atractivos",
        "servicios",
        "galeria",
        "consultas",
        "experiencias",
        "reservas"
    ];

    if (!in_array($tabla, $tablasPermitidas)) {
        return 0;
    }

    $resultado = mysqli_query($conexion, "SELECT COUNT(*) AS total FROM $tabla");

    if ($resultado) {
        $fila = mysqli_fetch_assoc($resultado);
        return $fila["total"];
    }

    return 0;
}

$atractivos = contarRegistros($conexion, "atractivos");
$servicios = contarRegistros($conexion, "servicios");
$galeria = contarRegistros($conexion, "galeria");
$consultas = contarRegistros($conexion, "consultas");
$experiencias = contarRegistros($conexion, "experiencias");
$reservas = contarRegistros($conexion, "reservas");

$nombre = htmlspecialchars($_SESSION["nombre"] ?? $_SESSION["usuario"]);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | DescubreTarija</title>

    <link rel="stylesheet" href="admin.css">
</head>

<body>

<div class="admin-layout">

    <?php include("includes/sidebar.php"); ?>

    <main class="admin-content">

        <header class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p>Panel de control de DescubreTarija</p>
            </div>

            <div class="usuario">
                Administrador: <strong><?php echo $nombre; ?></strong>
            </div>
        </header>

        <section class="bienvenida">
            <h2>¡Bienvenido al panel administrativo!</h2>
            <p>
                Desde aquí puedes gestionar los atractivos turísticos,
                servicios, galería, experiencias, reservas y consultas
                de los visitantes.
            </p>
        </section>

        <h2 class="titulo-seccion">Resumen del sitio</h2>

        <section class="estadisticas">

            <div class="estadistica">
                <span>Atractivos turísticos</span>
                <strong><?php echo $atractivos; ?></strong>
                <small>Registros en la base de datos</small>
            </div>

            <div class="estadistica">
                <span>Servicios</span>
                <strong><?php echo $servicios; ?></strong>
                <small>Registros en la base de datos</small>
            </div>

            <div class="estadistica">
                <span>Imágenes en galería</span>
                <strong><?php echo $galeria; ?></strong>
                <small>Registros en la base de datos</small>
            </div>

            <div class="estadistica">
                <span>Experiencias</span>
                <strong><?php echo $experiencias; ?></strong>
                <small>Registros en la base de datos</small>
            </div>

            <div class="estadistica">
                <span>Reservas</span>
                <strong><?php echo $reservas; ?></strong>
                <small>Registros en la base de datos</small>
            </div>

            <div class="estadistica">
                <span>Consultas recibidas</span>
                <strong><?php echo $consultas; ?></strong>
                <small>Registros en la base de datos</small>
            </div>

        </section>

        <h2 class="titulo-seccion">Administración del sitio</h2>

        <section class="modulos">

            <a href="atractivos.php" class="modulo">
                <div class="modulo-icono">◆</div>
                <h3>Atractivos turísticos</h3>
                <p>Agregar, modificar y eliminar lugares turísticos.</p>
                <span class="ir">Administrar →</span>
            </a>

            <a href="servicios.php" class="modulo">
                <div class="modulo-icono">▤</div>
                <h3>Servicios y gastronomía</h3>
                <p>Gestionar los servicios disponibles para visitantes.</p>
                <span class="ir">Administrar →</span>
            </a>

            <a href="galeria.php" class="modulo">
                <div class="modulo-icono">▧</div>
                <h3>Galería de imágenes</h3>
                <p>Administrar las fotografías del sitio turístico.</p>
                <span class="ir">Administrar →</span>
            </a>

            <a href="experiencias.php" class="modulo">
                <div class="modulo-icono">✦</div>
                <h3>Experiencias turísticas</h3>
                <p>Gestionar las experiencias que pueden reservar los turistas.</p>
                <span class="ir">Administrar →</span>
            </a>

            <a href="reservas.php" class="modulo">
                <div class="modulo-icono">▣</div>
                <h3>Reservas</h3>
                <p>Consultar reservas y actualizar sus estados.</p>
                <span class="ir">Administrar →</span>
            </a>

            <a href="consultas.php" class="modulo">
                <div class="modulo-icono">✉</div>
                <h3>Consultas de visitantes</h3>
                <p>Revisar los mensajes enviados mediante contacto.</p>
                <span class="ir">Administrar →</span>
            </a>

        </section>

        <h2 class="titulo-seccion">Visualización del sitio</h2>

        <div class="accesos">
            <a href="../index.php" target="_blank">Ver página principal ↗</a>
            <a href="../atractivos.php" target="_blank">Ver atractivos ↗</a>
            <a href="../galeria.php" target="_blank">Ver galería ↗</a>
        </div>

        <footer class="pie-admin">
            DescubreTarija | Sistema de administración turística
        </footer>

    </main>

</div>

</body>
</html>
