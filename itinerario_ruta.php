<?php
include("conexion.php");

$mensaje = "";
$resultado = null;

function limpiar($dato) {
    return htmlspecialchars((string)$dato, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $origen = trim($_POST["origen"] ?? "");
    $circuito = $_POST["circuito"] ?? "";
    $paradas = (int)($_POST["paradas"] ?? 0);
    $movilidad = $_POST["movilidad"] ?? "";

    $circuitos = [
        "corto" => ["distancia" => 3, "tiempo" => 60],
        "intermedio" => ["distancia" => 8, "tiempo" => 150],
        "completo" => ["distancia" => 15, "tiempo" => 240]
    ];

    $medios = [
        "auto" => ["consumo" => 0.10, "costo_km" => 0.90],
        "minibus" => ["consumo" => 0.16, "costo_km" => 1.50],
        "bicicleta" => ["consumo" => 0, "costo_km" => 0.30],
        "caminata" => ["consumo" => 0, "costo_km" => 0]
    ];

    if (
        $nombre === "" || $origen === "" ||
        !isset($circuitos[$circuito]) ||
        !isset($medios[$movilidad]) ||
        $paradas < 0 || $paradas > 10
    ) {
        $mensaje = "Completa los datos correctamente.";
    } else {
        // Cálculos oficiales realizados en PHP.
        $distancia = $circuitos[$circuito]["distancia"] + ($paradas * 1.5);
        $tiempo = $circuitos[$circuito]["tiempo"] + ($paradas * 15);
        $consumo = $distancia * $medios[$movilidad]["consumo"];
        $costo = $distancia * $medios[$movilidad]["costo_km"];

        $sql = "INSERT INTO itinerarios_ruta
        (nombre, punto_partida, circuito, paradas, movilidad,
        distancia_total, tiempo_total, consumo, costo_total)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conexion, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt, "sssisdidd",
                $nombre, $origen, $circuito, $paradas, $movilidad,
                $distancia, $tiempo, $consumo, $costo
            );

            if (mysqli_stmt_execute($stmt)) {
                $resultado = [
                    "distancia" => $distancia,
                    "tiempo" => $tiempo,
                    "consumo" => $consumo,
                    "costo" => $costo
                ];
            } else {
                $mensaje = "No se pudo guardar el itinerario.";
            }
            mysqli_stmt_close($stmt);
        } else {
            $mensaje = "Error al preparar el registro.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Calculadora de itinerario | DescubreTarija</title>
<link rel="stylesheet" href="css/styles.css">
<style>
.formulario-turismo{max-width:760px;margin:35px auto;background:white;padding:30px;border-radius:14px;box-shadow:0 8px 25px #0001}
.formulario-turismo h1{text-align:center;margin-bottom:10px}
.formulario-turismo label{display:block;font-weight:600;margin-top:15px}
.formulario-turismo input,.formulario-turismo select{width:100%;padding:12px;border:1px solid #ccc;border-radius:7px;margin-top:5px;font:inherit}
.formulario-turismo button{margin-top:22px;background:#0b4f6c;color:white;border:0;padding:13px 22px;border-radius:7px;cursor:pointer;font-weight:bold}
.resultado{background:#f6f3ec;padding:20px;border-left:4px solid #c9a227;margin-top:22px;border-radius:8px}
.alerta{padding:12px;background:#fff0ed;color:#9b2929;border-radius:7px;margin:15px 0}
</style>
</head>
<body>
<?php include("includes/header.php"); ?>
<main class="contenedor">
<section class="formulario-turismo">
<h1>Calculadora de itinerario</h1>
<p>Planifica tu recorrido y conoce la distancia, duración y costo estimado.</p>

<?php if ($mensaje): ?><div class="alerta"><?= limpiar($mensaje) ?></div><?php endif; ?>

<form method="POST">
<label>Nombre del visitante</label>
<input type="text" name="nombre" maxlength="120" required>

<label>Punto de partida</label>
<input type="text" name="origen" maxlength="120" placeholder="Ej. Plaza Luis de Fuentes" required>

<label>Tipo de circuito</label>
<select name="circuito" required>
<option value="corto">Corto - 3 km / 60 minutos</option>
<option value="intermedio">Intermedio - 8 km / 150 minutos</option>
<option value="completo">Completo - 15 km / 240 minutos</option>
</select>

<label>Paradas adicionales</label>
<input type="number" name="paradas" min="0" max="10" value="0" required>

<label>Medio de movilidad</label>
<select name="movilidad" required>
<option value="auto">Automóvil</option>
<option value="minibus">Minibús</option>
<option value="bicicleta">Bicicleta</option>
<option value="caminata">Caminata</option>
</select>

<button type="submit">Calcular y guardar itinerario</button>
</form>

<?php if ($resultado): ?>
<div class="resultado">
<h2>Itinerario calculado y guardado</h2>
<p>Distancia total: <?= number_format($resultado["distancia"],2) ?> km</p>
<p>Duración estimada: <?= (int)$resultado["tiempo"] ?> minutos</p>
<p>Consumo estimado: <?= number_format($resultado["consumo"],2) ?> litros</p>
<h2>Costo operativo: Bs <?= number_format($resultado["costo"],2) ?></h2>
</div>
<?php endif; ?>
</section>
</main>
</body>
</html>
