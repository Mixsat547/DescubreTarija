<?php
include("conexion.php");

// Consultar servicios registrados
$sql = "SELECT * FROM servicios ORDER BY id DESC";
$resultado = mysqli_query($conexion, $sql);

// Agrupar servicios por categoria
$servicios = [];

while ($fila = mysqli_fetch_assoc($resultado)) {
    $categoria = $fila["categoria"];
    $servicios[$categoria][] = $fila;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Información sobre gastronomía y servicios turísticos de Tarija, Bolivia.">

<title>Gastronomía y servicios turísticos | Plaza Luis de Fuentes y Vargas</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="css/styles.css">
</head>

<body>

<?php include("includes/header.php"); ?>

<main>

<section class="titulo-pagina">
    <div class="contenedor">
        <h1>Gastronomía y servicios turísticos</h1>
        <p>Conoce la gastronomía tradicional y los diferentes servicios turísticos de Tarija.</p>
    </div>
</section>

<section class="contenedor seccion">

    <h2>Platos típicos de Tarija</h2>

    <table class="tabla">
        <thead>
            <tr>
                <th>Plato</th>
                <th>Descripción</th>
                <th>Dónde probarlo</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>Saice</td>
                <td>Guiso picante de carne molida con papa y arroz.</td>
                <td>Restaurantes y mercados</td>
            </tr>

            <tr>
                <td>Ranga</td>
                <td>Guiso picante de panza de res.</td>
                <td>Mercados</td>
            </tr>

            <tr>
                <td>Chancho a la cruz</td>
                <td>Cerdo asado a la cruz, típico de celebraciones.</td>
                <td>Restaurantes y ferias</td>
            </tr>

            <tr>
                <td>Picante de pollo</td>
                <td>Pollo en salsa de ají con papas y chuño.</td>
                <td>Restaurantes</td>
            </tr>

            <tr>
                <td>Vino y singani</td>
                <td>Bebidas de los valles vitivinícolas de Tarija.</td>
                <td>Tiendas y bodegas</td>
            </tr>
        </tbody>
    </table>

    <h2>Servicios turísticos de Tarija</h2>

    <p>
        En esta sección se presenta información de los diferentes servicios
        turísticos registrados en el sistema, organizados por categorías.
    </p>

    <div class="grid tres">

        <?php if (count($servicios) > 0): ?>

            <?php foreach ($servicios as $categoria => $lista): ?>

                <article class="caja">

                    <h3><?php echo htmlspecialchars($categoria); ?></h3>

                    <ul>

                        <?php foreach ($lista as $servicio): ?>

                            <li>
                                <strong>
                                    <?php echo htmlspecialchars($servicio["nombre"]); ?>
                                </strong>

                                <p>
                                    <?php echo htmlspecialchars($servicio["descripcion"]); ?>
                                </p>

                                <p>
                                    <strong>Dirección:</strong>
                                    <?php echo htmlspecialchars($servicio["direccion"]); ?>
                                </p>

                                <p>
                                    <strong>Teléfono:</strong>
                                    <?php echo htmlspecialchars($servicio["telefono"]); ?>
                                </p>
                            </li>

                        <?php endforeach; ?>

                    </ul>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <p class="nota">Actualmente no hay servicios turísticos registrados.</p>

        <?php endif; ?>

    </div>

</section>

</main>

<footer class="pie">
    <p>&copy; 2026 Proyecto Parcial Programación Web II &middot; Universidad Privada Domingo Savio &middot; Tarija, Bolivia</p>
</footer>

<script src="js/main.js"></script>

</body>
</html>