<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Herramientas turísticas de DescubreTarija.">
    <title>Herramientas | DescubreTarija</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

<?php include("includes/header.php"); ?>

<main>
    <section class="hero">
        <div class="contenedor hero-grid">
            <div>
                <h1>Herramientas turísticas</h1>
                <p class="lead">
                    Planifique su visita a Tarija, calcule los costos de su recorrido
                    y comparta su experiencia. Utilice nuestras herramientas
                    interactivas para disfrutar mejor de la ciudad.
                </p>
                <a class="boton" href="cotizacion_visita.php">Cotizar una visita</a>
            </div>
            <img src="img/portada.jpg" alt="Vista de la Plaza Luis de Fuentes y Vargas">
        </div>
    </section>

    <section class="contenedor seccion">
        <h2>¿Qué desea hacer?</h2>

        <div class="grid tarjetas">

            <article class="tarjeta reveal">
                <div>
                    <h3>Cotización de visita</h3>
                    <p>
                        Calcule el precio de un paquete turístico según la cantidad
                        de adultos y niños, el transporte y el servicio de guía.
                    </p>
                    <a href="cotizacion_visita.php">Calcular mi visita &rarr;</a>
                </div>
            </article>

            <article class="tarjeta reveal">
                <div>
                    <h3>Planificador de itinerario</h3>
                    <p>
                        Estime la distancia, el tiempo de recorrido, el consumo
                        y el costo de su circuito turístico.
                    </p>
                    <a href="itinerario_ruta.php">Planificar recorrido &rarr;</a>
                </div>
            </article>

            <article class="tarjeta reveal">
                <div>
                    <h3>Evaluación turística</h3>
                    <p>
                        Califique su experiencia, valore la conservación del
                        entorno y contribuya a mejorar el turismo local.
                    </p>
                    <a href="evaluacion_turistica.php">Evaluar experiencia &rarr;</a>
                </div>
            </article>

        </div>
    </section>
</main>

<footer class="pie">
    <p>
        &copy; 2026 DescubreTarija &middot;
        Universidad Privada Domingo Savio &middot; Tarija, Bolivia
    </p>
    <p><a href="admin/login.php">Administración</a></p>
</footer>

<script src="js/main.js"></script>

</body>
</html>
