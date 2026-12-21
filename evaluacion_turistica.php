<?php
include("conexion.php");

$mensaje = "";
$resultado = null;

function limpiar($dato) {
    return htmlspecialchars((string)$dato, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $perfil = $_POST["perfil"] ?? "";
    $conservacion = (int)($_POST["conservacion"] ?? 0);
    $atencion = (int)($_POST["atencion"] ?? 0);
    $autenticidad = (int)($_POST["autenticidad"] ?? 0);
    $gasto = (float)($_POST["gasto"] ?? 0);
    $buenasPracticas = ($_POST["buenas_practicas"] ?? "") === "si" ? 1 : 0;

    $perfiles = [
        "local" => 0.85,
        "nacional" => 0.65,
        "extranjero" => 0.50
    ];

    if (
        $nombre === "" ||
        !isset($perfiles[$perfil]) ||
        $conservacion < 1 || $conservacion > 5 ||
        $atencion < 1 || $atencion > 5 ||
        $autenticidad < 1 || $autenticidad > 5 ||
        $gasto < 0 || $gasto > 100000
    ) {
        $mensaje = "Verifica los datos. Las calificaciones deben estar entre 1 y 5.";
    } else {
        // Índice ponderado calculado exclusivamente en PHP.
        $indice = ($conservacion * 0.40) +
                  ($atencion * 0.30) +
                  ($autenticidad * 0.30);

        if ($indice < 2.5) {
            $categoria = "Deficiente";
        } elseif ($indice <= 3.7) {
            $categoria = "Aceptable";
        } elseif ($indice <= 4.5) {
            $categoria = "Muy bueno";
        } else {
            $categoria = "Destacado";
        }

        $aporteLocal = $gasto * $perfiles[$perfil];

        $sql = "INSERT INTO evaluaciones_turisticas
        (nombre, perfil, conservacion, atencion, autenticidad,
        gasto, buenas_practicas, indice_experiencia, categoria, aporte_local)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conexion, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt, "ssiiididsd",
                $nombre, $perfil, $conservacion, $atencion,
                $autenticidad, $gasto, $buenasPracticas,
                $indice, $categoria, $aporteLocal
            );

            if (mysqli_stmt_execute($stmt)) {
                $resultado = [
                    "indice" => $indice,
                    "categoria" => $categoria,
                    "aporte" => $aporteLocal
                ];
            } else {
                $mensaje = "No se pudo guardar la evaluación.";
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
<title>Evaluación turística | DescubreTarija</title>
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
<h1>Evaluación de experiencia turística</h1>
<p>Tu opinión ayuda a mejorar el turismo y la sostenibilidad de Tarija.</p>

<?php if ($mensaje): ?><div class="alerta"><?= limpiar($mensaje) ?></div><?php endif; ?>

<form method="POST">
<label>Nombre del visitante</label>
<input type="text" name="nombre" maxlength="120" required>

<label>Perfil del visitante</label>
<select name="perfil" required>
<option value="local">Residente de Tarija</option>
<option value="nacional">Visitante nacional</option>
<option value="extranjero">Visitante extranjero</option>
</select>

<label>Conservación y limpieza (1 a 5)</label>
<select name="conservacion" required>
<option value="1">1 - Muy malo</option>
<option value="2">2 - Malo</option>
<option value="3" selected>3 - Regular</option>
<option value="4">4 - Bueno</option>
<option value="5">5 - Excelente</option>
</select>

<label>Señalización, accesibilidad y atención (1 a 5)</label>
<select name="atencion" required>
<option value="1">1 - Muy malo</option>
<option value="2">2 - Malo</option>
<option value="3" selected>3 - Regular</option>
<option value="4">4 - Bueno</option>
<option value="5">5 - Excelente</option>
</select>

<label>Autenticidad y cultura local (1 a 5)</label>
<select name="autenticidad" required>
<option value="1">1 - Muy malo</option>
<option value="2">2 - Malo</option>
<option value="3" selected>3 - Regular</option>
<option value="4">4 - Bueno</option>
<option value="5">5 - Excelente</option>
</select>

<label>Gasto aproximado durante la visita (Bs)</label>
<input type="number" name="gasto" min="0" max="100000" step="0.01" value="0" required>

<label>¿Practicó acciones responsables con el medio ambiente?</label>
<select name="buenas_practicas" required>
<option value="si">Sí</option>
<option value="no">No</option>
</select>

<button type="submit">Enviar evaluación y guardar</button>
</form>

<?php if ($resultado): ?>
<div class="resultado">
<h2>Evaluación registrada correctamente</h2>
<p>Índice de experiencia: <?= number_format($resultado["indice"],2) ?> / 5</p>
<p>Categoría: <strong><?= limpiar($resultado["categoria"]) ?></strong></p>
<h2>Aporte estimado a la economía local: Bs <?= number_format($resultado["aporte"],2) ?></h2>
</div>
<?php endif; ?>
</section>
</main>
</body>
</html>
