<?php
include("conexion.php");

$mensaje = "";
$reserva = null;
$experiencias = [];
$precios = [];

/* CONSULTAR EXPERIENCIAS ACTIVAS */
$sqlExperiencias = "SELECT id, nombre, descripcion, duracion, precio, imagen
                   FROM experiencias
                   WHERE estado = 1
                   ORDER BY id DESC";

$resultadoExperiencias = mysqli_query($conexion, $sqlExperiencias);

if ($resultadoExperiencias) {
    while ($fila = mysqli_fetch_assoc($resultadoExperiencias)) {
        $experiencias[$fila["id"]] = $fila;
        $precios[$fila["id"]] = (float)$fila["precio"];
    }
}

/* REGISTRAR RESERVA */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $idExperiencia = intval($_POST["experiencia"] ?? 0);
    $fecha = $_POST["fecha"] ?? "";
    $pasajeros = intval($_POST["pasajeros"] ?? 0);

    $fechaValida = false;

    if ($fecha !== "") {
        $fechaObjeto = DateTime::createFromFormat("Y-m-d", $fecha);
        $fechaValida = $fechaObjeto && $fechaObjeto->format("Y-m-d") === $fecha;
    }

    if (
        $nombre === "" ||
        $telefono === "" ||
        !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
        !isset($experiencias[$idExperiencia]) ||
        $pasajeros < 1 ||
        $pasajeros > 10 ||
        !$fechaValida
    ) {
        $mensaje = "Verifica los datos ingresados. Selecciona una experiencia disponible y reserva entre 1 y 10 pasajeros.";
    } elseif ($fecha < date("Y-m-d")) {
        $mensaje = "Selecciona una fecha válida.";
    } else {

        // El precio y el nombre se obtienen de la base de datos.
        $experienciaSeleccionada = $experiencias[$idExperiencia];
        $experiencia = $experienciaSeleccionada["nombre"];
        $precio = (float)$experienciaSeleccionada["precio"];
        $total = $precio * $pasajeros;

        $codigo = "DT-" . strtoupper(bin2hex(random_bytes(4)));

        $sql = "INSERT INTO reservas
                (codigo, nombre, telefono, correo, experiencia, fecha,
                 pasajeros, precio_unitario, total)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conexion, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "ssssssidd",
                $codigo,
                $nombre,
                $telefono,
                $correo,
                $experiencia,
                $fecha,
                $pasajeros,
                $precio,
                $total
            );

            if (mysqli_stmt_execute($stmt)) {

                $reserva = [
                    "codigo" => $codigo,
                    "nombre" => $nombre,
                    "experiencia" => $experiencia,
                    "fecha" => $fecha,
                    "pasajeros" => $pasajeros,
                    "precio" => $precio,
                    "total" => $total
                ];

            } else {
                $mensaje = "No se pudo registrar la reserva. Intenta nuevamente.";
            }

            mysqli_stmt_close($stmt);

        } else {
            $mensaje = "Ocurrió un error al preparar la reserva.";
        }
    }
}

function limpiar($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<meta name="description" content="Descubre las experiencias turísticas de DescubreTarija.">

<title>Experiencias | DescubreTarija</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="css/styles.css">

<style>
.experiencias-intro {
    text-align: center;
    max-width: 850px;
    margin: 0 auto 35px;
}

.experiencias-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
}

.experiencia-card {
    background: white;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.10);
}

.experiencia-card img {
    width: 100%;
    height: 240px;
    object-fit: cover;
}

.experiencia-contenido {
    padding: 24px;
}

.experiencia-precio {
    font-size: 1.5rem;
    font-weight: bold;
    color: #b78328;
    margin: 15px 0;
}

.experiencia-info {
    margin: 12px 0;
    line-height: 1.8;
}

.reserva-seccion {
    margin-top: 55px;
    padding: 35px;
    background: #f5f1e9;
    border-radius: 15px;
}

