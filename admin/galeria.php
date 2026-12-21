<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

include("../conexion.php");

$mensaje = "";
$editar = false;

$titulo = "";
$descripcion = "";
$imagen = "";

// REGISTRAR UNA IMAGEN
if (isset($_POST["registrar"])) {

    $titulo = trim($_POST["titulo"]);
    $descripcion = trim($_POST["descripcion"]);
    $imagen = trim($_POST["imagen"]);

    if ($titulo != "" && $imagen != "") {

        $sql = "INSERT INTO galeria (titulo, descripcion, imagen)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $titulo,
            $descripcion,
            $imagen
        );

        if (mysqli_stmt_execute($stmt)) {
            $mensaje = "Imagen registrada correctamente.";
        } else {
            $mensaje = "Error al registrar la imagen.";
        }

        mysqli_stmt_close($stmt);

    } else {
        $mensaje = "Completa el título y la ruta de la imagen.";
    }
}

// ACTUALIZAR UNA IMAGEN
if (isset($_POST["actualizar"])) {

    $id = $_POST["id"];
    $titulo = trim($_POST["titulo"]);
    $descripcion = trim($_POST["descripcion"]);
    $imagen = trim($_POST["imagen"]);

    $sql = "UPDATE galeria
            SET titulo = ?, descripcion = ?, imagen = ?
            WHERE id = ?";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssi",
        $titulo,
        $descripcion,
        $imagen,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        $mensaje = "Imagen actualizada correctamente.";
    } else {
        $mensaje = "Error al actualizar la imagen.";
    }

    mysqli_stmt_close($stmt);
}

// ELIMINAR UNA IMAGEN
if (isset($_POST["eliminar"])) {

    $id = $_POST["id"];

    $sql = "DELETE FROM galeria WHERE id = ?";
    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        $mensaje = "Imagen eliminada correctamente.";
    } else {
        $mensaje = "Error al eliminar la imagen.";
    }

    mysqli_stmt_close($stmt);
}

// CARGAR DATOS PARA EDITAR
if (isset($_GET["editar"])) {

    $id = $_GET["editar"];

    $sql = "SELECT * FROM galeria WHERE id = ?";
    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $resultado_editar = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($resultado_editar) == 1) {

        $fila_editar = mysqli_fetch_assoc($resultado_editar);

        $titulo = $fila_editar["titulo"];
        $descripcion = $fila_editar["descripcion"];
        $imagen = $fila_editar["imagen"];

        $editar = true;
        $id_editar = $fila_editar["id"];
    }

    mysqli_stmt_close($stmt);
}

// CONSULTAR TODAS LAS IMAGENES
$sql = "SELECT * FROM galeria ORDER BY id DESC";
$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administrar galería | Turismo Tarija</title>

    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="admin.css">
</head>

<body>
<div class="admin-layout">
<?php include("includes/sidebar.php"); ?>
<div class="admin-content">

    <main>

        <section class="contacto">

            <h1>Administrar galería de imágenes</h1>

            <p>
                Bienvenido, <?php echo htmlspecialchars($_SESSION["nombre"]); ?>
            </p>

            <?php if ($mensaje != "") { ?>
                <p><?php echo htmlspecialchars($mensaje); ?></p>
            <?php } ?>

            <hr>

            <h2>
                <?php
                if ($editar) {
                    echo "Editar imagen";
                } else {
                    echo "Registrar nueva imagen";
                }
                ?>
            </h2>

            <form action="galeria.php" method="POST">

                <?php if ($editar) { ?>
                    <input type="hidden" name="id"
                           value="<?php echo $id_editar; ?>">
                <?php } ?>

                <label for="titulo">Título de la imagen:</label>

                <input
                    type="text"
                    id="titulo"
                    name="titulo"
                    value="<?php echo htmlspecialchars($titulo); ?>"
                    required
                >

                <label for="descripcion">Descripción:</label>

                <textarea
                    id="descripcion"
                    name="descripcion"
                    rows="4"
                ><?php echo htmlspecialchars($descripcion); ?></textarea>

                <label for="imagen">Ruta de la imagen:</label>

                <input
                    type="text"
                    id="imagen"
                    name="imagen"
                    value="<?php echo htmlspecialchars($imagen); ?>"
                    placeholder="img/ejemplo.jpg"
                    required
                >

                <?php if ($editar) { ?>

                    <button type="submit" name="actualizar">
                        Guardar cambios
                    </button>

                    <a href="galeria.php">Cancelar edición</a>

                <?php } else { ?>

                    <button type="submit" name="registrar">
                        Registrar imagen
                    </button>

                <?php } ?>

            </form>

            <hr>

            <h2>Imágenes registradas</h2>

            <?php if (mysqli_num_rows($resultado) > 0) { ?>

                <?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>

                    <article>

                        <h3>
                            <?php echo htmlspecialchars($fila["titulo"]); ?>
                        </h3>

                        <p>
                            <?php echo nl2br(htmlspecialchars($fila["descripcion"] ?? "")); ?>
                        </p>

                        <?php if ($fila["imagen"] != "") { ?>

                            <img
                                src="../<?php echo htmlspecialchars($fila["imagen"]); ?>"
                                alt="<?php echo htmlspecialchars($fila["titulo"]); ?>"
                                width="200"
                            >

                        <?php } ?>

                        <p>
                            <strong>Ruta:</strong>
                            <?php echo htmlspecialchars($fila["imagen"]); ?>
                        </p>

                        <p>
                            <a href="galeria.php?editar=<?php echo $fila["id"]; ?>">
                                Editar
                            </a>
                        </p>

                        <form
                            action="galeria.php"
                            method="POST"
                            onsubmit="return confirm('¿Estás seguro de eliminar esta imagen de la galería?');"
                        >

                            <input
                                type="hidden"
                                name="id"
                                value="<?php echo $fila["id"]; ?>"
                            >

                            <button type="submit" name="eliminar">
                                Eliminar
                            </button>

                        </form>

                        <hr>

                    </article>

                <?php } ?>

            <?php } else { ?>

                <p>Todavía no hay imágenes registradas.</p>

            <?php } ?>

            <p>
                <a href="panel.php">Volver al panel administrativo</a>
            </p>

        </section>

    </main>

</div>
</div>
</body>
</html>

<?php
mysqli_close($conexion);
?>
