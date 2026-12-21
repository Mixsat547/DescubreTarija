<?php
include("conexion.php");

$mensaje = "";
$resultado = null;

function limpiar($dato) {
    return htmlspecialchars((string)$dato, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $fecha = $_POST["fecha"] ?? "";
    $recorrido = $_POST["recorrido"] ?? "";
    $adultos = (int)($_POST["adultos"] ?? 0);
    $ninos = (int)($_POST["ninos"] ?? 0);
    $transporte = $_POST["transporte"] ?? "";
    $guia = ($_POST["guia"] ?? "") === "si" ? 1 : 0;

    $precios = [
        "basico" => 35,
        "senderismo" => 55,
        "cultural" => 70
    ];

    if (
        $nombre === "" ||
        !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
        !isset($precios[$recorrido]) ||
        !in_array($transporte, ["ninguno", "compartido", "privado"]) ||
        $adultos < 1 || $adultos > 50 ||
        $ninos < 0 || $ninos > 50 ||
        ($adultos + $ninos) > 50 ||
        !in_array($guia, [0, 1]) ||
        !DateTime::createFromFormat("Y-m-d", $fecha) ||
        $fecha < date("Y-m-d")
    ) {
        $mensaje = "Verifica los datos. Debes registrar al menos un adulto y una fecha válida.";
    } else {
        // Cálculos oficiales realizados en el servidor.
        $precioAdulto = $precios[$recorrido];
        $precioNino = $precioAdulto * 0.50;

        $subtotalAdultos = $adultos * $precioAdulto;
        $subtotalNinos = $ninos * $precioNino;

        $personas = $adultos + $ninos;
        $costoTransporte = 0;

        if ($transporte === "compartido") {
            $costoTransporte = $personas * 25;
        } elseif ($transporte === "privado") {
            $costoTransporte = 120;
        }

        $costoGuia = $guia ? 100 : 0;
        $subtotal = $subtotalAdultos + $subtotalNinos + $costoTransporte + $costoGuia;
        $descuento = $personas >= 6 ? $subtotal * 0.10 : 0;
        $total = $subtotal - $descuento;

        $sql = "INSERT INTO cotizaciones_visita
        (nombre, correo, fecha_visita, recorrido, adultos, ninos, transporte, guia,
        subtotal_adultos, subtotal_ninos, costo_transporte, costo_guia, descuento, total)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conexion, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "ssssiisidddddd",
                $nombre, $correo, $fecha, $recorrido,
                $adultos, $ninos, $transporte, $guia,
                $subtotalAdultos, $subtotalNinos, $costoTransporte,
                $costoGuia, $descuento, $total
            );

            if (mysqli_stmt_execute($stmt)) {
                $resultado = [
                    "adultos" => $subtotalAdultos,
                    "ninos" => $subtotalNinos,
                    "transporte" => $costoTransporte,
                    "guia" => $costoGuia,
                    "descuento" => $descuento,
                    "total" => $total
                ];
            } else {
                $mensaje = "No se pudo guardar la cotización.";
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
<title>Cotizar visita | DescubreTarija</title>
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
<h1>Cotización de visita turística</h1>
<p>Calcula el costo de tu recorrido por Tarija. El importe final se calcula en el servidor.</p>

<?php if ($mensaje): ?><div class="alerta"><?= limpiar($mensaje) ?></div><?php endif; ?>

<form method="POST">
<label>Nombre completo</label>
<input type="text" name="nombre" maxlength="120" required>

<label>Correo electrónico</label>
<input type="email" name="correo" maxlength="150" required>

<label>Fecha de visita</label>
<input type="date" name="fecha" min="<?= date('Y-m-d') ?>" required>

<label>Tipo de recorrido</label>
<select name="recorrido" required>
<option value="basico">Recorrido básico - Bs 35 por adulto</option>
<option value="senderismo">Senderismo interpretativo - Bs 55 por adulto</option>
<option value="cultural">Enoturismo y cultura - Bs 70 por adulto</option>
</select>

<label>Cantidad de adultos</label>
<input type="number" name="adultos" min="1" max="50" value="1" required>

<label>Cantidad de niños (50% del precio)</label>
<input type="number" name="ninos" min="0" max="50" value="0" required>

<label>Transporte</label>
<select name="transporte" required>
<option value="ninguno">Sin transporte - Bs 0</option>
<option value="compartido">Compartido - Bs 25 por persona</option>
<option value="privado">Privado - Bs 120</option>
</select>

<label>¿Deseas contratar guía turístico?</label>
<select name="guia" required>
<option value="no">No - Bs 0</option>
<option value="si">Sí - Bs 100</option>
</select>

<button type="submit">Calcular y guardar cotización</button>
</form>

<?php if ($resultado): ?>
<div class="resultado">
<h2>Cotización registrada correctamente</h2>
<p>Subtotal adultos: Bs <?= number_format($resultado["adultos"],2) ?></p>
<p>Subtotal niños: Bs <?= number_format($resultado["ninos"],2) ?></p>
<p>Transporte: Bs <?= number_format($resultado["transporte"],2) ?></p>
<p>Guía turístico: Bs <?= number_format($resultado["guia"],2) ?></p>
<p>Descuento aplicado: Bs <?= number_format($resultado["descuento"],2) ?></p>
<h2>Total final: Bs <?= number_format($resultado["total"],2) ?></h2>
</div>
<?php endif; ?>
</section>
</main>
</body>
</html>
