<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "de_ultima";

$conexion_exitosa = false;
$error_bd = "";
$pdo = null;

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $conexion_exitosa = true;
} catch (PDOException $e) {
    $conexion_exitosa = false;
    $error_bd = $e->getMessage();
}

// Mapeo exacto de las 34 tablas
$tabla_map = [
    'anuncios' => 'anuncios',
    'articulos' => 'articulos',
    'autores' => 'autores',
    'categoria_de_publicaciones' => 'categorias_de_publicacion',
    'categoriadepublicaciones' => 'categorias_de_publicacion',
    'colaboradores' => 'colaboradores',
    'comentarios' => 'comentarios',
    'empleados' => 'empleados',
    'favoritos' => 'favoritos',
    'fuentes_de_informacion' => 'fuentes_de_informacion',
    'fuentesdeinformacion' => 'fuentes_de_informacion',
    'generos_literarios' => 'generos_literarios',
    'generosliterarios' => 'generos_literarios',
    'horario_de_empleados' => 'horario_de_empleados',
    'horariodeempleados' => 'horario_de_empleados',
    'imagenes' => 'imagenes',
    'lectores' => 'lectores',
    'mercancias' => 'mercancias',
    'noticias' => 'noticias',
    'pagos' => 'pagos',
    'patrocinadores' => 'patrocinadores',
    'publicaciones' => 'publicaciones',
    'publicidades' => 'publicidades',
    'sucursales' => 'sucursales',
    'suscripciones' => 'suscripciones',
    'temas' => 'temas',
    'tipoempleados' => 'tipos_empleados',
    'tipodepago' => 'tipo_de_pago',
    'tiposueldo' => 'tipo_de_sueldo',
    'tipolector' => 'tipo_lectores',
    'tiposuscripciones' => 'tipo_suscripcion',
    'videos' => 'videos',
    'votacionesarticulos' => 'votaciones_articulos',
    'votacionesautores' => 'votaciones_autores'
];