.formulario-reserva {
    max-width: 750px;
    margin: 25px auto 0;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.campo-reserva {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.campo-reserva label {
    font-weight: 600;
}

.campo-reserva input,
.campo-reserva select {
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 7px;
    font-family: inherit;
    width: 100%;
}

.campo-completo {
    grid-column: 1 / -1;
}

.total-reserva {
    background: white;
    padding: 18px;
    border-radius: 8px;
    font-size: 1.2rem;
    text-align: center;
}

.mensaje-reserva {
    padding: 15px;
    margin: 20px 0;
    border-radius: 8px;
    background: #fff0e8;
    color: #8a351b;
    text-align: center;
}

.boleto {
    max-width: 650px;
    margin: 30px auto;
    padding: 30px;
    background: white;
    border: 2px dashed #b78328;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.boleto h2 {
    text-align: center;
    color: #173b50;
}

.boleto-codigo {
    text-align: center;
    font-size: 1.5rem;
    font-weight: bold;
    color: #b78328;
    margin: 20px 0;
}

.boleto p {
    padding: 7px 0;
    border-bottom: 1px solid #eee;
}

.aviso-simulacion {
    margin-top: 25px;
    padding: 15px;
    background: #fff8e8;
    border-left: 4px solid #d9a441;
    border-radius: 5px;
    font-size: 0.9rem;
}

@media(max-width: 700px) {
    .experiencias-grid {
        grid-template-columns: 1fr;
    }

    .formulario-reserva {
        grid-template-columns: 1fr;
    }

    .campo-completo {
        grid-column: auto;
    }

    .reserva-seccion {
        padding: 20px;
    }
}

@media print {
    header, footer, main, .boton-imprimir {
        display: none !important;
    }

    .boleto {
        display: block !important;
        box-shadow: none;
        margin: 30px auto;
    }
}
</style>
</head>

<body>

<?php include("includes/header.php"); ?>

<main>

<section class="titulo-pagina">
    <div class="contenedor">
        <h1>Vive la experiencia DescubreTarija</h1>
        <p>Conoce la historia, la cultura y los lugares que rodean el corazón de Tarija.</p>
    </div>
</section>

<section class="contenedor seccion">

    <div class="experiencias-intro">
        <h2>Experiencias turísticas</h2>
        <p>
            La Plaza Luis de Fuentes y Vargas es el punto de partida para
            descubrir algunos de los espacios históricos y culturales más
            representativos de la ciudad.
        </p>
        <p>
            Elige una experiencia y realiza una reserva demostrativa
            directamente desde DescubreTarija.
        </p>
    </div>

    <div class="experiencias-grid">

        <?php if (count($experiencias) > 0): ?>

            <?php foreach ($experiencias as $experienciaItem): ?>

                <article class="experiencia-card">

                    <img
                        src="<?php echo limpiar($experienciaItem["imagen"]); ?>"
                        alt="<?php echo limpiar($experienciaItem["nombre"]); ?>"
                    >

                    <div class="experiencia-contenido">

                        <h2><?php echo limpiar($experienciaItem["nombre"]); ?></h2>

                        <p><?php echo limpiar($experienciaItem["descripcion"]); ?></p>

                        <div class="experiencia-info">
                            <strong>Duración:</strong>
                            <?php echo limpiar($experienciaItem["duracion"]); ?>
                            <br>
                            <strong>Modalidad:</strong>
                            Experiencia turística.
                        </div>

                        <div class="experiencia-precio">
                            Bs. <?php echo number_format($experienciaItem["precio"], 2); ?> por persona
                        </div>

                        <a href="#reservar" class="boton">
                            Reservar experiencia
                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <p class="mensaje-reserva">
                Actualmente no hay experiencias turísticas disponibles.
            </p>

        <?php endif; ?>

    </div>

    <section class="reserva-seccion" id="reservar">

        <h2 style="text-align:center;">Reserva tu experiencia</h2>

        <p style="text-align:center;">
            Completa los siguientes datos para generar tu boleto demostrativo.
        </p>

        <?php if ($mensaje !== ""): ?>
            <div class="mensaje-reserva">
                <?php echo limpiar($mensaje); ?>
            </div>
        <?php endif; ?>

        <?php if (count($experiencias) > 0): ?>

        <form method="POST" action="experiencias.php#reservar" class="formulario-reserva">

            <div class="campo-reserva campo-completo">
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" maxlength="120" required>
            </div>

            <div class="campo-reserva">
                <label for="telefono">Teléfono</label>
                <input type="tel" id="telefono" name="telefono" maxlength="30" required>
            </div>

            <div class="campo-reserva">
                <label for="correo">Correo electrónico</label>
                <input type="email" id="correo" name="correo" maxlength="120" required>
            </div>

            <div class="campo-reserva campo-completo">
                <label for="experiencia">Selecciona una experiencia</label>

                <select name="experiencia" id="experiencia" required>
                    <option value="">Seleccionar experiencia</option>

                    <?php foreach ($experiencias as $experienciaItem): ?>
                        <option
                            value="<?php echo (int)$experienciaItem["id"]; ?>"
                            <?php echo (isset($_POST["experiencia"]) && (int)$_POST["experiencia"] === (int)$experienciaItem["id"]) ? "selected" : ""; ?>
                        >
                            <?php echo limpiar($experienciaItem["nombre"]); ?>
                            - Bs. <?php echo number_format($experienciaItem["precio"], 2); ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="campo-reserva">
                <label for="fecha">Fecha de la experiencia</label>
                <input
                    type="date"
                    id="fecha"
                    name="fecha"
                    min="<?php echo date('Y-m-d'); ?>"
                    value="<?php echo limpiar($_POST["fecha"] ?? ""); ?>"
                    required
                >
            </div>

            <div class="campo-reserva">
                <label for="pasajeros">Cantidad de pasajeros</label>
                <input
                    type="number"
                    id="pasajeros"
                    name="pasajeros"
                    min="1"
                    max="10"
                    value="<?php echo isset($_POST["pasajeros"]) ? (int)$_POST["pasajeros"] : 1; ?>"
                    required
                >
            </div>

            <div class="campo-completo total-reserva">
                Total estimado:
                <strong id="total">Bs. 0.00</strong>
            </div>

            <div class="campo-completo" style="text-align:center;">
                <button type="submit" class="boton">
                    Confirmar reserva demostrativa
                </button>
            </div>

        </form>

        <?php endif; ?>

        <div class="aviso-simulacion">
            <strong>Importante:</strong> Los precios y recorridos son demostrativos
            y forman parte de una simulación académica del sistema DescubreTarija.
            Esta reserva no representa una compra ni garantiza un servicio turístico real.
        </div>

    </section>

    <?php if ($reserva !== null): ?>

        <section class="boleto" id="boleto">

            <h2>DescubreTarija</h2>
            <p style="text-align:center;">BOLETO DE RESERVA DEMOSTRATIVO</p>

            <div class="boleto-codigo">
                <?php echo limpiar($reserva["codigo"]); ?>
            </div>

            <p>
                <strong>Pasajero:</strong>
                <?php echo limpiar($reserva["nombre"]); ?>
            </p>

            <p>
                <strong>Experiencia:</strong>
                <?php echo limpiar($reserva["experiencia"]); ?>
            </p>

            <p>
                <strong>Fecha:</strong>
                <?php echo limpiar($reserva["fecha"]); ?>
            </p>

            <p>
                <strong>Pasajeros:</strong>
                <?php echo (int)$reserva["pasajeros"]; ?>
            </p>

            <p>
                <strong>Precio por persona:</strong>
                Bs. <?php echo number_format($reserva["precio"], 2); ?>
            </p>

            <p>
                <strong>Total:</strong>
                Bs. <?php echo number_format($reserva["total"], 2); ?>
            </p>

            <p style="text-align:center; margin-top:20px;">
                ¡Gracias por elegir DescubreTarija!
            </p>

            <div style="text-align:center;" class="boton-imprimir">
                <button class="boton" onclick="window.print()">
                    Imprimir boleto
                </button>
            </div>

        </section>

    <?php endif; ?>

</section>

</main>

<footer class="pie">
    <p>
        &copy; 2026 DescubreTarija &middot;
        Proyecto Parcial de Programación Web II &middot;
        Universidad Privada Domingo Savio &middot; Tarija, Bolivia
    </p>
</footer>

<script src="js/main.js"></script>

<script>
const experiencia = document.getElementById("experiencia");
const pasajeros = document.getElementById("pasajeros");
const total = document.getElementById("total");

const preciosExperiencias = <?php echo json_encode($precios); ?>;

function calcularTotal() {
    if (!experiencia || !pasajeros || !total) {
        return;
    }

    const id = experiencia.value;
    const precio = preciosExperiencias[id] || 0;
    const cantidad = parseInt(pasajeros.value) || 0;

    total.textContent = "Bs. " + (precio * cantidad).toFixed(2);
}

if (experiencia && pasajeros) {
    experiencia.addEventListener("change", calcularTotal);
    pasajeros.addEventListener("input", calcularTotal);
    calcularTotal();
}
</script>

</body>
</html>
