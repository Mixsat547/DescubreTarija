# DescubreTarija

**Turismo que enamora**

Aplicación web turística desarrollada para promover la historia, cultura, gastronomía, atractivos y experiencias del departamento de Tarija, Bolivia.

Proyecto académico de **Programación Web II – Universidad Privada Domingo Savio (UPDS)**.

## 1. Tecnologías utilizadas

- PHP 8
- MariaDB / MySQL
- HTML5
- CSS3
- JavaScript
- Apache
- XAMPP
- Leaflet
- OpenStreetMap

## 2. Funcionalidades del sitio web

### Sitio público

- Página principal de DescubreTarija.
- Información histórica y cultural.
- Atractivos turísticos.
- Galería de fotografías.
- Mapa de ubicación.
- Servicios turísticos y gastronomía.
- Experiencias turísticas.
- Reservas y formulario de contacto.

### Herramientas turísticas

El sistema incorpora tres herramientas dinámicas que realizan sus cálculos mediante PHP y almacenan los resultados en MariaDB.

**Cotización de visitas**
- Registro de datos del visitante.
- Selección del recorrido.
- Cantidad de adultos y niños.
- Selección de transporte y guía.
- Cálculo de subtotales, descuentos y precio final.

**Planificador de itinerarios**
- Selección del punto de partida.
- Selección del circuito turístico.
- Cantidad de paradas adicionales.
- Selección del medio de transporte.
- Cálculo de distancia, duración, consumo y costo estimado.

**Evaluación turística**
- Registro del perfil del visitante.
- Evaluación de conservación, atención y autenticidad.
- Registro del gasto realizado.
- Registro de buenas prácticas ambientales.
- Cálculo del índice de experiencia, categoría y aporte económico local.

## 3. Panel administrativo

El proyecto cuenta con un panel administrativo que permite consultar información del sistema.

Incluye:
- Inicio de sesión.
- Dashboard.
- Atractivos turísticos.
- Servicios.
- Galería.
- Experiencias.
- Reservas.
- Consultas.
- Registros de cotizaciones, itinerarios y evaluaciones.

Los módulos de registros funcionan en modalidad de solo lectura.

## 4. Seguridad e integridad de los datos

La aplicación utiliza una cuenta específica de MariaDB denominada `turismo_app`.

Esta cuenta dispone únicamente de permisos:

- SELECT: consultar registros.
- INSERT: registrar nueva información.

No dispone de permisos UPDATE ni DELETE.

Los registros históricos se conservan sin modificaciones ni eliminaciones desde la aplicación.

Para la autenticación administrativa se utilizan `password_hash()` y `password_verify()`.

Además, los formularios utilizan consultas preparadas para registrar información en la base de datos.

## 5. Requisitos de instalación

- XAMPP.
- Apache.
- PHP.
- MariaDB o MySQL.
- Navegador web.

## 6. Instalación del proyecto

1. Copiar la carpeta del proyecto dentro del directorio `htdocs` de XAMPP.
2. Iniciar Apache y MariaDB.
3. Crear una base de datos llamada `turismo_tarija`.
4. Importar el archivo `database/turismo_tarija.sql` desde phpMyAdmin.
5. Crear el usuario de conexión:

```sql
CREATE USER IF NOT EXISTS 'turismo_app'@'localhost'
IDENTIFIED BY 'CAMBIAR_ESTA_CLAVE';

GRANT SELECT, INSERT ON turismo_tarija.*
TO 'turismo_app'@'localhost';

FLUSH PRIVILEGES;
```

6. Configurar en `conexion.php` el usuario y la misma contraseña establecida en MariaDB.
7. Crear una cuenta administrativa.

### Creación de una cuenta administrativa

Generar un hash de contraseña desde la terminal:

```bash
/opt/lampp/bin/php -r 'echo password_hash("CAMBIAR_CLAVE", PASSWORD_DEFAULT) . PHP_EOL;'
```

Copiar el hash generado y ejecutar la siguiente consulta como administrador de MariaDB:

```sql
INSERT INTO usuarios (nombre, usuario, clave)
VALUES ('Administrador', 'admin', 'PEGAR_HASH_GENERADO');
```

8. Abrir el proyecto desde el navegador.

```text
http://localhost/DescubreTarija/
```

## 7. Dominio local

El proyecto también cuenta con configuración de dominio local mediante VirtualHost de Apache:

```text
http://www.descubretarija.local
```

Para utilizarlo en otro equipo es necesario configurar el VirtualHost y el archivo hosts correspondiente.

## 8. Estructura del proyecto

```text
DescubreTarija/
│
├── admin/
│   ├── includes/
│   ├── login.php
│   ├── verificar.php
│   ├── panel.php
│   ├── registros.php
│   └── listado.php
│
├── css/
├── database/
│   └── turismo_tarija.sql
│
├── img/
├── includes/
├── js/
│
├── conexion.php
├── index.php
├── historia.php
├── atractivos.php
├── galeria.php
├── como-llegar.php
├── servicios.php
├── experiencias.php
├── contacto.php
├── herramientas.php
├── cotizacion_visita.php
├── itinerario_ruta.php
└── evaluacion_turistica.php
```

## 9. Base de datos

La base de datos `turismo_tarija` contiene las tablas necesarias para gestionar la información turística y almacenar los registros del sistema.

Entre ellas:

- `atractivos`
- `servicios`
- `galeria`
- `experiencias`
- `reservas`
- `consultas`
- `usuarios`
- `cotizaciones_visita`
- `itinerarios_ruta`
- `evaluaciones_turisticas`

El archivo SQL incluido contiene la estructura de las tablas y los datos públicos iniciales. Los registros privados y las cuentas administrativas no se incluyen en el respaldo.

## 10. Autor

**Mixsat547**

Programación Web II  
Universidad Privada Domingo Savio (UPDS)  
Tarija – Bolivia  
Diciembre de 2026.
