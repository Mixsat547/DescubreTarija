<?php
include("conexion.php");

$sql = "SELECT * FROM galeria ORDER BY id ASC";
$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Explore fotografías de la Plaza Luis de Fuentes y Vargas y conozca su arquitectura, historia y ambiente cultural en Tarija.">
<title>Galería fotográfica | Plaza Luis de Fuentes y Vargas</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="css/styles.css">
</head>

<body>

<?php include("includes/header.php"); ?>

<main>

<section class="titulo-pagina">
  <div class="contenedor">
    <h1>Galería fotográfica</h1>
    <p>Descubra mediante imágenes la belleza y el patrimonio histórico de Tarija.</p>
  </div>
</section>

<section class="contenedor seccion">

  <div class="seccion">
    <h2>La plaza en imágenes</h2>

    <p>
      La Plaza Luis de Fuentes y Vargas conserva espacios,
      edificaciones y paisajes que forman parte de la identidad
      de Tarija. Esta galería reúne fotografías que permiten
      apreciar sus detalles arquitectónicos y su ambiente cotidiano.
    </p>

    <p>
      Seleccione una fotografía para ampliarla y recorrer
      las diferentes imágenes.
    </p>
  </div>

  <div class="galeria" id="galeria">

    <?php
    $indice = 0;

    if ($resultado && mysqli_num_rows($resultado) > 0) {

        while ($fila = mysqli_fetch_assoc($resultado)) {
    ?>

      <figure class="foto reveal">

        <img
          src="<?php echo htmlspecialchars($fila["imagen"]); ?>"
          alt="<?php echo htmlspecialchars($fila["titulo"]); ?>"
          data-idx="<?php echo $indice; ?>"
          loading="lazy"
          tabindex="0"
        >

        <figcaption>
          <?php echo htmlspecialchars($fila["titulo"]); ?>
        </figcaption>

      </figure>

    <?php
            $indice++;
        }

    } else {
    ?>

      <p>No hay imágenes registradas actualmente en la galería.</p>

    <?php
    }
    ?>

  </div>

</section>

<div class="lightbox" id="lightbox" hidden>

  <button class="lb-x" id="lbCerrar" aria-label="Cerrar">
    &times;
  </button>

  <button class="lb-nav lb-prev" id="lbPrev" aria-label="Anterior">
    &#10094;
  </button>

  <img id="lbImg" alt="">

  <button class="lb-nav lb-next" id="lbNext" aria-label="Siguiente">
    &#10095;
  </button>

  <p id="lbTxt"></p>

</div>

</main>

<footer class="pie">
  <p>
    &copy; 2026 Proyecto Parcial de Programación Web II
    &middot; Universidad Privada Domingo Savio
    &middot; Tarija, Bolivia
  </p>
</footer>

<script src="js/main.js"></script>

</body>
</html>