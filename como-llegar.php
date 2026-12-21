<?php
include("conexion.php");

$sql = "SELECT nombre, descripcion, imagen, ubicacion, latitud, longitud
        FROM atractivos
        WHERE latitud IS NOT NULL AND longitud IS NOT NULL";

$resultado = mysqli_query($conexion, $sql);
$atractivos = [];

if ($resultado) {
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $atractivos[] = $fila;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Consulte la ubicación de la Plaza Luis de Fuentes y Vargas, las opciones de transporte y cómo llegar al centro histórico de Tarija.">
<title>Cómo llegar | Plaza Luis de Fuentes y Vargas</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/styles.css">

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>
#mapa {
    width: 100%;
    height: 480px;
    margin-top: 20px;
    border-radius: 12px;
    z-index: 1;
}
.popup-atractivo {
    max-width: 230px;
}
.popup-atractivo img {
    width: 100%;
    max-height: 130px;
    object-fit: cover;
    border-radius: 6px;
}
</style>

</head>

<body>

<?php include("includes/header.php"); ?>

<main>

<section class="titulo-pagina">
  <div class="contenedor">
    <h1>Cómo llegar a la plaza</h1>
    <p>Encuentre la ubicación y conozca las opciones para visitar el centro histórico de Tarija.</p>
  </div>
</section>

<section class="contenedor seccion dos-col">

  <article>

    <h2>Ubicación de la plaza</h2>

    <p>
      La Plaza Luis de Fuentes y Vargas se encuentra en el centro
      histórico de la ciudad de Tarija, Bolivia. Su ubicación
      corresponde a la calle General Trigo, entre las calles
      La Madrid y 15 de Abril.
    </p>

    <p>
      Por su ubicación céntrica, es un punto de referencia para
      visitar diferentes espacios históricos, culturales y
      arquitectónicos de la ciudad.
    </p>

    
<h2>Mapa interactivo de atractivos turísticos</h2>

<p>
    Seleccione los marcadores para conocer los atractivos turísticos
    ubicados alrededor de la plaza.
</p>

<div id="mapa"></div>

<p>
    <a href="https://www.openstreetmap.org/?mlat=-21.5339&mlon=-64.73425#map=17/-21.5339/-64.73425"
       target="_blank" rel="noopener noreferrer">
       Ver ubicación en OpenStreetMap
    </a>
</p>


    <p>
      <a href="https://www.openstreetmap.org/?mlat=-21.5339&mlon=-64.73425#map=17/-21.5339/-64.73425"
         target="_blank"
         rel="noopener noreferrer">
        Ver ubicación en OpenStreetMap
      </a>
    </p>

    <h2>Medios de transporte</h2>

    <table class="tabla">
      <thead>
        <tr>
          <th>Medio</th>
          <th>Desde</th>
          <th>Observación</th>
        </tr>
      </thead>

      <tbody>
        <tr>
          <td>A pie</td>
          <td>Centro de la ciudad</td>
          <td>Acceso mediante las calles céntricas.</td>
        </tr>

        <tr>
          <td>Taxi / radiotaxi</td>
          <td>Distintos puntos de Tarija</td>
          <td>Indique como destino la plaza principal.</td>
        </tr>

        <tr>
          <td>Micro / trufi</td>
          <td>Barrios de Tarija</td>
          <td>Consulte las rutas que pasan por el centro.</td>
        </tr>

        <tr>
          <td>Avión</td>
          <td>Otras ciudades</td>
          <td>Arribo al aeropuerto Oriel Lea Plaza.</td>
        </tr>

        <tr>
          <td>Bus</td>
          <td>Otras ciudades</td>
          <td>Arribo a la Terminal de Buses de Tarija.</td>
        </tr>
      </tbody>
    </table>

  </article>

  <aside class="caja">

    <h3>Consejos para tu visita</h3>

    <ul>
      <li>Visite la plaza durante la mañana o al atardecer para disfrutar del entorno.</li>

      <li>Lleve protector solar y agua, especialmente durante los días soleados.</li>

      <li>El 4 de julio se realizan actividades conmemorativas por la fundación de Tarija.</li>

      <li>Puede complementar el recorrido visitando la Catedral de San Bernardo y la Casa Dorada.</li>

      <li>Si utiliza taxi, consulte la tarifa antes de iniciar el recorrido.</li>
    </ul>

    <h3>Referencia del lugar</h3>

    <p>
      <strong>Ciudad:</strong> Tarija
    </p>

    <p>
      <strong>Departamento:</strong> Tarija
    </p>

    <p>
      <strong>País:</strong> Bolivia
    </p>

  </aside>

</section>

</main>

<footer class="pie">
  <p>
    &copy; 2026 Proyecto Parcial de Programación Web II
    &middot; Universidad Privada Domingo Savio
    &middot; Tarija, Bolivia
  </p>
</footer>


<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
var mapa = L.map('mapa').setView([-21.5339, -64.73425], 17);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    maxZoom: 19
}).addTo(mapa);

// Marcador principal de la plaza
L.marker([-21.5339, -64.73425])
    .addTo(mapa)
    .bindPopup('<strong>Plaza Luis de Fuentes y Vargas</strong><br>Centro histórico de Tarija.');

// Atractivos consultados desde MySQL
var atractivos = <?php
echo json_encode(
    $atractivos,
    JSON_UNESCAPED_UNICODE |
    JSON_HEX_TAG |
    JSON_HEX_APOS |
    JSON_HEX_QUOT |
    JSON_HEX_AMP
);
?>;

atractivos.forEach(function(atractivo) {

    var contenido = '<div class="popup-atractivo">' +
        '<h3>' + escaparHTML(atractivo.nombre) + '</h3>' +
        '<p>' + escaparHTML(atractivo.descripcion || '') + '</p>' +
        '<p><strong>Ubicación:</strong> ' +
        escaparHTML(atractivo.ubicacion || 'No especificada') + '</p>';

    if (atractivo.imagen) {
        contenido += '<img src="' + escaparHTML(atractivo.imagen) +
            '" alt="' + escaparHTML(atractivo.nombre) + '">';
    }

    contenido += '</div>';

    L.marker([
        parseFloat(atractivo.latitud),
        parseFloat(atractivo.longitud)
    ])
    .addTo(mapa)
    .bindPopup(contenido);
});

function escaparHTML(texto) {
    return String(texto ?? '').replace(/[&<>"']/g, function(caracter) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[caracter];
    });
}
</script>

<script src="js/main.js"></script>

</body>
</html>