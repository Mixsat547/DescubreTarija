<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registros del proyecto | DescubreTarija</title>
    <link rel="stylesheet" href="admin.css">
    <style>
        .tarjetas-registros {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        .tarjeta-registro {
            display: block;
            background: white;
            padding: 25px;
            border-radius: 13px;
            text-decoration: none;
            color: #263746;
            box-shadow: 0 4px 18px rgba(0,0,0,.06);
            transition: .2s;
        }

        .tarjeta-registro:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(0,0,0,.1);
        }

        .tarjeta-registro h2 {
            font-size: 19px;
            margin-top: 0;
        }

        .tarjeta-registro p {
            color: #64748b;
            font-size: 14px;
        }
    </style>
</head>
<body>
<div class="admin-layout">

    <?php include("includes/sidebar.php"); ?>

    <main class="admin-content">
        <h1>Registros del proyecto</h1>

        <p>
            Consulta los resultados almacenados por los tres formularios
            dinámicos de DescubreTarija.
        </p>

        <section class="tarjetas-registros">

            <a class="tarjeta-registro" href="listado.php?tabla=cotizaciones_visita">
                <h2>Cotizaciones de visitas</h2>
                <p>Visitantes, recorridos, transporte, descuentos y costos calculados.</p>
            </a>

            <a class="tarjeta-registro" href="listado.php?tabla=itinerarios_ruta">
                <h2>Itinerarios de rutas</h2>
                <p>Origen, circuito, paradas, movilidad, distancia y costos.</p>
            </a>

            <a class="tarjeta-registro" href="listado.php?tabla=evaluaciones_turisticas">
                <h2>Evaluaciones turísticas</h2>
                <p>Calificaciones, categoría de experiencia y aporte económico local.</p>
            </a>

        </section>
    </main>
</div>
</body>
</html>
