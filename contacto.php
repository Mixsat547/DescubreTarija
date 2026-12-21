<?php
include("conexion.php");

$mensaje_exito = "";
$mensaje_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombres = trim($_POST["nombres"] ?? "");
    $apellido_paterno = trim($_POST["apellido_paterno"] ?? "");
    $apellido_materno = trim($_POST["apellido_materno"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $motivo = trim($_POST["motivo"] ?? "");
    $medio = trim($_POST["medio"] ?? "");
    $mensaje = trim($_POST["mensaje"] ?? "");
    $acepto = isset($_POST["acepto"]) ? 1 : 0;

    if (
        $nombres == "" || $apellido_paterno == "" ||
        $apellido_materno == "" || $correo == "" ||
        $telefono == "" || $motivo == "" ||
        $medio == "" || $mensaje == "" || $acepto == 0
    ) {

        $mensaje_error = "Complete todos los campos obligatorios.";

    } elseif (
        !preg_match("/^[A-Za-zÁÉÍÓÚáéíóúÑñ ]+$/u", $nombres) ||
        !preg_match("/^[A-Za-zÁÉÍÓÚáéíóúÑñ ]+$/u", $apellido_paterno) ||
        !preg_match("/^[A-Za-zÁÉÍÓÚáéíóúÑñ ]+$/u", $apellido_materno)
    ) {

        $mensaje_error = "Los nombres y apellidos solo deben contener letras.";

    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

        $mensaje_error = "Ingrese un correo electrónico válido.";

    } elseif (!preg_match("/^[2-7][0-9]{7}$/", $telefono)) {

        $mensaje_error = "El teléfono debe tener 8 dígitos.";

    } elseif (strlen($mensaje) < 20) {

        $mensaje_error = "El mensaje debe tener al menos 20 caracteres.";

    } else {

        $sql = "INSERT INTO consultas
        (nombres, apellido_paterno, apellido_materno, correo, telefono, motivo, medio, mensaje, acepto)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conexion, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "ssssssssi",
                $nombres,
                $apellido_paterno,
                $apellido_materno,
                $correo,
                $telefono,
                $motivo,
                $medio,
                $mensaje,
                $acepto
            );

            if (mysqli_stmt_execute($stmt)) {
                $mensaje_exito = "¡Gracias! Su consulta fue registrada correctamente.";
            } else {
                $mensaje_error = "No se pudo guardar la consulta.";
            }

            mysqli_stmt_close($stmt);

        } else {
            $mensaje_error = "Error al preparar el registro.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<meta name="description" content="Plaza Luis de Fuentes y Vargas, corazón histórico de Tarija, Bolivia.">

<title>Contacto | Plaza Luis de Fuentes y Vargas</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="css/styles.css">
</head>

<body>

<?php include("includes/header.php"); ?>

<main>

<section class="titulo-pagina">

    <div class="contenedor">
        <h1>Contacto y créditos</h1>
        <p>Escríbanos sus consultas o sugerencias</p>
    </div>

</section>

<section class="contenedor seccion dos-col">

    <article>

        <h2>Formulario de contacto</h2>

        <form id="formContacto" method="POST" action="contacto.php" novalidate>

            <div class="campo">
                <label for="nombres">Nombres *</label>
                <input type="text" id="nombres" name="nombres" placeholder="Ej.: Ana María">
                <small class="error"></small>
            </div>

            <div class="campo">
                <label for="apellido_paterno">Apellido paterno *</label>
                <input type="text" id="apellido_paterno" name="apellido_paterno" placeholder="Ej.: Pérez">
                <small class="error"></small>
            </div>

            <div class="campo">
                <label for="apellido_materno">Apellido materno *</label>
                <input type="text" id="apellido_materno" name="apellido_materno" placeholder="Ej.: Rodríguez">
                <small class="error"></small>
            </div>

            <div class="campo">
                <label for="correo">Correo electrónico *</label>
                <input type="email" id="correo" name="correo" placeholder="usuario@dominio.com">
                <small class="error"></small>
            </div>

            <div class="campo">
                <label for="telefono">Teléfono *</label>
                <input type="tel" id="telefono" name="telefono" placeholder="Ej.: 71234567">
                <small class="error"></small>
            </div>

            <div class="campo">
                <label for="motivo">Motivo *</label>

                <select id="motivo" name="motivo">
                    <option value="">Seleccione...</option>
                    <option value="Consulta turística">Consulta turística</option>
                    <option value="Sugerencia">Sugerencia</option>
                    <option value="Reportar un error">Reportar un error</option>
                </select>

                <small class="error"></small>
            </div>

            <fieldset class="campo">

                <legend>¿Cómo nos conoció? *</legend>

                <label class="inline">
                    <input type="radio" name="medio" value="redes">
                    Redes sociales
                </label>

                <label class="inline">
                    <input type="radio" name="medio" value="amigos">
                    Amigos
                </label>

                <label class="inline">
                    <input type="radio" name="medio" value="otro">
                    Otro
                </label>

                <small class="error"></small>

            </fieldset>

            <div class="campo">

                <label for="mensaje">Mensaje * (mín. 20 caracteres)</label>

                <textarea id="mensaje" name="mensaje" rows="5"></textarea>

                <small class="contador" id="contador">0 caracteres</small>

                <small class="error"></small>

            </div>

            <div class="campo">

                <label class="inline">
                    <input type="checkbox" id="acepto" name="acepto">
                    Acepto ser contactado *
                </label>

                <small class="error"></small>

            </div>

            <button type="submit" class="boton">
                Enviar mensaje
            </button>

            <?php if ($mensaje_exito != "") { ?>
                <p class="exito">
                    <?php echo htmlspecialchars($mensaje_exito); ?>
                </p>
            <?php } ?>

            <?php if ($mensaje_error != "") { ?>
                <p class="error">
                    <?php echo htmlspecialchars($mensaje_error); ?>
                </p>
            <?php } ?>

        </form>

    </article>

    <aside class="caja" id="creditos">

        <h3>Créditos</h3>

        <p>
            Proyecto Parcial de Programación Web II.
            Ing. Rafael Eduardo Molina Gamarra.
            Universidad Privada Domingo Savio.
        </p>

        <ol>
            <li>Integrante 1: Misael Choque</li>
            <li>Integrante 2: Diego Vargas</li>
        </ol>

    </aside>

</section>

</main>

<footer class="pie">

    <p>
        &copy; 2026 Proyecto Parcial Programación Web II
        &middot; Universidad Privada Domingo Savio
        &middot; Tarija, Bolivia
    </p>

</footer>

<script src="js/main.js"></script>

</body>
</html>