<?php
include("conexion.php");

$sql = "SELECT * FROM atractivos";
$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Descubra los principales atractivos históricos, culturales y arquitectónicos de la Plaza Luis de Fuentes y Vargas, en Tarija.">
    <title>Atractivos turísticos | Plaza Luis de Fuentes y Vargas</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<?php include("includes/header.php"); ?>

<main>

    <section class="titulo-pagina">
        <div class="contenedor">
            <h1>Atractivos turísticos</h1>
            <p>Descubra los lugares históricos y culturales que rodean la plaza principal de Tarija.</p>
        </div>
    </section>

    <section class="contenedor seccion">

        <div class="seccion">
            <h2>Un recorrido por el patrimonio tarijeño</h2>

            <p>
                La Plaza Luis de Fuentes y Vargas es uno de los espacios
                más representativos de Tarija. En sus alrededores se
                encuentran edificios históricos, religiosos y culturales
                que permiten conocer parte de la identidad y la historia
                de la ciudad.
            </p>
        </div>

        <div class="grid dos">

            <?php if ($resultado && mysqli_num_rows($resultado) > 0) { ?>

                <?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>

                    <article class="tarjeta">

                        <img
                            src="<?php echo htmlspecialchars($fila['imagen']); ?>"
                            alt="<?php echo htmlspecialchars($fila['nombre']); ?>"
                            loading="lazy"
                        >

                        <div>
                            <h3><?php echo htmlspecialchars($fila['nombre']); ?></h3>

                            <p>
                                <?php echo htmlspecialchars($fila['descripcion']); ?>
                            </p>

                            <p>
                                <strong>Ubicación:</strong>
                                <?php echo htmlspecialchars($fila['ubicacion']); ?>
                            </p>
                        </div>

                    </article>

                <?php } ?>

            <?php } else { ?>

                <p>Actualmente no hay atractivos turísticos registrados.</p>

            <?php } ?>

        </div>

    </section>

</main>

<footer class="pie">
    <p>&copy; 2026 Proyecto Parcial de Programación Web II &middot; Universidad Privada Domingo Savio &middot; Tarija, Bolivia</p>
</footer>

<script src="js/main.js"></script>

</body>
</html>