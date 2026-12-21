<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Conozca la historia, los atractivos turísticos, la gastronomía y el entorno de la Plaza Luis de Fuentes y Vargas, en Tarija, Bolivia.">

    <title>DescubreTarija | Plaza Luis de Fuentes y Vargas</title>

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
                <h1>Plaza Luis de Fuentes y Vargas</h1>

                <p class="lead">
                    El corazón histórico de Tarija, ciudad fundada el 4 de julio de
                    1574. Un espacio donde se encuentran la historia, la arquitectura,
                    la cultura y la vida cotidiana de la sociedad tarijeña.
                </p>

                <a class="boton" href="historia.php">Conocer su historia</a>
                <a class="boton secundario" href="como-llegar.php">Cómo llegar</a>
            </div>

            <img
                src="img/portada.jpg"
                alt="Vista panorámica de la Plaza Luis de Fuentes y Vargas">
        </div>
    </section>

    <section class="contenedor seccion">

        <h2>Explore el sitio</h2>

        <div class="grid tarjetas">

            <article class="tarjeta reveal">
                <img src="img/fundador.jpg" alt="Monumento al fundador de Tarija">

                <div>
                    <h3>Historia y origen</h3>
                    <p>
                        Conozca los antecedentes de la fundación de la Villa de San
                        Bernardo de la Frontera de Tarixa y la evolución de su plaza
                        principal.
                    </p>
                    <a href="historia.php">Leer más &rarr;</a>
                </div>
            </article>

            <article class="tarjeta reveal">
                <img src="img/catedral.jpg" alt="Catedral de Tarija">

                <div>
                    <h3>Atractivos turísticos</h3>
                    <p>
                        Descubra el monumento al fundador, la Catedral, la Casa Dorada
                        y otros espacios representativos del entorno de la plaza.
                    </p>
                    <a href="atractivos.php">Leer más &rarr;</a>
                </div>
            </article>

            <article class="tarjeta reveal">
                <img src="img/plaza-noche.jpg" alt="Plaza iluminada durante la noche">

                <div>
                    <h3>Galería fotográfica</h3>
                    <p>
                        Explore fotografías que muestran la belleza, los espacios y
                        el entorno histórico de la plaza.
                    </p>
                    <a href="galeria.php">Ver galería &rarr;</a>
                </div>
            </article>

            <article class="tarjeta reveal">
                <img
                    src="img/cabildo.jpg"
                    alt="Edificios del entorno de la plaza principal de Tarija">

                <div>
                    <h3>Cómo llegar</h3>
                    <p>
                        Consulte la ubicación de la plaza, las opciones de acceso y
                        algunas recomendaciones para su visita.
                    </p>
                    <a href="como-llegar.php">Ver ubicación &rarr;</a>
                </div>
            </article>

            <article class="tarjeta reveal">
                <img
                    src="img/fiesta.jpg"
                    alt="Celebración tradicional en Tarija">

                <div>
                    <h3>Gastronomía y servicios</h3>
                    <p>
                        Conozca la gastronomía tradicional tarijeña y algunos
                        servicios turísticos de la región.
                    </p>
                    <a href="servicios.php">Descubrir &rarr;</a>
                </div>
            </article>

            <article class="tarjeta reveal">
                <img
                    src="img/palmeras.jpg"
                    alt="Palmeras y jardines de la plaza">

                <div>
                    <h3>Contacto</h3>
                    <p>
                        Envíenos sus consultas y conozca a los integrantes del
                        proyecto turístico.
                    </p>
                    <a href="contacto.php">Contactar &rarr;</a>
                </div>
            </article>

        </div>
    </section>


    <section class="contenedor seccion">
        <h2>Planifique su experiencia en Tarija</h2>
        <p>
            DescubreTarija también le ofrece herramientas para organizar
            su visita y compartir su experiencia turística.
        </p>

        <div class="grid tarjetas">

            <article class="tarjeta reveal">
                <div>
                    <h3>Cotice su visita</h3>
                    <p>Calcule el costo de su paquete turístico.</p>
                    <a href="cotizacion_visita.php">Comenzar &rarr;</a>
                </div>
            </article>

            <article class="tarjeta reveal">
                <div>
                    <h3>Planifique su ruta</h3>
                    <p>Conozca el tiempo, la distancia y el costo estimado.</p>
                    <a href="itinerario_ruta.php">Comenzar &rarr;</a>
                </div>
            </article>

            <article class="tarjeta reveal">
                <div>
                    <h3>Evalúe su experiencia</h3>
                    <p>Comparta su opinión y ayude al turismo local.</p>
                    <a href="evaluacion_turistica.php">Comenzar &rarr;</a>
                </div>
            </article>

        </div>
    </section>

    <aside class="contenedor>
        <div class="dato">
            <strong>¿Sabía que...?</strong>
            La ciudad de Tarija fue fundada el 4 de julio de 1574 y su plaza
            principal constituye uno de los espacios más representativos de
            su historia y vida cultural.
        </div>
    </aside>

</main>

<footer class="pie">
    <p>
        &copy; 2026 Proyecto Parcial de Programación Web II &middot;
        Universidad Privada Domingo Savio &middot; Tarija, Bolivia
    </p>

    <p>
        <a href="admin/login.php">Administración</a>
    </p>
</footer>

<script src="js/main.js"></script>

</body>
</html>