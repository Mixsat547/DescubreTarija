<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

include("../conexion.php");

$tablas = [
    "atractivos" => "Atractivos turísticos",
    "servicios" => "Servicios",
    "galeria" => "Galería",
    "experiencias" => "Experiencias",
    "reservas" => "Reservas",
    "consultas" => "Consultas",
    "cotizaciones_visita" => "Cotizaciones de visitas",
    "itinerarios_ruta" => "Itinerarios de rutas",
    "evaluaciones_turisticas" => "Evaluaciones turísticas"
];

$tabla = $_GET["tabla"] ?? "cotizaciones_visita";

if (!isset($tablas[$tabla])) {
    $tabla = "cotizaciones_visita";
}

$titulo = $tablas[$tabla];

$resultado = mysqli_query(
    $conexion,
    "SELECT * FROM `$tabla` ORDER BY 1 DESC"
);

if (!$resultado) {
    die("Error al consultar los registros.");
}

$columnas = mysqli_fetch_fields($resultado);
$total = mysqli_num_rows($resultado);

function mostrarDato($dato) {
    if ($dato === null || $dato === "") {
        return "-";
    }

    return htmlspecialchars((string)$dato, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo); ?> | DescubreTarija</title>
    <link rel="stylesheet" href="admin.css">
    <style>
        .tabla-registros {
            width: 100%;
            border-collapse: collapse;
            background: white;
            font-size: 13px;
        }

        .tabla-registros th,
        .tabla-registros td {
            padding: 12px;
            border-bottom: 1px solid #e5e9ed;
            text-align: left;
            white-space: nowrap;
        }

        .tabla-registros th {
            background: #123448;
            color: white;
        }

        .tabla-registros tr:hover {
            background: #f5f8fa;
        }

        .tabla-contenedor {
            width: 100%;
            overflow-x: auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }

        .registro-resumen {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .registro-resumen strong {
            color: #123448;
            font-size: 25px;
        }

        .nota-registros {
            color: #64748b;
            font-size: 13px;
        }
    </style>
</head>
<body>
<div class="admin-layout">

    <?php include("includes/sidebar.php"); ?>

    <main class="admin-content">
        <h1><?php echo htmlspecialchars($titulo); ?></h1>
        <p>Consulta de información almacenada en la base de datos.</p>

        <div class="registro-resumen">
            <span>Total de registros</span><br>
            <strong><?php echo $total; ?></strong>
            <p class="nota-registros">
                Esta sección permite consultar información histórica.
                Los registros no se pueden modificar ni eliminar.
            </p>
        </div>

        <div class="tabla-contenedor">
            <table class="tabla-registros">
                <thead>
                    <tr>
                        <?php foreach ($columnas as $columna) { ?>
                            <th><?php echo htmlspecialchars($columna->name); ?></th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($total > 0) { ?>
                        <?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>
                            <tr>
                                <?php foreach ($fila as $dato) { ?>
                                    <td><?php echo mostrarDato($dato); ?></td>
                                <?php } ?>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="<?php echo count($columnas); ?>">
                                Todavía no existen registros en esta sección.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html>
