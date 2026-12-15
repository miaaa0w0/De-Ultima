<?php
// Iniciar sesión para Carrito, Likes, Comentarios, Membresías y Sistema de Roles
session_start();

// Reporte de errores activado
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Inicializar Estructuras de Datos en Sesión
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}
if (!isset($_SESSION['likes'])) {
    $_SESSION['likes'] = [
        '1' => 48,
        '2' => 35,
        '3' => 29,
        '4' => 19,
        '5' => 42,
        '6' => 27,
        '7' => 31,
        '8' => 22,
        'art1' => 54,
        'art2' => 39,
        'art3' => 41,
        'art4' => 28,
        'art5' => 33,
        'art6' => 45,
        'art7' => 19,
        'art8' => 50,
        'tk1' => 62,
        'tk2' => 41,
        'tk3' => 53,
        'tk4' => 38
    ];
}
if (!isset($_SESSION['comentarios_noticias'])) {
    $_SESSION['comentarios_noticias'] = [
        '1' => [
            ['autor' => 'Mabel Fan', 'texto' => 'Un analisis sumamente riguroso sobre la situacion tecnologica y de medios.', 'fecha' => date('d/m/Y H:i')],
            ['autor' => 'Lector Tijuana', 'texto' => 'Directo al punto como siempre se caracteriza este diario.', 'fecha' => date('d/m/Y H:i')]
        ],
        'art1' => [
            ['autor' => 'Profesor Tijuana', 'texto' => 'Excelente perspectiva sobre la etica periodistica en medios digitales.', 'fecha' => date('d/m/Y H:i')]
        ],
        'tk1' => [
            ['autor' => 'Redaccion', 'texto' => 'Informe especial disponible para todos los suscriptores.', 'fecha' => date('d/m/Y H:i')]
        ]
    ];
}

// DATOS DINÁMICOS DE CLIMA Y TIPO DE CAMBIO
$clima_tijuana = "21°C Soleado | Humedad: 58%";
$tipo_cambio_dolar = "USD/MXN Compra: $19.80 | Venta: $20.25";

// CONTROL DE LÍMITES DINÁMICOS ("VER MÁS NOTICIAS" Y "VER MÁS ARTÍCULOS")
$limite_noticias = isset($_GET['limite']) ? max(6, intval($_GET['limite'])) : 6;
$limite_articulos = isset($_GET['limite_articulos']) ? max(4, intval($_GET['limite_articulos'])) : 4;

// CONEXIÓN A BASE DE DATOS MYSQL (deultima_bd_completado)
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

// OBTENER Y CLASIFICAR ANUNCIOS DESDE LA TABLA 'anuncios'
$anuncios_lista = [];
if ($conexion_exitosa) {
    try {
        $stmt_anuncios = $pdo->query("SELECT * FROM `anuncios` LIMIT 10");
        $anuncios_lista = $stmt_anuncios->fetchAll();
    } catch (PDOException $e) {
        $anuncios_lista = [];
    }
}

// ANUNCIOS MUESTRA CLASIFICADOS DE RESPALDO (OFFLINE)
if (empty($anuncios_lista)) {
    $anuncios_lista = [
        [
            'id_anuncio' => 1,
            'titulo' => 'Cafeteria La Redaccion',
            'contenido' => 'El mejor cafe de grano en Tijuana para acompañar tus lecturas de madrugada. 20% de descuento a lectores.',
            'imagen' => 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=600&q=80',
            'tipo' => 'sidebar'
        ],
        [
            'id_anuncio' => 2,
            'titulo' => 'Libreria Nocturna Tijuana',
            'contenido' => 'Descuento especial en novelas periodisticas y literatura gotica con el codigo DEULTIMA.',
            'imagen' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=600&q=80',
            'tipo' => 'horizontal'
        ]
    ];
}

// MAPEO COMPLETO DE LAS TABLAS DE LA BASE DE DATOS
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

// FUNCIÓN AUXILIAR PARA DETECTAR LA LLAVE PRIMARIA DE CUALQUIER TABLA
function obtenerLlavePrimaria($pdo, $tabla) {
    try {
        $stmt = $pdo->query("DESCRIBE `$tabla`");
        $campos = $stmt->fetchAll();
        foreach ($campos as $c) {
            if ($c['Key'] === 'PRI') {
                return $c['Field'];
            }
        }
        return $campos[0]['Field'] ?? null;
    } catch (PDOException $e) {
        return null;
    }
}

// LÓGICA DE ROLES Y AUTENTICACIÓN
$mensaje_auth = "";

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['registro_lector'])) {
        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass_u = trim($_POST['password'] ?? '');

        if (!empty($nombre) && !empty($email) && !empty($pass_u)) {
            $_SESSION['usuario_lector'] = [
                'nombre' => $nombre,
                'email' => $email,
                'tipo' => 'Lector Registrado'
            ];
            
            if ($conexion_exitosa) {
                try {
                    $stmt_reg = $pdo->prepare("INSERT INTO `lectores` (`nombre`, `apellido`, `correo`, `fecha_registro`, `fecha_nacimiento`, `id_tipo_lectores`) VALUES (?, '', ?, CURDATE(), CURDATE(), 1)");
                    $stmt_reg->execute([$nombre, $email]);
                } catch (Exception $ex) {}
            }
            $mensaje_auth = "<div class='alert-success'>Cuenta creada exitosamente. Bienvenido(a) " . htmlspecialchars($nombre) . ".</div>";
        } else {
            $mensaje_auth = "<div class='alert-error'>Por favor llena todos los campos de registro.</div>";
        }
    }

    if (isset($_POST['login_lector'])) {
        $email = trim($_POST['email'] ?? '');
        $pass_u = trim($_POST['password'] ?? '');

        if (!empty($email) && !empty($pass_u)) {
            $nombre_lector = explode('@', $email)[0];
            $_SESSION['usuario_lector'] = [
                'nombre' => ucfirst($nombre_lector),
                'email' => $email,
                'tipo' => 'Lector Registrado'
            ];
            $mensaje_auth = "<div class='alert-success'>Bienvenido de nuevo, " . htmlspecialchars(ucfirst($nombre_lector)) . ".</div>";
        } else {
            $mensaje_auth = "<div class='alert-error'>Por favor ingresa tu correo y contraseña.</div>";
        }
    }

    if (isset($_POST['login_empleado'])) {
        $usuario_emp = trim($_POST['usuario_emp'] ?? '');
        $clave_emp = trim($_POST['clave_emp'] ?? '');

        if (($usuario_emp === 'admin' && $clave_emp === 'admin123') || ($usuario_emp === 'mabel' && $clave_emp === 'mabel2026')) {
            $_SESSION['usuario_empleado'] = [
                'usuario' => $usuario_emp,
                'nombre' => ($usuario_emp === 'mabel') ? 'Mabel Good' : 'Administrador',
                'puesto' => 'Redactor / Administrador'
            ];
            $mensaje_auth = "<div class='alert-success'>MODO EMPLEADO ACTIVADO. Sesion iniciada como " . htmlspecialchars($_SESSION['usuario_empleado']['nombre']) . ". Tienes permisos de CRUD completo (Insert, Update, Delete) en todas las tablas BD.</div>";
        } else {
            $mensaje_auth = "<div class='alert-error'>Credenciales de empleado invalidas. Usa usuario: admin / contraseña: admin123</div>";
        }
    }
}

$es_empleado = isset($_SESSION['usuario_empleado']);
$es_lector = isset($_SESSION['usuario_lector']);
$esta_autenticado = ($es_empleado || $es_lector);

if (isset($_GET['dar_like'])) {
    if (!$esta_autenticado) {
        header("Location: index.php?requiere_login=dar+un+like");
        exit;
    }
    $id_not = $_GET['dar_like'];
    if (!isset($_SESSION['likes'][$id_not])) {
        $_SESSION['likes'][$id_not] = 1;
    } else {
        $_SESSION['likes'][$id_not] += 1;
    }
    
    if ($conexion_exitosa && is_numeric($id_not)) {
        try {
            $stmt_like = $pdo->prepare("INSERT INTO `votaciones_articulos` (`estrellas`, `id_articulo`, `id_comentario`, `id_lector`, `id_fecha_publicacion`) VALUES (5, ?, 1, 1, 1)");
            $stmt_like->execute([$id_not]);
        } catch (Exception $e) {}
    }

    $ref = $_GET['ref'] ?? 'index.php';
    header("Location: " . $ref);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['publicar_comentario_noticia'])) {
    if (!$esta_autenticado) {
        header("Location: index.php?requiere_login=comentar");
        exit;
    }

    $id_noticia = $_POST['id_noticia'] ?? '1';
    $autor_nombre = trim($_POST['autor_nombre'] ?? '');
    
    if ($es_lector && empty($autor_nombre)) {
        $autor_nombre = $_SESSION['usuario_lector']['nombre'];
    } elseif ($es_empleado && empty($autor_nombre)) {
        $autor_nombre = $_SESSION['usuario_empleado']['nombre'];
    } elseif (empty($autor_nombre)) {
        $autor_nombre = 'Lector de Ultima';
    }

    $comentario_texto = trim($_POST['comentario_texto'] ?? '');

    if (!empty($comentario_texto)) {
        if (!isset($_SESSION['comentarios_noticias'][$id_noticia])) {
            $_SESSION['comentarios_noticias'][$id_noticia] = [];
        }

        $_SESSION['comentarios_noticias'][$id_noticia][] = [
            'autor' => $autor_nombre,
            'texto' => $comentario_texto,
            'fecha' => date('d/m/Y H:i')
        ];

        if ($conexion_exitosa) {
            try {
                $stmt_com = $pdo->prepare("INSERT INTO `comentarios` (`comentario`, `frcha_comentario`, `id_lector`, `id_articulo`) VALUES (?, NOW(), 1, 1)");
                $stmt_com->execute([$autor_nombre . ': ' . $comentario_texto]);
            } catch (Exception $e) {}
        }
    }

    $ref = $_POST['ref'] ?? 'index.php';
    header("Location: " . $ref);
    exit;
}

// CARRITO DE COMPRAS
if (isset($_GET['add_cart'])) {
    if (!$esta_autenticado) {
        header("Location: index.php?accion=tienda&requiere_login=comprar");
        exit;
    }

    $item_id = $_GET['add_cart'];
    $item_nombre = $_GET['item_nombre'] ?? 'Producto';
    $item_precio = floatval($_GET['item_precio'] ?? 0);

    if (isset($_SESSION['carrito'][$item_id])) {
        $_SESSION['carrito'][$item_id]['cantidad'] += 1;
    } else {
        $_SESSION['carrito'][$item_id] = [
            'id' => $item_id,
            'nombre' => $item_nombre,
            'precio' => $item_precio,
            'cantidad' => 1
        ];
    }
    header("Location: index.php?accion=carrito");
    exit;
}

if (isset($_GET['remove_cart'])) {
    $item_id = $_GET['remove_cart'];
    unset($_SESSION['carrito'][$item_id]);
    header("Location: index.php?accion=carrito");
    exit;
}

if (isset($_GET['clear_cart'])) {
    $_SESSION['carrito'] = [];
    header("Location: index.php?accion=carrito");
    exit;
}

// NAVEGACIÓN
$accion = $_GET['accion'] ?? 'inicio';
$es_tienda_especial = ($accion === 'tienda');
$es_vip_especial = ($accion === 'vip');
$es_carrito_especial = ($accion === 'carrito');
$es_login_especial = ($accion === 'login');

$requiere_login_modal = $_GET['requiere_login'] ?? null;
$es_ver = strpos($accion, 'ver') === 0 && !$es_tienda_especial && !$es_vip_especial && !$es_carrito_especial && !$es_login_especial;
$es_formulario = strpos($accion, 'formulario') === 0;
$es_editar = strpos($accion, 'editar') === 0;

$key_tabla = '';
if ($es_ver) {
    $key_tabla = substr($accion, 3);
} elseif ($es_formulario) {
    $key_tabla = substr($accion, 10);
} elseif ($es_editar) {
    $key_tabla = substr($accion, 6);
}
$nombre_tabla_real = $tabla_map[$key_tabla] ?? null;

$mensaje_post = "";

// OPERACIÓN DELETE (ELIMINAR REGISTRO)
// NAVEGACIÓN
$accion = $_GET['accion'] ?? 'inicio';
$es_tienda_especial = ($accion === 'tienda');
$es_vip_especial = ($accion === 'vip');
$es_carrito_especial = ($accion === 'carrito');
$es_login_especial = ($accion === 'login');

$requiere_login_modal = $_GET['requiere_login'] ?? null;
$es_ver = strpos($accion, 'ver') === 0 && !$es_tienda_especial && !$es_vip_especial && !$es_carrito_especial && !$es_login_especial;
$es_formulario = strpos($accion, 'formulario') === 0;
$es_editar = strpos($accion, 'editar') === 0;

$key_tabla = $es_ver ? substr($accion, 3) : ($es_formulario ? substr($accion, 10) : ($es_editar ? substr($accion, 6) : ''));
$nombre_tabla_real = $tabla_map[$key_tabla] ?? null;

$mensaje_post = "";

// ELIMINAR (DELETE)
if (isset($_GET['eliminar_id']) && $es_ver && $nombre_tabla_real && $conexion_exitosa && $es_empleado) {
    $pk_col = obtenerLlavePrimaria($pdo, $nombre_tabla_real);
    if ($pk_col) {
        try {
            $stmt_del = $pdo->prepare("DELETE FROM `$nombre_tabla_real` WHERE `$pk_col` = ?");
            $stmt_del->execute([$_GET['eliminar_id']]);
            $mensaje_post = "<div class='alert-success'>Registro eliminado correctamente de '$nombre_tabla_real'.</div>";
        } catch (PDOException $e) {
            $mensaje_post = "<div class='alert-error'>Error al eliminar: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // INSERTAR (INSERT)
    if (isset($_POST['guardar_registro'])) {
        if (!$es_empleado) {
            $mensaje_post = "<div class='alert-error'>ACCESO DENEGADO: Solo los empleados pueden guardar informacion.</div>";
        } else {
            $tabla_destino = $_POST['target_table'] ?? '';
            unset($_POST['guardar_registro'], $_POST['target_table']);

            if (isset($tabla_map[$tabla_destino]) && $conexion_exitosa) {
                $real_table = $tabla_map[$tabla_destino];
                $columnas = array_keys($_POST);
                $valores = array_values($_POST);
                $col_string = implode(", ", array_map(function($col) { return "`$col`"; }, $columnas));
                $param_string = implode(", ", array_fill(0, count($columnas), "?"));

                try {
                    $stmt_ins = $pdo->prepare("INSERT INTO `$real_table` ($col_string) VALUES ($param_string)");
                    $stmt_ins->execute($valores);
                    $mensaje_post = "<div class='alert-success'>Registro guardado correctamente en '$real_table'.</div>";
                } catch (PDOException $e) {
                    $mensaje_post = "<div class='alert-error'>Error al guardar: " . htmlspecialchars($e->getMessage()) . "</div>";
                }
            }
        }
    }

    // ACTUALIZAR (UPDATE)
    if (isset($_POST['actualizar_registro'])) {
        if (!$es_empleado) {
            $mensaje_post = "<div class='alert-error'>ACCESO DENEGADO: Solo los empleados pueden actualizar registros.</div>";
        } else {
            $tabla_destino = $_POST['target_table'] ?? '';
            $pk_col = $_POST['pk_col'] ?? '';
            $pk_val = $_POST['pk_val'] ?? '';
            unset($_POST['actualizar_registro'], $_POST['target_table'], $_POST['pk_col'], $_POST['pk_val']);

            if (isset($tabla_map[$tabla_destino]) && $conexion_exitosa && !empty($pk_col)) {
                $real_table = $tabla_map[$tabla_destino];
                $sets = [];
                $valores = [];
                foreach ($_POST as $col => $val) {
                    $sets[] = "`$col` = ?";
                    $valores[] = $val;
                }
                $valores[] = $pk_val;

                try {
                    $stmt_upd = $pdo->prepare("UPDATE `$real_table` SET " . implode(", ", $sets) . " WHERE `$pk_col` = ?");
                    $stmt_upd->execute($valores);
                    $mensaje_post = "<div class='alert-success'>Registro #$pk_val actualizado correctamente en '$real_table'.</div>";
                    $es_editar = false;
                    $es_ver = true;
                } catch (PDOException $e) {
                    $mensaje_post = "<div class='alert-error'>Error al actualizar: " . htmlspecialchars($e->getMessage()) . "</div>";
                }
            }
        }
    }

    if (isset($_POST['pagar_tarjeta'])) {
        $titular = trim($_POST['num_titular'] ?? '');
        $num_tarjeta = trim($_POST['num_tarjeta'] ?? '');
        $expira = trim($_POST['expira'] ?? '');
        $cvv = trim($_POST['cvv'] ?? '');

        if (!empty($titular) && !empty($num_tarjeta) && !empty($expira) && !empty($cvv)) {
            $total_pagado = 0;
            $adquirio_vip = false;
            $nombre_plan_vip = "";

            foreach ($_SESSION['carrito'] as $prod) {
                $total_pagado += ($prod['precio'] * $prod['cantidad']);
                $nombre_lower = strtolower($prod['nombre']);
                if (strpos($nombre_lower, 'suscripción') !== false || strpos($nombre_lower, 'suscripcion') !== false || strpos($nombre_lower, 'vip') !== false || strpos($nombre_lower, 'membresía') !== false || strpos($nombre_lower, 'membresia') !== false) {
                    $adquirio_vip = true;
                    $nombre_plan_vip = $prod['nombre'];
                }
            }

            if ($conexion_exitosa && $pdo) {
                try {
                    $stmt_pago = $pdo->prepare("INSERT INTO `pagos` (`cantidad`, `fecha_pago`, `estado`, `id_tipo_pago`, `id_suscripcion`, `id_lector`) VALUES (?, NOW(), 'Completado', 1, 1, 1)");
                    $stmt_pago->execute([$total_pagado]);
                } catch (Exception $ex) {}
            }

            if ($adquirio_vip) {
                $_SESSION['es_vip'] = true;
                $_SESSION['nombre_plan_vip'] = $nombre_plan_vip;
                $_SESSION['mostrar_modal_vip_bienvenida'] = true;
            }

            $_SESSION['carrito'] = [];
            $mensaje_post = "<div class='alert-success'>¡PAGO APROBADO EXITOSAMENTE! Se procesaron $" . number_format($total_pagado, 2) . " MXN. Titular: " . htmlspecialchars(strtoupper($titular)) . ".</div>";
        } else {
            $mensaje_post = "<div class='alert-error'>Por favor completa todos los campos del formulario de tarjeta.</div>";
        }
    }
}

$total_items_carrito = 0;
$monto_total_carrito = 0.0;
foreach ($_SESSION['carrito'] as $c_item) {
    $total_items_carrito += $c_item['cantidad'];
    $monto_total_carrito += ($c_item['precio'] * $c_item['cantidad']);
}
if (isset($_GET['eliminar_id']) && $es_ver && $nombre_tabla_real && $conexion_exitosa) {
    if (!$es_empleado) {
        $mensaje_post = "<div class='alert-error'>ACCESO DENEGADO: Solo los empleados pueden eliminar registros.</div>";
    } else {
        $pk_col = obtenerLlavePrimaria($pdo, $nombre_tabla_real);
        $id_del = $_GET['eliminar_id'];
        if ($pk_col) {
            try {
                $stmt_del = $pdo->prepare("DELETE FROM `$nombre_tabla_real` WHERE `$pk_col` = ?");
                $stmt_del->execute([$id_del]);
                $mensaje_post = "<div class='alert-success'>Registro #$id_del eliminado correctamente de '$nombre_tabla_real'.</div>";
            } catch (PDOException $e) {
                $mensaje_post = "<div class='alert-error'>Error al eliminar registro: " . htmlspecialchars($e->getMessage()) . "</div>";
            }
        }
    }
}

// OPERACIONES POST: INSERT, UPDATE Y PAGO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // INSERTAR REGISTRO
    if (isset($_POST['guardar_registro'])) {
        if (!$es_empleado) {
            $mensaje_post = "<div class='alert-error'>ACCESO DENEGADO: Solo los empleados o redactores con contraseña pueden guardar informacion en la base de datos.</div>";
        } else {
            $tabla_destino = $_POST['target_table'] ?? '';
            unset($_POST['guardar_registro'], $_POST['target_table']);

            if (isset($tabla_map[$tabla_destino]) && $conexion_exitosa) {
                $real_table = $tabla_map[$tabla_destino];
                $columnas = array_keys($_POST);
                $valores = array_values($_POST);
                
                $col_string = implode(", ", array_map(function($col) { return "`$col`"; }, $columnas));
                $param_string = implode(", ", array_fill(0, count($columnas), "?"));

                try {
                    $sql_insert = "INSERT INTO `$real_table` ($col_string) VALUES ($param_string)";
                    $stmt_ins = $pdo->prepare($sql_insert);
                    $stmt_ins->execute($valores);
                    $mensaje_post = "<div class='alert-success'>Registro guardado correctamente por el empleado en '$real_table'.</div>";
                } catch (PDOException $e) {
                    $mensaje_post = "<div class='alert-error'>Error al guardar en la base de datos: " . htmlspecialchars($e->getMessage()) . "</div>";
                }
            }
        }
    }

    // ACTUALIZAR REGISTRO (UPDATE)
    if (isset($_POST['actualizar_registro'])) {
        if (!$es_empleado) {
            $mensaje_post = "<div class='alert-error'>ACCESO DENEGADO: Solo los empleados pueden actualizar registros.</div>";
        } else {
            $tabla_destino = $_POST['target_table'] ?? '';
            $pk_col = $_POST['pk_col'] ?? '';
            $pk_val = $_POST['pk_val'] ?? '';
            unset($_POST['actualizar_registro'], $_POST['target_table'], $_POST['pk_col'], $_POST['pk_val']);

            if (isset($tabla_map[$tabla_destino]) && $conexion_exitosa && !empty($pk_col)) {
                $real_table = $tabla_map[$tabla_destino];
                $sets = [];
                $valores = [];
                foreach ($_POST as $col => $val) {
                    $sets[] = "`$col` = ?";
                    $valores[] = $val;
                }
                $valores[] = $pk_val;
                $set_string = implode(", ", $sets);

                try {
                    $sql_update = "UPDATE `$real_table` SET $set_string WHERE `$pk_col` = ?";
                    $stmt_upd = $pdo->prepare($sql_update);
                    $stmt_upd->execute($valores);
                    $mensaje_post = "<div class='alert-success'>Registro #$pk_val actualizado correctamente en '$real_table'.</div>";
                    // Redirigir vista a tabla actualizada
                    $accion = 'ver' . $tabla_destino;
                    $es_editar = false;
                    $es_ver = true;
                    $key_tabla = $tabla_destino;
                    $nombre_tabla_real = $real_table;
                } catch (PDOException $e) {
                    $mensaje_post = "<div class='alert-error'>Error al actualizar registro: " . htmlspecialchars($e->getMessage()) . "</div>";
                }
            }
        }
    }

    if (isset($_POST['pagar_tarjeta'])) {
        $titular = trim($_POST['num_titular'] ?? '');
        $num_tarjeta = trim($_POST['num_tarjeta'] ?? '');
        $expira = trim($_POST['expira'] ?? '');
        $cvv = trim($_POST['cvv'] ?? '');

        if (!empty($titular) && !empty($num_tarjeta) && !empty($expira) && !empty($cvv)) {
            $total_pagado = 0;
            $adquirio_vip = false;
            $nombre_plan_vip = "";

            foreach ($_SESSION['carrito'] as $prod) {
                $total_pagado += ($prod['precio'] * $prod['cantidad']);
                $nombre_lower = strtolower($prod['nombre']);
                if (strpos($nombre_lower, 'suscripción') !== false || strpos($nombre_lower, 'suscripcion') !== false || strpos($nombre_lower, 'vip') !== false || strpos($nombre_lower, 'membresía') !== false || strpos($nombre_lower, 'membresia') !== false) {
                    $adquirio_vip = true;
                    $nombre_plan_vip = $prod['nombre'];
                }
            }

            if ($conexion_exitosa && $pdo) {
                try {
                    $stmt_pago = $pdo->prepare("INSERT INTO `pagos` (`cantidad`, `fecha_pago`, `estado`, `id_tipo_pago`, `id_suscripcion`, `id_lector`) VALUES (?, NOW(), 'Completado', 1, 1, 1)");
                    $stmt_pago->execute([$total_pagado]);
                } catch (Exception $ex) {}
            }

            if ($adquirio_vip) {
                $_SESSION['es_vip'] = true;
                $_SESSION['nombre_plan_vip'] = $nombre_plan_vip;
                $_SESSION['mostrar_modal_vip_bienvenida'] = true;
            }

            $_SESSION['carrito'] = [];
            $mensaje_post = "<div class='alert-success'>¡PAGO APROBADO EXITOSAMENTE! Se procesaron $" . number_format($total_pagado, 2) . " MXN. Titular: " . htmlspecialchars(strtoupper($titular)) . ".</div>";
        } else {
            $mensaje_post = "<div class='alert-error'>Por favor completa todos los campos del formulario de tarjeta.</div>";
        }
    }
}

$total_items_carrito = 0;
$monto_total_carrito = 0.0;
foreach ($_SESSION['carrito'] as $c_item) {
    $total_items_carrito += $c_item['cantidad'];
    $monto_total_carrito += ($c_item['precio'] * $c_item['cantidad']);
}

// NOTICIAS TICKER DE CINTA SUPERIOR
$noticias_ticker = [
    [
        'id' => 'tk1',
        'hora' => '15:30',
        'titulo' => 'COBERTURA ESPECIAL: Redaccion de De Ultima publica informe completo sobre hemeroteca digital.',
        'contenido' => "TIJUANA, B.C. — El equipo de investigacion periodistica de De Ultima ha culminado la integracion de su moderna hemeroteca digital interactiva.\n\nEn un esfuerzo sin precedentes para salvaguardar la memoria historica y periodistica de la region fronteriza, la mesa de redaccion encabezada por Mabel Good puso a disposicion publica mas de un centenar de reportajes de investigacion, expedientes archivados y registros documentales.\n\nTodos los lectores registrados y suscriptores VIP podran consultar ediciones en PDF completas, asi como verificar las fuentes directas de informacion almacenadas en la base de datos MySQL institucional.",
        'imagen' => 'img/noticia_1.jpg',
        'fecha' => date('Y-m-d 15:30:00')
    ],
    [
        'id' => 'tk2',
        'hora' => '14:15',
        'titulo' => 'TIJUANA B.C.: Avances importantes en infraestructura de medios independientes.',
        'contenido' => "TIJUANA, B.C. — Representantes del periodismo independiente en la frontera de Tijuana anunciaron una nueva alianza para fortalecer la libertad de expresion y la seguridad digital del gremio.\n\nDurante una conferencia matutina en la zona centro de la ciudad, se destacaron los nuevos sistemas tecnologicos integrados para la distribucion directa de noticias sin censura ni intermediarios.\n\n'La informacion debe llegar de manera clara, transparente y veraz a cada ciudadano de Baja California', indico el comite editorial durante la presentacion formal del proyecto.",
        'imagen' => 'img/noticia_2.jpg',
        'fecha' => date('Y-m-d 14:15:00')
    ],
    [
        'id' => 'tk3',
        'hora' => '13:00',
        'titulo' => 'MABEL GOOD: Continuamos entregando periodismo sin rodeos en la edicion vespertina.',
        'contenido' => "REDACCIÓN DE ÚLTIMA — La redactora principal Mabel Good dirigio un mensaje especial a la comunidad de lectores, reiterando el compromiso inquebrantable de la firma con el periodismo critico y objetivo.\n\n'En un entorno saturado de titulares distorsionados, nuestra labor diaria consiste en desmenuzar la realidad social y presentar los hechos tal como ocurren', enfatizo durante la sesion vespertina de redaccion.\n\nLa edicion de hoy incluye investigaciones sobre infraestructura local, analisis economico sobre el tipo de cambio del dolar y seguimiento constante a los temas comunitarios mas relevantes.",
        'imagen' => 'img/noticia_3.jpg',
        'fecha' => date('Y-m-d 13:00:00')
    ],
    [
        'id' => 'tk4',
        'hora' => '11:45',
        'titulo' => 'TIENDA OFICIAL: Nuevas mercancias de edicion especial disponibles en catalogo.',
        'contenido' => "TIJUANA, B.C. — La division comercial de De Ultima presento oficialmente su nueva coleccion de mercancias oficiales para los lectores del portal.\n\nEntre los articulos destacados se encuentran tazas ceramicas de redaccion periodistica, sudaderas oficiales de algodon pesado, termos termicos de acero inoxidable y llaveros de coleccion grabados en laser.\n\nTodas las compras realizadas a traves de la plataforma cuentan con modulo de cobro seguro con tarjeta bancaria y descuentos especiales del 15% para usuarios VIP.",
        'imagen' => 'img/noticia_4.jpg',
        'fecha' => date('Y-m-d 11:45:00')
    ]
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DE ÚLTIMA — Periódico Digital</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&family=VT323&display=swap" rel="stylesheet">

    <style>
        :root {
            --pale-sky: #C9E0EB;       
            --dusty-denim: #739285;    
            --deep-lilac: #8350C4;     
            --midnight-violet: #402847;
            --shadow-grey: #262423;    
        }

        * { box-sizing: border-box; margin: 0; padding: 0; border-radius: 0 !important; }

        body {
            background-color: var(--shadow-grey);
            color: var(--pale-sky);
            font-family: 'Montserrat', sans-serif;
            background-image: linear-gradient(180deg, var(--shadow-grey) 0%, var(--midnight-violet) 100%);
            background-attachment: fixed;
            min-height: 100vh;
            padding-bottom: 50px;
        }

        .news-img-box {
            width: 100%;
            overflow: hidden;
            border: 1px solid var(--deep-lilac);
            margin-bottom: 14px;
            background: var(--shadow-grey);
        }

        .news-img-featured { width: 100%; height: 320px; object-fit: cover; display: block; filter: brightness(0.95) contrast(1.05); transition: transform 0.3s ease; }
        .news-img-sub { width: 100%; height: 160px; object-fit: cover; display: block; filter: brightness(0.95) contrast(1.05); transition: transform 0.3s ease; }

        .news-card-featured:hover .news-img-featured,
        .news-card-sub:hover .news-img-sub { transform: scale(1.02); }

        .news-ticker-bar {
            background: #19101c;
            border-bottom: 1px solid var(--deep-lilac);
            display: flex;
            align-items: center;
            overflow: hidden;
            height: 38px;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .ticker-badge {
            background: #ff4757;
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 900;
            padding: 0 16px;
            height: 100%;
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
            letter-spacing: 1px;
            z-index: 10;
            border-right: 2px solid var(--deep-lilac);
        }

        .pulse-dot { width: 8px; height: 8px; background: #ffffff; display: inline-block; animation: pulse 1.2s infinite; }
        @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.2; } 100% { opacity: 1; } }

        .ticker-marquee-wrapper { overflow: hidden; white-space: nowrap; width: 100%; }
        .ticker-marquee-content { display: inline-block; white-space: nowrap; animation: marquee 70s linear infinite; }
        .ticker-marquee-content:hover { animation-play-state: paused; }
        .ticker-item { display: inline-block; font-size: 0.8rem; font-weight: 700; color: var(--pale-sky); margin-right: 40px; text-transform: uppercase; cursor: pointer; transition: color 0.2s ease; }
        .ticker-item:hover { color: #ff4757; text-decoration: underline; }
        .ticker-item span.time { color: var(--dusty-denim); margin-right: 6px; }

        @keyframes marquee { 0% { transform: translateX(0%); } 100% { transform: translateX(-50%); } }

        .header-top-line { height: 4px; background: var(--deep-lilac); }
        .site-header { background: var(--midnight-violet); border-bottom: 2px solid var(--deep-lilac); padding: 20px 30px; }
        .header-main-flex { max-width: 1380px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; gap: 20px; }
        .brand-block { display: flex; flex-direction: column; align-items: flex-start; }
        .site-logo { font-size: 3.5rem; font-weight: 900; color: var(--pale-sky); text-transform: uppercase; letter-spacing: 3px; line-height: 1; margin-bottom: 6px; }
        .site-slogan { font-size: 0.9rem; color: var(--pale-sky); background: var(--shadow-grey); padding: 5px 14px; border: 1px solid var(--dusty-denim); text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; }

        .mabel-character-card { background: var(--shadow-grey); border: 1px solid var(--deep-lilac); border-left: 4px solid var(--dusty-denim); padding: 12px 18px; display: flex; align-items: center; gap: 15px; min-width: 280px; }
        .mabel-avatar-frame { width: 50px; height: 50px; background: var(--deep-lilac); border: 1px solid var(--pale-sky); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.2rem; color: var(--pale-sky); flex-shrink: 0; }
        .mabel-info { display: flex; flex-direction: column; }
        .mabel-name { font-size: 0.95rem; font-weight: 800; color: var(--pale-sky); text-transform: uppercase; letter-spacing: 0.5px; }
        .mabel-role { font-size: 0.75rem; color: var(--dusty-denim); font-weight: 600; text-transform: uppercase; margin-top: 2px; }

        .header-bar-meta { background: var(--shadow-grey); border-bottom: 1px solid var(--deep-lilac); padding: 10px 30px; font-size: 0.78rem; color: var(--dusty-denim); font-weight: 700; text-transform: uppercase; }
        .meta-container { max-width: 1380px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .meta-widget-box { display: flex; gap: 15px; align-items: center; }
        .meta-widget-item { background: var(--midnight-violet); border: 1px solid var(--deep-lilac); padding: 3px 10px; color: var(--pale-sky); font-size: 0.75rem; font-weight: 800; }

        .main-wrapper { max-width: 1380px; margin: 30px auto; padding: 0 20px; }

        /* REPRODUCTOR MULTIMEDIA */
        .music-player-container { background: var(--midnight-violet); border: 1px solid var(--deep-lilac); border-left: 5px solid var(--deep-lilac); padding: 18px 22px; margin-bottom: 30px; display: flex; flex-direction: column; gap: 15px; }
        .music-player-top { display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap; }
        .music-player-info { display: flex; align-items: center; gap: 15px; }
        .music-icon-badge { background: var(--deep-lilac); color: var(--pale-sky); font-size: 0.85rem; padding: 10px; display: flex; align-items: center; justify-content: center; font-weight: bold; border: 1px solid var(--pale-sky); flex-shrink: 0; letter-spacing: 1px; }
        .music-details h4 { font-size: 0.95rem; font-weight: 800; color: var(--pale-sky); text-transform: uppercase; letter-spacing: 0.5px; }
        .music-details p { font-size: 0.78rem; color: var(--dusty-denim); font-weight: 600; text-transform: uppercase; margin-top: 2px; }
        .music-controls-box { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .music-btn { background: var(--shadow-grey); color: var(--pale-sky); border: 1px solid var(--deep-lilac); padding: 7px 12px; font-weight: 800; font-size: 0.8rem; cursor: pointer; text-transform: uppercase; transition: background-color 0.2s ease, color 0.2s ease; }
        .music-btn:hover { background: var(--deep-lilac); color: var(--pale-sky); }
        .music-select { background: var(--shadow-grey); color: var(--pale-sky); border: 1px solid var(--deep-lilac); padding: 7px 10px; font-family: inherit; font-size: 0.8rem; cursor: pointer; max-width: 280px; }
        .music-toggle-label { font-size: 0.78rem; color: var(--pale-sky); display: flex; align-items: center; gap: 6px; font-weight: 700; cursor: pointer; background: var(--shadow-grey); padding: 6px 10px; border: 1px solid rgba(131, 80, 196, 0.4); user-select: none; }

        /* ANUNCIOS Y BANNERS */
        .ad-card-sidebar { background: var(--shadow-grey); border: 1px solid var(--deep-lilac); padding: 14px; margin-top: 10px; }
        .ad-tag-badge { font-size: 0.65rem; background: var(--deep-lilac); color: var(--pale-sky); padding: 2px 6px; font-weight: 800; text-transform: uppercase; display: inline-block; margin-bottom: 8px; }
        .ad-title { font-size: 0.92rem; font-weight: 800; color: var(--pale-sky); margin-bottom: 6px; text-transform: uppercase; }
        .ad-desc { font-size: 0.78rem; color: var(--pale-sky); opacity: 0.9; line-height: 1.35; margin-bottom: 10px; }
        .ad-img-box { width: 100%; height: 110px; border: 1px solid rgba(201, 224, 235, 0.2); overflow: hidden; margin-bottom: 8px; }
        .ad-img-box img { width: 100%; height: 100%; object-fit: cover; }

        .ad-banner-horizontal { background: var(--midnight-violet); border: 1px solid var(--dusty-denim); border-left: 4px solid var(--dusty-denim); padding: 14px 20px; margin-bottom: 25px; display: flex; align-items: center; justify-content: space-between; gap: 15px; flex-wrap: wrap; }
        .ad-banner-leaderboard { background: #150d18; border: 1px solid var(--deep-lilac); padding: 12px 20px; margin-bottom: 25px; text-align: center; display: flex; align-items: center; justify-content: space-between; }
        .ad-corner-toast { position: fixed; bottom: 60px; right: 20px; width: 280px; background: var(--midnight-violet); border: 2px solid #ff4757; padding: 12px; z-index: 840; box-shadow: 0 4px 15px rgba(0,0,0,0.8); }
        .ad-card-infeed { background: var(--midnight-violet); border: 1px dashed var(--deep-lilac); padding: 16px; margin: 15px 0; display: flex; gap: 15px; align-items: center; }
        .ad-sticky-bottom { position: fixed; bottom: 0; left: 0; width: 100%; background: #150d18; border-top: 3px solid #ff4757; padding: 10px 20px; z-index: 850; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 -5px 15px rgba(0,0,0,0.7); }

        .product-card-large { background: var(--midnight-violet); border: 1px solid var(--deep-lilac); padding: 18px; display: flex; flex-direction: column; justify-content: space-between; }
        .product-img-frame { width: 100%; height: 190px; background: var(--shadow-grey); border: 1px solid var(--deep-lilac); margin-bottom: 14px; overflow: hidden; display: flex; align-items: center; justify-content: center; }
        .product-img { width: 100%; height: 100%; object-fit: cover; filter: contrast(1.05) brightness(0.95); transition: transform 0.3s ease; }
        .product-card-large:hover .product-img { transform: scale(1.04); }
        .product-price-large { font-family: 'VT323', monospace; font-size: 2rem; color: var(--pale-sky); font-weight: bold; }
        .btn-buy-large { background: var(--deep-lilac); color: var(--pale-sky); border: none; padding: 10px 16px; font-weight: 700; cursor: pointer; text-transform: uppercase; font-size: 0.85rem; text-decoration: none; display: inline-block; text-align: center; }
        .btn-buy-large:hover { background: var(--pale-sky); color: var(--shadow-grey); }

        .btn-like-goth { background: var(--midnight-violet); color: var(--pale-sky); border: 1px solid var(--deep-lilac); padding: 6px 14px; font-weight: 800; font-size: 0.8rem; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; text-transform: uppercase; }
        .btn-like-goth:hover { background: var(--deep-lilac); color: var(--pale-sky); }
        .btn-pdf-goth { background: var(--dusty-denim); color: var(--shadow-grey); border: 1px solid var(--pale-sky); padding: 6px 14px; font-weight: 800; font-size: 0.8rem; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; text-transform: uppercase; }
        .btn-pdf-goth:hover { background: var(--pale-sky); color: var(--shadow-grey); }

        .comments-box-goth { margin-top: 15px; background: var(--midnight-violet); border: 1px solid rgba(131, 80, 196, 0.4); padding: 14px; }
        .comments-title { font-size: 0.85rem; font-weight: 800; color: var(--pale-sky); text-transform: uppercase; margin-bottom: 10px; border-bottom: 1px solid rgba(201, 224, 235, 0.15); padding-bottom: 4px; }
        .comment-item { background: var(--shadow-grey); border-left: 3px solid var(--dusty-denim); padding: 8px 10px; margin-bottom: 8px; }
        .comment-author { font-size: 0.78rem; font-weight: 800; color: var(--dusty-denim); text-transform: uppercase; }
        .comment-date { font-size: 0.7rem; color: var(--pale-sky); opacity: 0.7; float: right; }
        .comment-text { font-size: 0.82rem; color: var(--pale-sky); margin-top: 4px; line-height: 1.3; }
        .comment-form-grid { display: flex; flex-direction: column; gap: 8px; margin-top: 10px; }
        .comment-input-short { background: var(--shadow-grey); border: 1px solid var(--deep-lilac); padding: 6px 8px; color: var(--pale-sky); font-family: inherit; font-size: 0.8rem; }
        .comment-btn-send { background: var(--deep-lilac); color: var(--pale-sky); border: none; padding: 6px 12px; font-weight: 800; font-size: 0.75rem; text-transform: uppercase; cursor: pointer; align-self: flex-end; }

        .modal-overlay { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(15, 10, 18, 0.88); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; z-index: 9999; }
        .modal-box { background: var(--midnight-violet); border: 2px solid var(--deep-lilac); border-top: 6px solid var(--deep-lilac); padding: 30px; max-width: 580px; width: 90%; position: relative; box-shadow: 0 10px 30px rgba(0,0,0,0.8); max-height: 90vh; overflow-y: auto; }
        .modal-close-btn { position: absolute; top: 10px; right: 15px; color: var(--pale-sky); font-size: 1.5rem; font-weight: 900; text-decoration: none; cursor: pointer; background: transparent; border: none; }

        .news-editorial-layout { display: grid; grid-template-columns: 2.8fr 1.2fr; gap: 25px; margin-bottom: 35px; }
        @media (max-width: 1050px) { .news-editorial-layout { grid-template-columns: 1fr; } }

        .news-hero-container { background: var(--midnight-violet); border: 1px solid var(--deep-lilac); padding: 24px; }
        .section-headline-title { font-size: 1.5rem; font-weight: 800; color: var(--pale-sky); border-bottom: 2px solid var(--deep-lilac); padding-bottom: 8px; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 0.5px; display: flex; justify-content: space-between; align-items: center; }
        .section-headline-title small { font-size: 0.75rem; color: var(--dusty-denim); }

        .news-cards-stack { display: flex; flex-direction: column; gap: 20px; }
        .news-card-featured { background: var(--shadow-grey); border: 1px solid var(--deep-lilac); border-left: 5px solid var(--deep-lilac); padding: 20px; }
        .news-card-secondary-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        @media (max-width: 700px) { .news-card-secondary-grid { grid-template-columns: 1fr; } }
        .news-card-sub { background: var(--shadow-grey); border: 1px solid rgba(131, 80, 196, 0.3); padding: 16px; display: flex; flex-direction: column; justify-content: space-between; }
        .news-card-sub:hover { border-color: var(--deep-lilac); }

        /* SECCIÓN INDEPENDIENTE DE ARTÍCULOS DE OPINIÓN */
        .articles-section-block {
            background: var(--midnight-violet);
            border: 1px solid var(--dusty-denim);
            border-top: 4px solid var(--dusty-denim);
            padding: 24px;
            margin-bottom: 35px;
        }

        .articles-grid-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 15px;
        }

        @media (max-width: 850px) {
            .articles-grid-container { grid-template-columns: 1fr; }
        }

        .article-card-box {
            background: var(--shadow-grey);
            border: 1px solid var(--deep-lilac);
            border-left: 4px solid var(--dusty-denim);
            padding: 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .article-author-tag {
            font-size: 0.75rem;
            color: var(--dusty-denim);
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .contenido-desplegable { display: none; margin-top: 15px; border-top: 1px dashed var(--dusty-denim); padding-top: 12px; }
        .news-tag { background: var(--deep-lilac); color: var(--pale-sky); font-size: 0.68rem; font-weight: 800; padding: 3px 8px; text-transform: uppercase; display: inline-block; margin-bottom: 10px; width: fit-content; }
        .news-title-lead { font-size: 1.35rem; font-weight: 800; color: var(--pale-sky); margin-bottom: 10px; line-height: 1.3; }
        .news-title-sub { font-size: 1.05rem; font-weight: 700; color: var(--pale-sky); margin-bottom: 8px; line-height: 1.3; }
        .news-body-text { color: var(--pale-sky); font-size: 0.92rem; line-height: 1.6; margin-bottom: 12px; white-space: pre-line; }

        .sidebar-container { background: var(--midnight-violet); border: 1px solid var(--deep-lilac); padding: 24px; display: flex; flex-direction: column; gap: 20px; }
        .sidebar-block { background: var(--shadow-grey); border: 1px solid rgba(131, 80, 196, 0.4); padding: 16px; }
        .sidebar-title { font-size: 1.05rem; font-weight: 800; color: var(--pale-sky); text-transform: uppercase; border-bottom: 1px solid var(--deep-lilac); padding-bottom: 8px; margin-bottom: 14px; }
        .sidebar-list { list-style: none; }
        .sidebar-list li { padding: 8px 0; border-bottom: 1px dashed rgba(201, 224, 235, 0.12); display: flex; justify-content: space-between; align-items: center; }
        .sidebar-list a { color: var(--pale-sky); text-decoration: none; font-size: 0.85rem; font-weight: 600; }
        .sidebar-list a:hover { color: var(--dusty-denim); }
        .sidebar-badge { font-size: 0.72rem; background: var(--midnight-violet); border: 1px solid var(--dusty-denim); color: var(--dusty-denim); padding: 2px 6px; font-weight: 700; }

        .store-vip-section { background: var(--midnight-violet); border: 1px solid var(--deep-lilac); padding: 24px; margin-bottom: 35px; }
        .headline-access-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        @media (max-width: 800px) { .headline-access-grid { grid-template-columns: 1fr; } }

        .big-goth-btn { background: var(--shadow-grey); border: 1px solid var(--deep-lilac); border-left: 4px solid var(--deep-lilac); padding: 20px; display: flex; align-items: center; justify-content: space-between; text-decoration: none; color: var(--pale-sky); transition: border-color 0.2s ease, background-color 0.2s ease; }
        .big-goth-btn:hover { border-color: var(--pale-sky); background: var(--midnight-violet); }
        .big-goth-btn.btn-vip { border-left-color: var(--dusty-denim); }
        .btn-text strong { font-size: 1.15rem; font-weight: 800; display: block; margin-bottom: 4px; text-transform: uppercase; }
        .btn-text small { color: var(--dusty-denim); font-size: 0.85rem; }

        .monster-nav-container { background: var(--midnight-violet); border: 1px solid var(--deep-lilac); padding: 24px; margin-bottom: 35px; }
        .monster-nav-container li { list-style: none; margin: 4px 0; }
        .monster-nav-container li a { color: var(--pale-sky); text-decoration: none; font-weight: 600; }
        .monster-nav-container li a:hover { color: var(--dusty-denim); text-decoration: underline; }
        .monster-nav-header { font-size: 1.35rem; font-weight: 800; color: var(--pale-sky); border-bottom: 1px solid var(--deep-lilac); padding-bottom: 10px; margin-bottom: 20px; text-transform: uppercase; }
        .monster-menu-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        @media (max-width: 1100px) { .monster-menu-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 700px) { .monster-menu-grid { grid-template-columns: 1fr; } }

        .menu-category { background: var(--shadow-grey); border: 1px solid var(--deep-lilac); border-left: 4px solid var(--deep-lilac); padding: 16px; }
        .menu-category h4 { font-size: 0.95rem; font-weight: 800; color: var(--pale-sky); margin-bottom: 12px; border-bottom: 1px solid rgba(201, 224, 235, 0.15); padding-bottom: 6px; text-transform: uppercase; }
        .clean-menu-list { list-style: none; }
        .clean-menu-list li { background: var(--midnight-violet); border: 1px solid rgba(131, 80, 196, 0.2); padding: 8px 10px; margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center; }
        .clean-menu-list a.item-title { color: var(--pale-sky); font-weight: 600; font-size: 0.82rem; text-decoration: none; }
        .clean-menu-list a.item-title:hover { color: var(--dusty-denim); }
        .clean-menu-list a.link-form { color: var(--pale-sky); font-size: 0.72rem; background: rgba(115, 146, 133, 0.2); border: 1px solid var(--dusty-denim); padding: 3px 8px; text-decoration: none; font-weight: 600; }
        .clean-menu-list a.link-form:hover { background: var(--deep-lilac); color: var(--pale-sky); border-color: var(--deep-lilac); }

        .alert-success { background: rgba(115, 146, 133, 0.25); border: 1px solid var(--dusty-denim); color: var(--pale-sky); padding: 12px; margin-bottom: 20px; font-weight: 600; }
        .alert-error { background: rgba(131, 80, 196, 0.25); border: 1px solid var(--deep-lilac); color: var(--pale-sky); padding: 12px; margin-bottom: 20px; }

        .dedicated-page-header { background: var(--midnight-violet); border: 1px solid var(--deep-lilac); padding: 25px; margin-bottom: 25px; }
        .dedicated-title { font-size: 2.2rem; font-weight: 800; color: var(--pale-sky); text-transform: uppercase; }

        .product-grid-large { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 35px; }
        @media (max-width: 900px) { .product-grid-large { grid-template-columns: 1fr; } }

        .vip-grid-large { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 35px; }
        @media (max-width: 900px) { .vip-grid-large { grid-template-columns: 1fr; } }

        .vip-card-large { background: var(--midnight-violet); border: 1px solid var(--deep-lilac); padding: 22px; display: flex; flex-direction: column; justify-content: space-between; }
        .btn-vip-large { background: var(--dusty-denim); color: var(--shadow-grey); border: none; padding: 10px; font-size: 0.9rem; font-weight: 800; cursor: pointer; text-transform: uppercase; text-decoration: none; display: block; text-align: center; }
        .btn-vip-large:hover { background: var(--pale-sky); }

        .table-view-container { background: var(--midnight-violet); border: 1px solid var(--deep-lilac); padding: 22px; margin-bottom: 35px; }
        .table-header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; border-bottom: 1px solid var(--deep-lilac); padding-bottom: 10px; flex-wrap: wrap; gap: 10px; }
        .table-title { font-size: 1.8rem; font-weight: 800; color: var(--pale-sky); text-transform: uppercase; }
        .btn-goth-action { background: var(--deep-lilac); color: var(--pale-sky); padding: 7px 14px; border: 1px solid var(--pale-sky); text-decoration: none; font-weight: 700; font-size: 0.82rem; text-transform: uppercase; display: inline-block; }

        /* BOTONES DE ACCIÓN CRUD EN TABLA */
        .btn-crud-edit { background: var(--dusty-denim); color: var(--shadow-grey); padding: 4px 10px; border: 1px solid var(--pale-sky); text-decoration: none; font-weight: 800; font-size: 0.75rem; text-transform: uppercase; display: inline-block; margin-right: 4px; }
        .btn-crud-edit:hover { background: var(--pale-sky); color: var(--shadow-grey); }
        .btn-crud-delete { background: #b3263a; color: #ffffff; padding: 4px 10px; border: 1px solid #ff6b6b; text-decoration: none; font-weight: 800; font-size: 0.75rem; text-transform: uppercase; display: inline-block; }
        .btn-crud-delete:hover { background: #ff4757; }

        .responsive-table { width: 100%; overflow-x: auto; }
        .goth-table { width: 100%; border-collapse: collapse; font-size: 0.85rem; text-align: left; }
        .goth-table th { background: var(--shadow-grey); color: var(--pale-sky); padding: 10px; border: 1px solid var(--deep-lilac); text-transform: uppercase; font-weight: 800; }
        .goth-table td { padding: 8px 10px; border: 1px solid rgba(131, 80, 196, 0.2); color: var(--pale-sky); }

        .goth-form { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; }
        .form-group { display: flex; flex-direction: column; gap: 5px; }
        .form-group label { font-size: 0.85rem; color: var(--pale-sky); font-weight: 700; text-transform: uppercase; }
        .form-input { background: var(--shadow-grey); border: 1px solid var(--deep-lilac); padding: 8px; color: var(--pale-sky); font-family: inherit; }
        .btn-submit { background: var(--deep-lilac); color: var(--pale-sky); border: none; padding: 10px 24px; font-size: 0.95rem; font-weight: 800; cursor: pointer; text-transform: uppercase; }

        .site-footer { background: var(--shadow-grey); border-top: 2px solid var(--deep-lilac); padding: 35px 20px; margin-top: 40px; text-align: center; }
        .footer-logo { font-size: 1.8rem; font-weight: 900; color: var(--pale-sky); text-transform: uppercase; letter-spacing: 1px; }
        .footer-slogan { font-size: 0.85rem; color: var(--dusty-denim); margin-bottom: 18px; font-weight: 700; text-transform: uppercase; }
        .footer-links { display: flex; justify-content: center; flex-wrap: wrap; gap: 15px; margin-bottom: 20px; }
        .footer-links a { color: var(--pale-sky); text-decoration: none; font-size: 0.82rem; font-weight: 700; text-transform: uppercase; }
        .footer-links a:hover { color: var(--dusty-denim); }
        .btn-about-footer { background: var(--deep-lilac); color: var(--pale-sky); padding: 8px 16px; border: 1px solid var(--pale-sky); font-weight: 800; font-size: 0.8rem; text-transform: uppercase; text-decoration: none; cursor: pointer; display: inline-block; }
    </style>
</head>
<body>

    <!-- CINTA DE ÚLTIMA HORA CON NOTICIAS INTERACTIVAS -->
    <div class="news-ticker-bar">
        <div class="ticker-badge">
            <span class="pulse-dot"></span> ULTIMA HORA
        </div>
        <div class="ticker-marquee-wrapper">
            <div class="ticker-marquee-content">
                <?php 
                for ($loop = 0; $loop < 2; $loop++):
                    foreach ($noticias_ticker as $tk): 
                        $tk_id = $tk['id'];
                        $tk_tit = htmlspecialchars($tk['titulo'], ENT_QUOTES, 'UTF-8');
                        $tk_cont = htmlspecialchars($tk['contenido'], ENT_QUOTES, 'UTF-8');
                        $tk_fecha = htmlspecialchars($tk['fecha'], ENT_QUOTES, 'UTF-8');
                        $tk_img = htmlspecialchars($tk['imagen'], ENT_QUOTES, 'UTF-8');
                        $likes_tk = $_SESSION['likes'][$tk_id] ?? 10;
                ?>
                        <div class="ticker-item" onclick="abrirModalTicker('<?php echo $tk_id; ?>', '<?php echo $tk_tit; ?>', '<?php echo $tk_cont; ?>', '<?php echo $tk_fecha; ?>', '<?php echo $likes_tk; ?>', '<?php echo $tk_img; ?>')">
                            <span class="time">[<?php echo $tk['hora']; ?>]</span> <?php echo htmlspecialchars($tk['titulo']); ?>
                        </div>
                <?php 
                    endforeach;
                endfor; 
                ?>
            </div>
        </div>
    </div>

    <div class="header-top-line"></div>

    <header class="site-header">
        <div class="header-main-flex">
            <div class="brand-block">
                <h1 class="site-logo">DE ÚLTIMA</h1>
                <div class="site-slogan">Las noticias, sin rodeos.</div>
            </div>

            <div class="mabel-character-card">
                <div class="mabel-avatar-frame">MG</div>
                <div class="mabel-info">
                    <span class="mabel-name">Mabel Good</span>
                    <span class="mabel-role">Redactora Principal</span>
                </div>
            </div>
        </div>
    </header>

    <!-- BARRA META CON INTEGRACIÓN DE CLIMA Y DÓLAR -->
    <div class="header-bar-meta">
        <div class="meta-container">
            <div>
                <span>Edicion Digital: Tijuana, B.C.</span> | 
                <span>Fecha: <?php echo date('d / m / Y'); ?></span>
            </div>

            <div class="meta-widget-box">
                <span class="meta-widget-item">CLIMA: <?php echo $clima_tijuana; ?></span>
                <span class="meta-widget-item">DÓLAR: <?php echo $tipo_cambio_dolar; ?></span>
            </div>

            <!-- PANEL DE SESIÓN EN LA BARRA SUPERIOR -->
            <div style="display:flex; gap:12px; align-items:center;">
                <?php if (!empty($_SESSION['es_vip'])): ?>
                    <span style="background:var(--deep-lilac); color:var(--pale-sky); padding:4px 10px; font-weight:900; font-size:0.78rem; border:1px solid var(--pale-sky);">
                        SOCIO VIP ACTIVO (<?php echo htmlspecialchars($_SESSION['nombre_plan_vip'] ?? 'Membresia'); ?>)
                    </span>
                <?php endif; ?>

                <?php if ($es_empleado): ?>
                    <span style="background:var(--deep-lilac); color:var(--pale-sky); padding:3px 8px; border:1px solid var(--pale-sky); font-weight:800; font-size:0.75rem;">
                        MODO EMPLEADO: <?php echo htmlspecialchars($_SESSION['usuario_empleado']['nombre']); ?>
                    </span>
                    <a href="?logout=1" style="color:#ff6b6b; text-decoration:none; font-weight:800; font-size:0.75rem;">[Cerrar Sesion]</a>
                <?php elseif ($es_lector): ?>
                    <span style="background:var(--dusty-denim); color:var(--shadow-grey); padding:3px 8px; font-weight:800; font-size:0.75rem;">
                        LECTOR: <?php echo htmlspecialchars($_SESSION['usuario_lector']['nombre']); ?>
                    </span>
                    <a href="?logout=1" style="color:#ff6b6b; text-decoration:none; font-weight:800; font-size:0.75rem;">[Salir]</a>
                <?php else: ?>
                    <a href="?accion=login" style="color:var(--pale-sky); text-decoration:none; font-weight:800; background:var(--midnight-violet); border:1px solid var(--deep-lilac); padding:4px 10px; font-size:0.75rem;">
                        Acceder / Registrarse
                    </a>
                <?php endif; ?>

                <a href="?accion=carrito" style="color:var(--pale-sky); font-weight:800; text-decoration:none; background:var(--deep-lilac); padding:4px 12px; border:1px solid var(--pale-sky); font-size:0.78rem;">
                    CARRITO (<?php echo $total_items_carrito; ?>) — $<?php echo number_format($monto_total_carrito, 2); ?> MXN
                </a>
            </div>
        </div>
    </div>

    <!-- ANUNCIOS: POP-UP, STICKY & BANNER TOAST -->
    <?php if (empty($_SESSION['es_vip'])): ?>
        <div class="ad-banner-leaderboard" style="max-width:1380px; margin:20px auto 0 auto;">
            <div style="display:flex; align-items:center; gap:15px;">
                <span class="ad-tag-badge" style="background:#ff4757; color:#fff;">PUBLICIDAD SUPERIOR</span>
                <span style="font-size:0.85rem; font-weight:700;">Impresion Digital Tijuana: Impresion de periodicos, lonas y boletines comunitarios en 24 horas.</span>
            </div>
            <a href="?accion=tienda" class="btn-goth-action" style="font-size:0.75rem;">Cotizar Anuncio</a>
        </div>

        <div id="modalAnuncioMolesto" class="modal-overlay" style="display:none;">
            <div class="modal-box" style="border-color:#ff4757; text-align:center; max-width:480px;">
                <button class="modal-close-btn" onclick="cerrarAnuncioMolesto()">X</button>
                <span class="ad-tag-badge" style="background:#ff4757; color:#fff; font-size:0.75rem; padding:4px 10px;">ANUNCIO EXCLUSIVO DE ULTIMA</span>
                
                <h3 style="font-size:1.3rem; font-weight:900; color:var(--pale-sky); margin:12px 0 8px 0; text-transform:uppercase;">
                    50% DE DESCUENTO EN TU PASE VIP
                </h3>
                
                <img src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=600&q=80" style="width:100%; height:130px; object-fit:cover; margin-bottom:12px; border:1px solid var(--deep-lilac);" alt="Promocion">
                
                <p style="font-size:0.85rem; color:var(--pale-sky); margin-bottom:15px; line-height:1.4;">
                    Accede inmediatamente a todas las notas de investigacion exclusivas de Mabel Good, descarga la hemeroteca en PDF sin limites y navega sin interrupciones.
                </p>

                <a href="?accion=vip" class="btn-submit" style="display:block; text-decoration:none; background:#ff4757; color:#fff; font-weight:900; padding:12px; font-size:0.95rem;">
                    APROVECHAR OFERTA VIP AHORA
                </a>

                <button onclick="cerrarAnuncioMolesto()" style="background:transparent; border:none; color:var(--dusty-denim); font-size:0.75rem; margin-top:12px; cursor:pointer; text-decoration:underline;">
                    No gracias, continuar leyendo la edicion gratuita
                </button>
            </div>
        </div>

        <div id="bannerFlotanteBottom" class="ad-sticky-bottom">
            <div style="display:flex; align-items:center; gap:12px;">
                <span class="ad-tag-badge" style="background:#ff4757; color:#fff; margin:0; font-size:0.7rem;">PATROCINADO</span>
                <span style="font-size:0.85rem; color:var(--pale-sky); font-weight:700;">
                    Cafeteria La Redaccion Tijuana: Presenta tu membresia de lector y recibe tu segundo cafe gratis!
                </span>
            </div>
            <div style="display:flex; align-items:center; gap:10px;">
                <a href="?accion=tienda" class="btn-buy-large" style="font-size:0.75rem; padding:6px 14px; background:var(--dusty-denim); color:var(--shadow-grey);">Ver Tienda</a>
                <button onclick="cerrarBannerFlotante()" style="background:transparent; border:none; color:var(--pale-sky); font-size:1.1rem; cursor:pointer; font-weight:bold;" title="Cerrar anuncio">X</button>
            </div>
        </div>

        <div id="adCornerToast" class="ad-corner-toast">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                <span class="ad-tag-badge" style="background:var(--dusty-denim); color:var(--shadow-grey); margin:0;">OFERTA DESTACADA</span>
                <button onclick="document.getElementById('adCornerToast').style.display='none'" style="background:transparent; border:none; color:var(--pale-sky); font-weight:bold; cursor:pointer;">X</button>
            </div>
            <strong style="font-size:0.85rem; color:var(--pale-sky); text-transform:uppercase;">Libros Periodisticos 2x1</strong>
            <p style="font-size:0.75rem; color:var(--dusty-denim); margin-top:4px;">Libreria Nocturna Tijuana te regala el envio en tu primera compra en linea.</p>
            <a href="?accion=tienda" class="btn-goth-action" style="display:block; text-align:center; font-size:0.7rem; margin-top:8px; padding:4px;">Ver Catalogo -></a>
        </div>
    <?php endif; ?>

    <!-- MODAL DE INICIO DE SESIÓN POR INTERACCIÓN -->
    <?php if ($requiere_login_modal && !$esta_autenticado): ?>
        <div class="modal-overlay">
            <div class="modal-box">
                <a href="index.php<?php echo ($es_tienda_especial ? '?accion=tienda' : ''); ?>" class="modal-close-btn">X</a>
                <h3 style="font-size:1.3rem; font-weight:800; color:var(--pale-sky); text-transform:uppercase; margin-bottom:8px; border-bottom:1px solid var(--deep-lilac); padding-bottom:8px;">
                    INICIA SESION EN DE ULTIMA
                </h3>
                <p style="font-size:0.85rem; color:var(--dusty-denim); margin-bottom:18px; line-height:1.4;">
                    Para realizar esta accion (<b><?php echo htmlspecialchars($requiere_login_modal); ?></b>), es necesario contar con una cuenta de lector registrada.
                </p>

                <form method="POST" action="" class="goth-form" style="grid-template-columns:1fr;">
                    <input type="hidden" name="login_lector" value="1">
                    <div class="form-group">
                        <label>Correo Electronico:</label>
                        <input type="email" name="email" class="form-input" placeholder="tu@correo.com" required>
                    </div>
                    <div class="form-group">
                        <label>Contraseña:</label>
                        <input type="password" name="password" class="form-input" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn-submit" style="width:100%; margin-top:6px;">Iniciar Sesion Rapidamente</button>
                </form>

                <div style="margin-top:15px; text-align:center;">
                    <a href="?accion=login" style="color:var(--pale-sky); font-size:0.8rem; font-weight:700; text-decoration:underline;">
                        ¿Aun no tienes cuenta? Registrate gratis aqui ->
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="main-wrapper">

        <?php if (!$conexion_exitosa): ?>
            <div class="alert-error">
                Aviso de conexion BD: <?php echo $error_bd; ?><br>
                <small>Modo sin conexion activo. Se muestran noticias, articulos y productos de respaldo offline.</small>
            </div>
        <?php endif; ?>

        <?php echo $mensaje_auth; ?>
        <?php echo $mensaje_post; ?>

        <!-- REPRODUCTOR DE AUDIO HTML5 CON PLAYLIST Y REPRODUCCIÓN CONTINUA (AUTO-SIGUIENTE) -->
        <div class="music-player-container">
            <div class="music-player-top">
                <div class="music-player-info">
                    <div class="music-icon-badge">PLAYLIST</div>
                    <div class="music-details">
                        <h4 id="playerSongTitle">Musica de Redaccion: Monster High — "Fright Song"</h4>
                        <p id="playerSongArtist">Pista 1 de 9 — Tema Principal de Redaccion</p>
                    </div>
                </div>

                <div class="music-controls-box">
                    <button type="button" class="music-btn" onclick="playPrevTrack()" title="Pista Anterior">⏮ Anter.</button>
                    <button type="button" class="music-btn" onclick="playNextTrack(true)" title="Siguiente Pista">Sig. ⏭</button>

                    <select id="playlistSelect" class="music-select" onchange="selectTrackFromMenu(this.value)">
                    </select>

                    <label class="music-toggle-label" title="Al terminar una cancion, pasa automaticamente a la siguiente">
                        <input type="checkbox" id="autoNextCheck" checked>
                        <span>Auto-siguiente</span>
                    </label>
                </div>
            </div>

            <div class="music-audio-box" style="width:100%;">
                <audio id="mainAudioPlayer" controls preload="metadata" style="width:100%; height:40px; outline:none; filter: invert(0.85) hue-rotate(220deg);">
                    <source id="mainAudioSource" src="fright_song.mp3">
                    Tu navegador no soporta el reproductor de audio.
                </audio>
            </div>
        </div>

        <?php if ($es_login_especial): ?>
            <!-- VISTA LOGIN Y REGISTRO -->
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:25px; margin-bottom:35px;">
                
                <div class="table-view-container" style="margin-bottom:0;">
                    <h3 class="table-title" style="font-size:1.4rem; margin-bottom:15px;">Area de Lectores</h3>
                    
                    <div style="margin-bottom:20px; border-bottom:1px solid rgba(131,80,196,0.3); padding-bottom:15px;">
                        <h4 style="color:var(--dusty-denim); margin-bottom:10px; text-transform:uppercase;">Inicia Sesion como Lector:</h4>
                        <form method="POST" action="" class="goth-form" style="grid-template-columns:1fr;">
                            <input type="hidden" name="login_lector" value="1">
                            <div class="form-group">
                                <label>Correo Electronico:</label>
                                <input type="email" name="email" class="form-input" placeholder="lector@deultima.com" required>
                            </div>
                            <div class="form-group">
                                <label>Contraseña:</label>
                                <input type="password" name="password" class="form-input" placeholder="••••••••" required>
                            </div>
                            <button type="submit" class="btn-submit" style="background:var(--dusty-denim); color:var(--shadow-grey);">Entrar como Lector</button>
                        </form>
                    </div>

                    <div>
                        <h4 style="color:var(--pale-sky); margin-bottom:10px; text-transform:uppercase;">¿No tienes cuenta? Registrate:</h4>
                        <form method="POST" action="" class="goth-form" style="grid-template-columns:1fr;">
                            <input type="hidden" name="registro_lector" value="1">
                            <div class="form-group">
                                <label>Nombre Completo:</label>
                                <input type="text" name="nombre" class="form-input" placeholder="Ej. Ana Maria" required>
                            </div>
                            <div class="form-group">
                                <label>Correo Electronico:</label>
                                <input type="email" name="email" class="form-input" placeholder="tu@correo.com" required>
                            </div>
                            <div class="form-group">
                                <label>Contraseña:</label>
                                <input type="password" name="password" class="form-input" placeholder="••••••••" required>
                            </div>
                            <button type="submit" class="btn-submit">Crear Cuenta de Lector</button>
                        </form>
                    </div>
                </div>

                <div class="table-view-container" style="margin-bottom:0; border-left:4px solid var(--deep-lilac);">
                    <h3 class="table-title" style="font-size:1.4rem; margin-bottom:15px;">Acceso Exclusivo de Empleados</h3>
                    <p style="color:var(--dusty-denim); font-size:0.85rem; margin-bottom:15px;">
                        Area de redactores y administradores. Permite agregar, editar y eliminar registros en las tablas BD.
                    </p>

                    <form method="POST" action="" class="goth-form" style="grid-template-columns:1fr;">
                        <input type="hidden" name="login_empleado" value="1">
                        <div class="form-group">
                            <label>Usuario Empleado:</label>
                            <input type="text" name="usuario_emp" class="form-input" placeholder="admin" required>
                        </div>
                        <div class="form-group">
                            <label>Contraseña de Empleado:</label>
                            <input type="password" name="clave_emp" class="form-input" placeholder="admin123" required>
                        </div>
                        <div style="margin-top:10px;">
                            <button type="submit" class="btn-submit" style="width:100%; padding:12px; font-weight:900;">
                                INGRESAR AL PANEL DE EMPLEADO
                            </button>
                        </div>
                    </form>

                    <div style="margin-top:20px; padding:10px; background:var(--shadow-grey); border:1px solid rgba(131,80,196,0.3); font-size:0.78rem; color:var(--dusty-denim);">
                        Nota: <b>Credenciales de Prueba:</b><br>
                        Usuario: <code>admin</code> | Clave: <code>admin123</code>
                    </div>
                </div>

            </div>

        <?php elseif ($es_carrito_especial): ?>
            <!-- VISTA CARRITO Y PAGO BANCARIO -->
            <div class="dedicated-page-header">
                <h2 class="dedicated-title">CARRITO DE COMPRAS Y PAGO</h2>
                <p style="color:var(--dusty-denim); font-size:0.95rem; margin-top:6px;">
                    Revisa tus articulos acumulados y completa el pago mediante tarjeta bancaria.
                </p>
                <div style="margin-top:14px; display:flex; gap:10px;">
                    <a href="?accion=tienda" class="btn-goth-action">Seguir Comprando</a>
                    <a href="index.php" class="btn-goth-action" style="background:var(--shadow-grey);">Volver a Portada</a>
                </div>
            </div>

            <?php if (!empty($_SESSION['carrito'])): ?>
                <div style="display:grid; grid-template-columns: 1.8fr 1.2fr; gap:25px; margin-bottom:35px;">
                    
                    <div class="table-view-container" style="margin-bottom:0;">
                        <div class="table-header-flex">
                            <h3 class="table-title" style="font-size:1.3rem;">Productos Acumulados</h3>
                            <a href="?clear_cart=1" class="btn-goth-action" style="background:#8350C4; border-color:var(--deep-lilac);">Vaciar Carrito</a>
                        </div>

                        <div class="responsive-table">
                            <table class="goth-table">
                                <thead>
                                    <tr>
                                        <th>Producto / Plan</th>
                                        <th>Precio</th>
                                        <th>Cant.</th>
                                        <th>Subtotal</th>
                                        <th>Accion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($_SESSION['carrito'] as $key => $item): 
                                        $sub = $item['precio'] * $item['cantidad'];
                                    ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($item['nombre']); ?></strong></td>
                                            <td>$<?php echo number_format($item['precio'], 2); ?></td>
                                            <td style="text-align:center; font-weight:800;"><?php echo $item['cantidad']; ?></td>
                                            <td><strong>$<?php echo number_format($sub, 2); ?></strong></td>
                                            <td>
                                                <a href="?remove_cart=<?php echo urlencode($key); ?>" style="color:#ff6b6b; font-weight:800; text-decoration:none;">[Quitar]</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div style="margin-top:20px; padding:15px; background:var(--shadow-grey); border:1px solid var(--deep-lilac); text-align:right;">
                            <span style="font-size:1rem; color:var(--pale-sky); text-transform:uppercase;">Monto Total a Pagar: </span>
                            <strong style="font-family:'VT323', monospace; font-size:2.2rem; color:var(--pale-sky); margin-left:10px;">
                                $<?php echo number_format($monto_total_carrito, 2); ?> MXN
                            </strong>
                        </div>
                    </div>

                    <div class="table-view-container" style="margin-bottom:0; border-left:4px solid var(--dusty-denim);">
                        <h3 class="table-title" style="font-size:1.3rem; margin-bottom:15px;">Pago Seguro con Tarjeta</h3>
                        
                        <form method="POST" action="" class="goth-form" style="grid-template-columns:1fr;">
                            <input type="hidden" name="pagar_tarjeta" value="1">

                            <div class="form-group">
                                <label>Nombre del Titular:</label>
                                <input type="text" name="num_titular" class="form-input" placeholder="MABEL GOOD" required>
                            </div>

                            <div class="form-group">
                                <label>Numero de Tarjeta (16 digitos):</label>
                                <input type="text" name="num_tarjeta" class="form-input" maxlength="19" placeholder="4532 •••• •••• 8892" required>
                            </div>

                            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                                <div class="form-group">
                                    <label>Vencimiento (MM/AA):</label>
                                    <input type="text" name="expira" class="form-input" placeholder="11/28" maxlength="5" required>
                                </div>
                                <div class="form-group">
                                    <label>CVV / CVC:</label>
                                    <input type="password" name="cvv" class="form-input" placeholder="123" maxlength="4" required>
                                </div>
                            </div>

                            <div style="margin-top:15px;">
                                <button type="submit" class="btn-submit" style="width:100%; font-size:1.05rem; padding:12px; background:var(--dusty-denim); color:var(--shadow-grey); font-weight:900;">
                                    PAGAR $<?php echo number_format($monto_total_carrito, 2); ?> MXN CON TARJETA
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            <?php else: ?>
                <div class="table-view-container" style="text-align:center; padding:40px;">
                    <p style="font-size:1.1rem; color:var(--dusty-denim); margin-bottom:20px;">Tu carrito de compras actualmente no contiene articulos acumulados.</p>
                    <a href="?accion=tienda" class="btn-submit" style="text-decoration:none; display:inline-block;">Ir al Catalogo de la Tienda</a>
                </div>
            <?php endif; ?>

        <?php elseif ($es_tienda_especial): ?>
            <!-- VISTA TIENDA OFICIAL CON MERCANCÍAS Y SUS IMÁGENES -->
            <div class="dedicated-page-header">
                <h2 class="dedicated-title">TIENDA OFICIAL DE ÚLTIMA</h2>
                <p style="color:var(--dusty-denim); font-size:0.95rem; margin-top:6px;">
                    Catálogo de mercancías oficiales y artículos institucionales.
                </p>
                <div style="margin-top:14px; display:flex; gap:10px;">
                    <a href="index.php" class="btn-goth-action">Volver a la Portada</a>
                    <a href="?accion=carrito" class="btn-goth-action" style="background:var(--dusty-denim); color:var(--shadow-grey);">Ver Mi Carrito (<?php echo $total_items_carrito; ?>)</a>
                </div>
            </div>

            <div class="product-grid-large">
                <?php
                if ($conexion_exitosa) {
                    try {
                        $stmt_m = $pdo->query("SELECT * FROM `mercancias` WHERE `estado` = 1");
                        $mercancias = $stmt_m->fetchAll();

                        if (count($mercancias) > 0):
                            foreach ($mercancias as $index => $prod):
                                $p_id = $prod['id_mercancia'] ?? $prod['nombre'];
                                $num_id = $prod['id_mercancia'] ?? ($index + 1);
                                $img_src = !empty($prod['imagen']) ? $prod['imagen'] : "img/mercancia_{$num_id}.jpg";
                ?>
                                <div class="product-card-large">
                                    <div class="product-img-frame">
                                        <img src="<?php echo htmlspecialchars($img_src); ?>" 
                                             alt="<?php echo htmlspecialchars($prod['nombre']); ?>" 
                                             class="product-img"
                                             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=600&q=80';">
                                    </div>
                                    <h3 style="font-size:1.15rem; font-weight:800; color:var(--pale-sky); margin-bottom:8px; text-transform:uppercase;"><?php echo htmlspecialchars($prod['nombre']); ?></h3>
                                    <p style="font-size:0.85rem; color:var(--pale-sky); margin-bottom:12px; line-height:1.4; flex-grow:1;"><?php echo htmlspecialchars($prod['descripcion']); ?></p>
                                    <div style="font-size:0.8rem; color:var(--dusty-denim); margin-bottom:10px;">
                                        Disponibles: <strong><?php echo $prod['existencia']; ?> unidades</strong>
                                    </div>
                                    <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px dashed rgba(115,146,133,0.3); padding-top:10px;">
                                        <span class="product-price-large">$<?php echo number_format($prod['precio'], 2); ?></span>
                                        <a href="?add_cart=<?php echo urlencode($p_id); ?>&item_nombre=<?php echo urlencode($prod['nombre']); ?>&item_precio=<?php echo $prod['precio']; ?>" class="btn-buy-large">
                                            + Agregar al Carrito
                                        </a>
                                    </div>
                                </div>
                <?php
                            endforeach;
                        endif;
                    } catch (PDOException $e) {
                        echo "<p style='color:red;'>Error al cargar productos: " . htmlspecialchars($e->getMessage()) . "</p>";
                    }
                } else {
                    $muestra = [
                        ['id' => 'prod1', 'nombre' => 'LLAVERO METALICO CON LOGO', 'desc' => 'Llavero de acero inoxidable grabado con el logotipo institucional del periodico.', 'precio' => 45, 'img' => 'img/mercancia_1.jpg'],
                        ['id' => 'prod2', 'nombre' => 'LLAVERO DE GOMA TIPO MICROFONO', 'desc' => 'Llavero flexible con diseño en miniatura de un microfono de reportero.', 'precio' => 35, 'img' => 'img/mercancia_2.jpg'],
                        ['id' => 'prod3', 'nombre' => 'LLAVERO DE CUERO CON PLACA', 'desc' => 'Llavero elegante de piel sintetica con placa metalica grabada del diario.', 'precio' => 60, 'img' => 'img/mercancia_3.jpg'],
                        ['id' => 'prod4', 'nombre' => 'Taza Ceramica De Ultima', 'desc' => 'Taza ceramica mate de redaccion periodistica.', 'precio' => 180, 'img' => 'img/mercancia_4.jpg'],
                        ['id' => 'prod5', 'nombre' => 'Sudadera Oficial Redaccion', 'desc' => 'Sudadera institucional con capucha.', 'precio' => 650, 'img' => 'img/mercancia_5.jpg'],
                        ['id' => 'prod6', 'nombre' => 'Termo Termico de Redaccion', 'desc' => 'Termo de acero inoxidable mate.', 'precio' => 340, 'img' => 'img/mercancia_6.jpg']
                    ];
                    foreach ($muestra as $p):
                ?>
                        <div class="product-card-large">
                            <div class="product-img-frame">
                                <img src="<?php echo $p['img']; ?>" alt="<?php echo $p['nombre']; ?>" class="product-img">
                            </div>
                            <h3 style="font-size:1.15rem; font-weight:800; color:var(--pale-sky); margin-bottom:8px; text-transform:uppercase;"><?php echo $p['nombre']; ?></h3>
                            <p style="font-size:0.85rem; color:var(--pale-sky); margin-bottom:12px; line-height:1.4; flex-grow:1;"><?php echo $p['desc']; ?></p>
                            <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px dashed rgba(115,146,133,0.3); padding-top:10px;">
                                <span class="product-price-large">$<?php echo number_format($p['precio'], 2); ?></span>
                                <a href="?add_cart=<?php echo urlencode($p['id']); ?>&item_nombre=<?php echo urlencode($p['nombre']); ?>&item_precio=<?php echo $p['precio']; ?>" class="btn-buy-large">
                                    + Agregar al Carrito
                                </a>
                            </div>
                        </div>
                <?php endforeach; } ?>
            </div>

        <?php elseif ($es_vip_especial): ?>
            <!-- VISTA SUSCRIPCIONES VIP -->
            <div class="dedicated-page-header" style="border-color:var(--dusty-denim);">
                <h2 class="dedicated-title">MEMBRESÍAS Y SUSCRIPCIONES VIP</h2>
                <p style="color:var(--pale-sky); font-size:0.95rem; margin-top:6px;">
                    Acceso ilimitado a reportajes de investigacion y hemeroteca digital.
                </p>
                <div style="margin-top:14px;">
                    <a href="index.php" class="btn-goth-action">Volver a la Portada</a>
                </div>
            </div>

            <div class="vip-grid-large">
                <?php
                if ($conexion_exitosa) {
                    try {
                        $stmt_s = $pdo->query("SELECT * FROM `tipo_suscripcion` ORDER BY `precio` ASC");
                        $planes = $stmt_s->fetchAll();

                        foreach ($planes as $i => $plan):
                            $v_id = $plan['id_tipo_suscripcion'] ?? $plan['nombre'];
                ?>
                            <div class="vip-card-large">
                                <div>
                                    <h3 style="font-size:1.3rem; font-weight:800; color:var(--pale-sky); margin-bottom:8px; text-transform:uppercase;"><?php echo htmlspecialchars($plan['nombre']); ?></h3>
                                    <div class="product-price-large" style="font-size:2.4rem;">
                                        $<?php echo number_format($plan['precio'], 2); ?>
                                        <span style="font-size:0.85rem; color:var(--dusty-denim); font-family:sans-serif;">/ <?php echo $plan['duracion_dias']; ?> dias</span>
                                    </div>
                                    <p style="font-size:0.85rem; color:var(--pale-sky); margin-bottom:16px; line-height:1.4;">
                                        <?php echo htmlspecialchars($plan['descripcion']); ?>
                                    </p>
                                </div>

                                <a href="?add_cart=<?php echo urlencode($v_id); ?>&item_nombre=<?php echo urlencode('Suscripcion: ' . $plan['nombre']); ?>&item_precio=<?php echo $plan['precio']; ?>" class="btn-vip-large">
                                    Adquirir Membresia
                                </a>
                            </div>
                <?php
                        endforeach;
                    } catch (PDOException $e) {
                        echo "<p style='color:red;'>Error al cargar planes: " . htmlspecialchars($e->getMessage()) . "</p>";
                    }
                } else {
                    $planes_m = [
                        ['id' => 'vip1', 'nombre' => 'Suscripcion Basica', 'precio' => 99, 'dias' => 30, 'desc' => 'Navegacion sin publicidad comercial.'],
                        ['id' => 'vip2', 'nombre' => 'Membresia Premium', 'precio' => 249, 'dias' => 90, 'desc' => 'Acceso a hemeroteca y contenido exclusivo.'],
                        ['id' => 'vip3', 'nombre' => 'Pase VIP Anual', 'precio' => 799, 'dias' => 365, 'desc' => 'Acceso total y mercancia oficial incluida.']
                    ];
                    foreach ($planes_m as $pm):
                ?>
                        <div class="vip-card-large">
                            <div>
                                <h3 style="font-size:1.3rem; font-weight:800; color:var(--pale-sky); margin-bottom:8px; text-transform:uppercase;"><?php echo $pm['nombre']; ?></h3>
                                <div class="product-price-large" style="font-size:2.4rem;">$<?php echo $pm['precio']; ?> <span style="font-size:0.85rem; color:var(--dusty-denim); font-family:sans-serif;">/ <?php echo $pm['dias']; ?> dias</span></div>
                                <p style="font-size:0.85rem; color:var(--pale-sky); margin-bottom:16px;"><?php echo $pm['desc']; ?></p>
                            </div>
                            <a href="?add_cart=<?php echo urlencode($pm['id']); ?>&item_nombre=<?php echo urlencode('Suscripcion: ' . $pm['nombre']); ?>&item_precio=<?php echo $pm['precio']; ?>" class="btn-vip-large">
                                Adquirir Membresia
                            </a>
                        </div>
                <?php endforeach; } ?>
            </div>

        <?php elseif (($es_ver || $es_formulario || $es_editar) && !$es_empleado): ?>
            <!-- RESTRICCIÓN DE SEGURIDAD PARA VISTAS BD DE EMPLEADO -->
            <div class="table-view-container" style="text-align:center; padding:45px; border-left:5px solid var(--deep-lilac);">
                <h2 style="font-size:1.8rem; color:#ff6b6b; margin-bottom:10px;">SECCION RESTRINGIDA A EMPLEADOS</h2>
                <p style="color:var(--pale-sky); font-size:1rem; margin-bottom:20px; line-height:1.5;">
                    Los lectores no tienen acceso al panel de edicion o gestion de tablas de la base de datos.<br>
                    Para modificar o registrar noticias y datos, debes iniciar sesion con tu cuenta de <b>Empleado/Redactor</b>.
                </p>
                <a href="?accion=login" class="btn-submit" style="text-decoration:none; display:inline-block; padding:12px 24px;">Acceso de Empleados</a>
                <a href="index.php" class="btn-goth-action" style="margin-left:10px;">Volver a Portada</a>
            </div>

        <?php elseif ($es_ver && $nombre_tabla_real && $conexion_exitosa && $es_empleado): ?>
            <!-- VISUALIZADOR DE TABLAS BD CON BOTONES EDITAR (UPDATE) Y ELIMINAR (DELETE) -->
            <div class="table-view-container">
                <div class="table-header-flex">
                    <h2 class="table-title">Registros: <?php echo ucfirst(str_replace('_', ' ', $nombre_tabla_real)); ?></h2>
                    <div style="display:flex; gap:8px; flex-wrap:wrap;">
                        <a href="?accion=formulario<?php echo htmlspecialchars($key_tabla); ?>" class="btn-goth-action" style="background:var(--deep-lilac); border:none; color:var(--pale-sky);">+ Agregar Registro</a>
                        <a href="index.php" class="btn-goth-action">Volver a Portada</a>
                    </div>
                </div>

                <?php
                try {
                    $pk_col = obtenerLlavePrimaria($pdo, $nombre_tabla_real);
                    $stmt = $pdo->query("SELECT * FROM `$nombre_tabla_real` LIMIT 100");
                    $registros = $stmt->fetchAll();
                    
                    if (count($registros) > 0): 
                        $columnas = array_keys($registros[0]);
                ?>
                        <div class="responsive-table">
                            <table class="goth-table">
                                <thead>
                                    <tr>
                                        <?php foreach ($columnas as $col): ?>
                                            <th><?php echo htmlspecialchars(strtoupper(str_replace('_', ' ', $col))); ?></th>
                                        <?php endforeach; ?>
                                        <th style="text-align:center; min-width:170px;">ACCIONES</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($registros as $fila): 
                                        $id_registro = $pk_col ? ($fila[$pk_col] ?? '') : reset($fila);
                                    ?>
                                        <tr>
                                            <?php foreach ($fila as $valor): ?>
                                                <td><?php echo htmlspecialchars($valor ?? 'NULL'); ?></td>
                                            <?php endforeach; ?>
                                            <td style="text-align:center; white-space:nowrap;">
                                                <a href="?accion=editar<?php echo urlencode($key_tabla); ?>&id=<?php echo urlencode($id_registro); ?>" class="btn-crud-edit">
                                                    Editar
                                                </a>
                                                <a href="?accion=ver<?php echo urlencode($key_tabla); ?>&eliminar_id=<?php echo urlencode($id_registro); ?>" 
                                                   class="btn-crud-delete"
                                                   onclick="return confirm('¿Seguro que deseas eliminar el registro #<?php echo htmlspecialchars($id_registro); ?> de <?php echo htmlspecialchars($nombre_tabla_real); ?>?');">
                                                    Eliminar
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p style="text-align:center; padding:15px; color:var(--dusty-denim);">No hay datos registrados en esta tabla.</p>
                    <?php endif;
                } catch (PDOException $e) {
                    echo "<p style='color:red;'>Error al consultar la tabla: " . htmlspecialchars($e->getMessage()) . "</p>";
                }
                ?>
            </div>

        <?php elseif ($es_editar && $nombre_tabla_real && $conexion_exitosa && $es_empleado): ?>
            <!-- FORMULARIO DINÁMICO DE EDICIÓN (UPDATE) DE REGISTRO -->
            <div class="table-view-container" style="border-left: 5px solid var(--dusty-denim);">
                <div class="table-header-flex">
                    <h2 class="table-title">Editar Registro: <?php echo ucfirst(str_replace('_', ' ', $nombre_tabla_real)); ?></h2>
                    <a href="?accion=ver<?php echo htmlspecialchars($key_tabla); ?>" class="btn-goth-action">Cancelar / Ver Registros</a>
                </div>

                <?php
                $id_editar = $_GET['id'] ?? '';
                $pk_col = obtenerLlavePrimaria($pdo, $nombre_tabla_real);
                $datos_actuales = null;

                if ($pk_col && $id_editar !== '') {
                    try {
                        $stmt_one = $pdo->prepare("SELECT * FROM `$nombre_tabla_real` WHERE `$pk_col` = ?");
                        $stmt_one->execute([$id_editar]);
                        $datos_actuales = $stmt_one->fetch();
                    } catch (PDOException $e) {
                        echo "<p style='color:red;'>Error al cargar registro: " . htmlspecialchars($e->getMessage()) . "</p>";
                    }
                }

                if ($datos_actuales):
                ?>
                    <form method="POST" action="?accion=ver<?php echo urlencode($key_tabla); ?>" class="goth-form">
                        <input type="hidden" name="target_table" value="<?php echo htmlspecialchars($key_tabla); ?>">
                        <input type="hidden" name="pk_col" value="<?php echo htmlspecialchars($pk_col); ?>">
                        <input type="hidden" name="pk_val" value="<?php echo htmlspecialchars($id_editar); ?>">
                        <input type="hidden" name="actualizar_registro" value="1">

                        <?php
                        try {
                            $stmt_desc = $pdo->query("DESCRIBE `$nombre_tabla_real`");
                            $campos = $stmt_desc->fetchAll();

                            foreach ($campos as $campo):
                                $nombre_campo = $campo['Field'];
                                $tipo_campo = $campo['Type'];
                                $valor_actual = $datos_actuales[$nombre_campo] ?? '';
                                $es_pk = ($nombre_campo === $pk_col);

                                $label = ucfirst(str_replace('_', ' ', $nombre_campo));
                                if ($es_pk):
                        ?>
                                    <div class="form-group">
                                        <label><?php echo $label; ?> (ID):</label>
                                        <input type="text" class="form-input" value="<?php echo htmlspecialchars($valor_actual); ?>" disabled style="opacity:0.6;">
                                    </div>
                        <?php
                                    continue;
                                endif;

                                $input_type = "text";
                                if (strpos($tipo_campo, 'int') !== false || strpos($tipo_campo, 'decimal') !== false) {
                                    $input_type = "number";
                                } elseif (strpos($tipo_campo, 'datetime') !== false) {
                                    $input_type = "datetime-local";
                                    if (!empty($valor_actual)) {
                                        $valor_actual = date('Y-m-d\TH:i', strtotime($valor_actual));
                                    }
                                } elseif (strpos($tipo_campo, 'date') !== false) {
                                    $input_type = "date";
                                } elseif (strpos($tipo_campo, 'time') !== false) {
                                    $input_type = "time";
                                }
                        ?>
                                <div class="form-group">
                                    <label for="<?php echo $nombre_campo; ?>"><?php echo $label; ?>:</label>
                                    <?php if (strpos($tipo_campo, 'text') !== false): ?>
                                        <textarea name="<?php echo $nombre_campo; ?>" class="form-input" rows="3" required><?php echo htmlspecialchars($valor_actual); ?></textarea>
                                    <?php else: ?>
                                        <input type="<?php echo $input_type; ?>" name="<?php echo $nombre_campo; ?>" class="form-input" value="<?php echo htmlspecialchars($valor_actual); ?>" <?php if($input_type==='number') echo 'step="any"'; ?> required>
                                    <?php endif; ?>
                                </div>
                        <?php 
                            endforeach;
                        } catch (PDOException $e) {
                            echo "<p style='color:red;'>Error al generar formulario de edicion: " . htmlspecialchars($e->getMessage()) . "</p>";
                        }
                        ?>

                        <div style="grid-column: 1 / -1; text-align: center; margin-top: 10px;">
                            <button type="submit" class="btn-submit" style="background:var(--dusty-denim); color:var(--shadow-grey); font-weight:900;">
                                Actualizar Registro en BD
                            </button>
                        </div>
                    </form>
                <?php else: ?>
                    <p style="color:#ff6b6b;">No se encontro el registro solicitado para editar.</p>
                <?php endif; ?>
            </div>

        <?php elseif ($es_formulario && $nombre_tabla_real && $conexion_exitosa && $es_empleado): ?>
            <!-- FORMULARIO DINÁMICO DE REGISTRO DE TABLA (INSERT) -->
            <div class="table-view-container">
                <div class="table-header-flex">
                    <h2 class="table-title">Nuevo Registro: <?php echo ucfirst(str_replace('_', ' ', $nombre_tabla_real)); ?></h2>
                    <a href="?accion=ver<?php echo htmlspecialchars($key_tabla); ?>" class="btn-goth-action">Ver Registros</a>
                </div>

                <form method="POST" action="?accion=ver<?php echo urlencode($key_tabla); ?>" class="goth-form">
                    <input type="hidden" name="target_table" value="<?php echo htmlspecialchars($key_tabla); ?>">
                    <input type="hidden" name="guardar_registro" value="1">

                    <?php
                    try {
                        $stmt_desc = $pdo->query("DESCRIBE `$nombre_tabla_real`");
                        $campos = $stmt_desc->fetchAll();

                        foreach ($campos as $campo):
                            $nombre_campo = $campo['Field'];
                            $tipo_campo = $campo['Type'];
                            $es_primary_auto = ($campo['Key'] === 'PRI' && strpos($campo['Extra'], 'auto_increment') !== false);

                            if ($es_primary_auto) continue;

                            $label = ucfirst(str_replace('_', ' ', $nombre_campo));
                            $input_type = "text";
                            if (strpos($tipo_campo, 'int') !== false || strpos($tipo_campo, 'decimal') !== false) {
                                $input_type = "number";
                            } elseif (strpos($tipo_campo, 'datetime') !== false) {
                                $input_type = "datetime-local";
                            } elseif (strpos($tipo_campo, 'date') !== false) {
                                $input_type = "date";
                            } elseif (strpos($tipo_campo, 'time') !== false) {
                                $input_type = "time";
                            }
                    ?>
                            <div class="form-group">
                                <label for="<?php echo $nombre_campo; ?>"><?php echo $label; ?>:</label>
                                <?php if (strpos($tipo_campo, 'text') !== false): ?>
                                    <textarea name="<?php echo $nombre_campo; ?>" class="form-input" rows="3" required></textarea>
                                <?php else: ?>
                                    <input type="<?php echo $input_type; ?>" name="<?php echo $nombre_campo; ?>" class="form-input" <?php if($input_type==='number') echo 'step="any"'; ?> required>
                                <?php endif; ?>
                            </div>
                    <?php 
                        endforeach;
                    } catch (PDOException $e) {
                        echo "<p style='color:red;'>Error al generar formulario: " . htmlspecialchars($e->getMessage()) . "</p>";
                    }
                    ?>

                    <div style="grid-column: 1 / -1; text-align: center; margin-top: 10px;">
                        <button type="submit" class="btn-submit">Guardar Registro en BD</button>
                    </div>
                </form>
            </div>

        <?php else: ?>
            
            <!-- VISTA PORTADA: NOTICIAS PRINCIPALES Y SECCIÓN SEPARADA DE ARTÍCULOS DE OPINIÓN -->
            <div class="news-editorial-layout" id="ultimas-noticias">
                
                <div style="display:flex; flex-direction:column; gap:30px;">
                    
                    <!-- BLOQUE 1: ÚLTIMAS NOTICIAS DEL DÍA -->
                    <div class="news-hero-container">
                        <h2 class="section-headline-title">
                            ÚLTIMAS NOTICIAS
                            <small>Mostrando <?php echo $limite_noticias; ?> noticias de actualidad</small>
                        </h2>

                        <div class="news-cards-stack">
                            <?php
                            $noticias_reales = [];
                            if ($conexion_exitosa) {
                                try {
                                    $stmt_noticias = $pdo->prepare("SELECT * FROM `noticias` ORDER BY `fecha_publicacion` DESC LIMIT :limite");
                                    $stmt_noticias->bindValue(':limite', $limite_noticias, PDO::PARAM_INT);
                                    $stmt_noticias->execute();
                                    $noticias_reales = $stmt_noticias->fetchAll();
                                } catch (PDOException $e) {
                                    $noticias_reales = [];
                                }
                            }

                            if (empty($noticias_reales)) {
                                $noticias_reales = [
                                    [
                                        'id' => '1',
                                        'tag' => 'INVESTIGACIÓN ESPECIAL',
                                        'titulo' => 'TRANSFORMACIÓN DIGITAL EN TIJUANA: EL NUEVO PANORAMA DEL PERIODISMO EN LA FRONTERA',
                                        'imagen' => 'img/noticia_1.jpg',
                                        'contenido' => "TIJUANA, B.C. — La convergencia entre tecnologia de bases de datos y la redaccion periodistica tradicional marca un hito en la forma en que los ciudadanos de Baja California consumen informacion veraz diariamente.\n\nEn un recorrido realizado por la redaccion central de De Ultima, reporteros e investigadores constataron el despliegue de nuevos sistemas en la nube y servidores locales MySQL para el registro inmediato de articulos, fuentes de informacion y participacion ciudadana en tiempo real.\n\n'La inmediatez no debe sacrificar el rigor analitico. Cada nota publicada atraviesa un filtro estricto de verificacion antes de ser almacenada en la base de datos institucional', indico la redactora principal Mabel Good durante la sesion editorial de esta mañana.",
                                        'fecha_publicacion' => date('Y-m-d H:i:s')
                                    ],
                                    [
                                        'id' => '2',
                                        'tag' => 'ECONOMÍA & FRONTERA',
                                        'titulo' => 'ANÁLISIS DEL TIPO DE CAMBIO EN BAJA CALIFORNIA: IMPACTO EN EL COMERCIO LOCAL Y DIGITAL',
                                        'imagen' => 'img/noticia_2.jpg',
                                        'contenido' => "TIJUANA, B.C. — El comportamiento reciente del tipo de cambio peso-dolar en las casas de cambio de Tijuana ha generado una dinamica particular en los comercios locales y la tienda en linea del portal.\n\nCon un promedio de compra fijado en $19.80 MXN y venta en $20.25 MXN, los economistas de la region prevén una estabilidad temporal favorecida por las exportaciones y el flujo de divisas transfronterizo.",
                                        'fecha_publicacion' => date('Y-m-d H:i:s', strtotime('-2 hours'))
                                    ],
                                    [
                                        'id' => '3',
                                        'tag' => 'INFRAESTRUCTURA',
                                        'titulo' => 'MODERNIZACIÓN DE GARITAS Y LOGÍSTICA COMERCIAL EN EL PASO TIJUANA-SAN DIEGO',
                                        'imagen' => 'img/noticia_3.jpg',
                                        'contenido' => "TIJUANA, B.C. — Autoridades binacionales presentaron los avances de modernización tecnologica en las garitas de Otay y San Ysidro.\n\nEl proyecto contempla carriles automatizados y sistemas de inspeccion digital de carga.",
                                        'fecha_publicacion' => date('Y-m-d H:i:s', strtotime('-4 hours'))
                                    ]
                                ];
                            }

                            $nota_principal = $noticias_reales[0];
                            $id_not_p = $nota_principal['id_noticia'] ?? $nota_principal['id'] ?? '1';
                            $likes_p = $_SESSION['likes'][$id_not_p] ?? 48;
                            $comentarios_p = $_SESSION['comentarios_noticias'][$id_not_p] ?? [];

                            $tit_p = htmlspecialchars($nota_principal['titulo'], ENT_QUOTES, 'UTF-8');
                            $cont_p = htmlspecialchars($nota_principal['contenido'], ENT_QUOTES, 'UTF-8');
                            $img_p = !empty($nota_principal['imagen']) ? $nota_principal['imagen'] : "img/noticia_1.jpg";
                            $fecha_p = $nota_principal['fecha_publicacion'] ?? date('Y-m-d H:i:s');
                            ?>

                            <!-- NOTICIA DESTACADA PRINCIPAL CON BOTÓN IMPRIMIR PDF -->
                            <div class="news-card-featured">
                                <span class="news-tag"><?php echo $nota_principal['tag'] ?? 'COBERTURA PRINCIPAL'; ?></span>
                                
                                <div class="news-img-box">
                                    <img src="<?php echo htmlspecialchars($img_p); ?>" 
                                         alt="<?php echo $tit_p; ?>" 
                                         class="news-img-featured"
                                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=1000&q=80';">
                                </div>

                                <h3 class="news-title-lead"><?php echo htmlspecialchars($nota_principal['titulo']); ?></h3>
                                
                                <div class="news-body-text"><?php echo htmlspecialchars($nota_principal['contenido']); ?></div>
                                
                                <div style="border-top:1px dashed var(--dusty-denim); padding-top:10px; font-size:0.8rem; color:var(--dusty-denim); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                                    <span>Fecha: <?php echo $fecha_p; ?> | Por Mabel Good</span>
                                    
                                    <div style="display:flex; gap:8px; align-items:center;">
                                        <a href="?dar_like=<?php echo urlencode($id_not_p); ?>" class="btn-like-goth">
                                            ME GUSTA (<?php echo $likes_p; ?>)
                                        </a>
                                        <button type="button" class="btn-pdf-goth" onclick="verPeriodico('<?php echo $tit_p; ?>', '<?php echo $cont_p; ?>', '<?php echo $fecha_p; ?>', '<?php echo $img_p; ?>')">
                                            IMPRIMIR PDF
                                        </button>
                                    </div>
                                </div>

                                <div class="comments-box-goth">
                                    <h4 class="comments-title">COMENTARIOS DE LECTORES (<?php echo count($comentarios_p); ?>)</h4>
                                    
                                    <?php if (!empty($comentarios_p)): ?>
                                        <?php foreach ($comentarios_p as $com): ?>
                                            <div class="comment-item">
                                                <div>
                                                    <span class="comment-author"><?php echo htmlspecialchars($com['autor']); ?></span>
                                                    <span class="comment-date"><?php echo htmlspecialchars($com['fecha']); ?></span>
                                                </div>
                                                <div class="comment-text"><?php echo htmlspecialchars($com['texto']); ?></div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p style="font-size:0.78rem; color:var(--dusty-denim); font-style:italic; margin-bottom:8px;">Aun no hay comentarios en esta noticia.</p>
                                    <?php endif; ?>

                                    <form method="POST" action="" class="comment-form-grid">
                                        <input type="hidden" name="publicar_comentario_noticia" value="1">
                                        <input type="hidden" name="id_noticia" value="<?php echo htmlspecialchars($id_not_p); ?>">
                                        <textarea name="comentario_texto" class="comment-input-short" rows="2" placeholder="Escribe tu comentario sobre esta noticia..." required></textarea>
                                        <button type="submit" class="comment-btn-send">PUBLICAR COMENTARIO</button>
                                    </form>
                                </div>
                            </div>

                            <!-- NOTICIAS SECUNDARIAS EN GRID DE 2 COLUMNAS -->
                            <div class="news-card-secondary-grid">
                                <?php for ($i = 1; $i < count($noticias_reales); $i++): 
                                    $n = $noticias_reales[$i];
                                    $id_not_sec = $n['id_noticia'] ?? $n['id'] ?? ($i + 1);
                                    $likes_s = $_SESSION['likes'][$id_not_sec] ?? 20;
                                    $comentarios_s = $_SESSION['comentarios_noticias'][$id_not_sec] ?? [];

                                    $tit_s = htmlspecialchars($n['titulo'], ENT_QUOTES, 'UTF-8');
                                    $cont_s = htmlspecialchars($n['contenido'], ENT_QUOTES, 'UTF-8');
                                    $img_sec = !empty($n['imagen']) ? $n['imagen'] : "img/noticia_{$id_not_sec}.jpg";
                                    $fecha_sec = $n['fecha_publicacion'] ?? date('Y-m-d H:i:s');
                                ?>
                                    <div class="news-card-sub">
                                        <div onclick="toggleDesplegable('desplegable-<?php echo $id_not_sec; ?>')" style="cursor:pointer;">
                                            <span class="news-tag" style="background:var(--dusty-denim); color:var(--shadow-grey);"><?php echo $n['tag'] ?? 'INFORMACIÓN REGIONAL'; ?></span>
                                            
                                            <div class="news-img-box">
                                                <img src="<?php echo htmlspecialchars($img_sec); ?>" 
                                                     alt="<?php echo $tit_s; ?>" 
                                                     class="news-img-sub"
                                                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1585829365295-ab7cd400c167?auto=format&fit=crop&w=600&q=80';">
                                            </div>

                                            <h4 class="news-title-sub"><?php echo htmlspecialchars($n['titulo']); ?></h4>
                                            <p style="color:var(--pale-sky); font-size:0.82rem; line-height:1.4; margin-bottom:8px;">
                                                <?php echo htmlspecialchars(substr($n['contenido'], 0, 110)) . '...'; ?>
                                            </p>
                                            <small style="color:var(--dusty-denim); font-weight:bold; font-size:0.72rem;">[+] Desplegar noticia completa</small>
                                        </div>

                                        <div id="desplegable-<?php echo $id_not_sec; ?>" class="contenido-desplegable">
                                            <div class="news-body-text"><?php echo htmlspecialchars($n['contenido']); ?></div>

                                            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:12px;">
                                                <a href="?dar_like=<?php echo urlencode($id_not_sec); ?>" class="btn-like-goth" style="font-size:0.75rem; padding:4px 10px;">
                                                    Me gusta (<?php echo $likes_s; ?>)
                                                </a>
                                                <button type="button" class="btn-pdf-goth" style="font-size:0.75rem; padding:4px 10px;" onclick="verPeriodico('<?php echo $tit_s; ?>', '<?php echo $cont_s; ?>', '<?php echo $fecha_sec; ?>', '<?php echo $img_sec; ?>')">
                                                    IMPRIMIR PDF
                                                </button>
                                            </div>

                                            <div class="comments-box-goth" style="padding:10px;">
                                                <h4 class="comments-title" style="font-size:0.75rem;">OPINIONES (<?php echo count($comentarios_s); ?>)</h4>
                                                
                                                <?php foreach ($comentarios_s as $com_s): ?>
                                                    <div class="comment-item" style="padding:6px;">
                                                        <span class="comment-author" style="font-size:0.72rem;"><?php echo htmlspecialchars($com_s['autor']); ?>:</span>
                                                        <span class="comment-text" style="font-size:0.78rem; display:inline;"><?php echo htmlspecialchars($com_s['texto']); ?></span>
                                                    </div>
                                                <?php endforeach; ?>

                                                <form method="POST" action="" class="comment-form-grid" style="gap:5px; margin-top:8px;">
                                                    <input type="hidden" name="publicar_comentario_noticia" value="1">
                                                    <input type="hidden" name="id_noticia" value="<?php echo htmlspecialchars($id_not_sec); ?>">
                                                    <input type="text" name="comentario_texto" class="comment-input-short" placeholder="Escribe tu comentario..." style="font-size:0.75rem; padding:5px;" required>
                                                    <button type="submit" class="comment-btn-send" style="padding:4px 8px; font-size:0.7rem;">PUBLICAR</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endfor; ?>
                            </div>

                            <!-- BOTÓN "VER MÁS NOTICIAS" -->
                            <div style="text-align:center; margin-top:25px; padding-top:15px; border-top:1px dashed var(--deep-lilac);">
                                <a href="?limite=<?php echo $limite_noticias + 6; ?>#ultimas-noticias" class="btn-submit" style="display:inline-block; text-decoration:none; padding:12px 28px; font-size:0.9rem; background:var(--deep-lilac); border:1px solid var(--pale-sky);">
                                    VER MÁS NOTICIAS (+6)
                                </a>
                                <?php if ($limite_noticias > 6): ?>
                                    <a href="index.php#ultimas-noticias" class="btn-goth-action" style="margin-left:10px; font-size:0.85rem; padding:11px 18px;">
                                        Mostrar Menos
                                    </a>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>

                    <!-- BLOQUE 2: SECCIÓN SEPARADA INDEPENDIENTE DE ARTÍCULOS Y COLUMNAS DE OPINIÓN -->
                    <div class="articles-section-block" id="seccion-articulos">
                        <h2 class="section-headline-title" style="border-bottom-color:var(--dusty-denim);">
                            ARTÍCULOS Y COLUMNAS DE OPINIÓN
                            <small style="color:var(--pale-sky);">Mostrando <?php echo $limite_articulos; ?> publicaciones especiales</small>
                        </h2>

                        <?php
                        $articulos_lista_bd = [];
                        if ($conexion_exitosa) {
                            try {
                                $stmt_art = $pdo->prepare("SELECT * FROM `articulos` ORDER BY `fecha_publicacion` DESC LIMIT :limite_art");
                                $stmt_art->bindValue(':limite_art', $limite_articulos, PDO::PARAM_INT);
                                $stmt_art->execute();
                                $articulos_lista_bd = $stmt_art->fetchAll();
                            } catch (PDOException $e) {
                                $articulos_lista_bd = [];
                            }
                        }

                        if (empty($articulos_lista_bd)) {
                            $articulos_offline_todos = [
                                [
                                    'id_articulo' => 'art1',
                                    'titulo' => 'EL FUTURO DEL PERIODISMO DIGITAL EN LA FRONTERA DE BAJA CALIFORNIA',
                                    'autor' => 'Mabel Good',
                                    'imagen' => 'img/articulo_1.jpg',
                                    'contenido' => "TIJUANA, B.C. — La evolucion tecnologica no solo transforma las herramientas de difusion, sino la relacion directa entre el periodista y los lectores.\n\nEn este articulo especial de investigacion analizamos la importancia de la transparencia en las bases de datos abiertas, el libre acceso a la hemeroteca y los retos eticos frente al surgimiento de la inteligencia artificial y la desinformacion en las redes sociales.",
                                    'fecha_publicacion' => date('Y-m-d 09:00:00')
                                ],
                                [
                                    'id_articulo' => 'art2',
                                    'titulo' => 'DESAFÍOS ECONÓMICOS Y COMERCIO TRANSFRONTERIZO EN TIJUANA 2026',
                                    'autor' => 'Mabel Good',
                                    'imagen' => 'img/articulo_2.jpg',
                                    'contenido' => "TIJUANA, B.C. — Un examen detallado sobre las dinamicas de importacion, el comportamiento del tipo de cambio del dolar y las oportunidades para pequeñas y medianas empresas en la region fronteriza.\n\nLa posicion geografica privilegiada de Tijuana exige politicas fiscales modernas y facilidades en el comercio electronico para mantener la competitividad regional.",
                                    'fecha_publicacion' => date('Y-m-d 11:30:00', strtotime('-1 day'))
                                ],
                                [
                                    'id_articulo' => 'art3',
                                    'titulo' => 'ÉTICA PERIODÍSTICA Y LIBERTAD DE EXPRESIÓN EN EL SIGLO XXI',
                                    'autor' => 'Redaccion De Ultima',
                                    'imagen' => 'img/articulo_3.jpg',
                                    'contenido' => "REDACCIÓN — La proteccion de las fuentes periodisticas y la imparcialidad en la cobertura de hechos comunitarios constituyen la columna vertebral de De Ultima.\n\nEn esta entrega abordamos las mejores practicas internacionales para mantener la credibilidad informativa frente a intereses corporativos y politicos.",
                                    'fecha_publicacion' => date('Y-m-d 16:20:00', strtotime('-2 days'))
                                ],
                                [
                                    'id_articulo' => 'art4',
                                    'titulo' => 'PRESERVACIÓN HISTÓRICA: DE LOS PERIÓDICOS IMPRESOS A LAS HEMEROTECAS EN LA NUBE',
                                    'autor' => 'Mabel Good',
                                    'imagen' => 'img/articulo_4.jpg',
                                    'contenido' => "TIJUANA, B.C. — La transicion de las hemerotecas de papel a plataformas digitales descentralizadas garantiza que las futuras generaciones de investigadores puedan consultar la memoria historica de Baja California en formato PDF sin deterioro fisico.",
                                    'fecha_publicacion' => date('Y-m-d 18:45:00', strtotime('-3 days'))
                                ],
                                [
                                    'id_articulo' => 'art5',
                                    'titulo' => 'LA FRONTERA COMO NÚCLEO CREATIVO: LITERATURA Y PERIODISMO BAJACALIFORNIANO',
                                    'autor' => 'Cronista de Redaccion',
                                    'imagen' => 'img/articulo_5.jpg',
                                    'contenido' => "TIJUANA, B.C. — Un recorrido por las obras ensayisticas y cronicas periodisticas que retratan la dinamica bicultural de la zona fronteriza entre Mexico y Estados Unidos.",
                                    'fecha_publicacion' => date('Y-m-d 10:15:00', strtotime('-4 days'))
                                ],
                                [
                                    'id_articulo' => 'art6',
                                    'titulo' => 'MEDIOS INDEPENDIENTES Y SOSTENIBILIDAD FINANCIERA EN LA ERA DIGITAL',
                                    'autor' => 'Redaccion De Ultima',
                                    'imagen' => 'img/articulo_6.jpg',
                                    'contenido' => "TIJUANA, B.C. — Analisis sobre los modelos de suscripcion VIP, pases de lectura y aportaciones comunitarias como alternativas reales a los monopolios publicitarios tradicionales.",
                                    'fecha_publicacion' => date('Y-m-d 14:00:00', strtotime('-5 days'))
                                ]
                            ];

                            $articulos_lista_bd = array_slice($articulos_offline_todos, 0, $limite_articulos);
                        }
                        ?>

                        <div class="articles-grid-container">
                            <?php 
                            foreach ($articulos_lista_bd as $index_art => $art): 
                                $id_art = $art['id_articulo'] ?? ('art' . ($index_art + 1));
                                $likes_art = $_SESSION['likes'][$id_art] ?? 30;
                                $coms_art = $_SESSION['comentarios_noticias'][$id_art] ?? [];

                                preg_match('/\d+/', $id_art, $coincidencias);
                                $num_art = !empty($coincidencias[0]) ? $coincidencias[0] : ($index_art + 1);

                                $tit_art = htmlspecialchars($art['titulo'], ENT_QUOTES, 'UTF-8');
                                $cont_art = htmlspecialchars($art['contenido'], ENT_QUOTES, 'UTF-8');
                                
                                $img_art = !empty($art['imagen']) ? $art['imagen'] : "img/articulo_{$num_art}.jpg";
                                $fecha_art = $art['fecha_publicacion'] ?? date('Y-m-d H:i:s');
                                $autor_art = htmlspecialchars($art['autor'] ?? 'Mabel Good');
                            ?>
                                <div class="article-card-box">
                                    <div>
                                        <span class="news-tag" style="background:var(--dusty-denim); color:var(--shadow-grey);">COLUMNA / ARTÍCULO</span>
                                        <div class="article-author-tag">Por: <?php echo $autor_art; ?> | <?php echo $fecha_art; ?></div>
                                        
                                        <div class="news-img-box" style="height:150px;">
                                            <img src="<?php echo htmlspecialchars($img_art); ?>" 
                                                 alt="<?php echo $tit_art; ?>" 
                                                 class="news-img-sub"
                                                 onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=800&q=80';">
                                        </div>

                                        <h3 style="font-size:1.15rem; color:var(--pale-sky); margin-bottom:8px; text-transform:uppercase; font-weight:800; line-height:1.3;"><?php echo htmlspecialchars($art['titulo']); ?></h3>
                                        
                                        <p style="font-size:0.85rem; color:var(--pale-sky); line-height:1.4; margin-bottom:12px;">
                                            <?php echo htmlspecialchars(substr($art['contenido'], 0, 140)) . '...'; ?>
                                        </p>
                                    </div>

                                    <div>
                                        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; border-top:1px dashed var(--deep-lilac); padding-top:10px;">
                                            <a href="?dar_like=<?php echo urlencode($id_art); ?>" class="btn-like-goth" style="font-size:0.75rem; padding:4px 10px;">
                                                Me gusta (<?php echo $likes_art; ?>)
                                            </a>
                                            <button type="button" class="btn-pdf-goth" style="font-size:0.75rem; padding:4px 10px;" onclick="verPeriodico('<?php echo $tit_art; ?>', '<?php echo $cont_art; ?>', '<?php echo $fecha_art; ?>', '<?php echo $img_art; ?>')">
                                                IMPRIMIR PDF
                                            </button>
                                        </div>

                                        <!-- SECCIÓN DE COMENTARIOS DEL ARTÍCULO -->
                                        <div class="comments-box-goth" style="margin-top:10px; padding:10px;">
                                            <h4 class="comments-title" style="font-size:0.75rem;">COMENTARIOS DEL ARTÍCULO (<?php echo count($coms_art); ?>)</h4>
                                            
                                            <?php foreach ($coms_art as $com_a): ?>
                                                <div class="comment-item" style="padding:4px 6px;">
                                                    <span class="comment-author" style="font-size:0.72rem;"><?php echo htmlspecialchars($com_a['autor']); ?>:</span>
                                                    <span class="comment-text" style="font-size:0.78rem; display:inline;"><?php echo htmlspecialchars($com_a['texto']); ?></span>
                                                </div>
                                            <?php endforeach; ?>

                                            <form method="POST" action="" class="comment-form-grid" style="gap:5px; margin-top:8px;">
                                                <input type="hidden" name="publicar_comentario_noticia" value="1">
                                                <input type="hidden" name="id_noticia" value="<?php echo htmlspecialchars($id_art); ?>">
                                                <input type="text" name="comentario_texto" class="comment-input-short" placeholder="Opinar sobre este articulo..." style="font-size:0.75rem; padding:5px;" required>
                                                <button type="submit" class="comment-btn-send" style="padding:4px 8px; font-size:0.7rem;">PUBLICAR COMENTARIO</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- BOTÓN "VER MÁS ARTÍCULOS" -->
                        <div style="text-align:center; margin-top:25px; padding-top:15px; border-top:1px dashed var(--dusty-denim);">
                            <a href="?limite_articulos=<?php echo $limite_articulos + 4; ?>#seccion-articulos" class="btn-submit" style="display:inline-block; text-decoration:none; padding:12px 28px; font-size:0.9rem; background:var(--dusty-denim); color:var(--shadow-grey); border:1px solid var(--pale-sky); font-weight:900;">
                                VER MÁS ARTÍCULOS (+4)
                            </a>
                            <?php if ($limite_articulos > 4): ?>
                                <a href="index.php#seccion-articulos" class="btn-goth-action" style="margin-left:10px; font-size:0.85rem; padding:11px 18px;">
                                    Mostrar Menos
                                </a>
                            <?php endif; ?>
                        </div>

                    </div>

                </div>

                <!-- SIDEBAR DERECHA -->
                <aside class="sidebar-container">
                    <div class="sidebar-block">
                        <h3 class="sidebar-title">Secciones Periodísticas</h3>
                        <ul class="sidebar-list">
                            <li><a href="#ultimas-noticias">Noticias Principales</a> <span class="sidebar-badge">Hoy</span></li>
                            <li><a href="#seccion-articulos">Artículos & Opinión</a> <span class="sidebar-badge">Editorial</span></li>
                            <li><a href="?accion=tienda">Tienda Oficial</a> <span class="sidebar-badge">Shop</span></li>
                            <li><a href="?accion=vip">Suscripciones VIP</a> <span class="sidebar-badge">VIP</span></li>
                            <li><a href="?accion=login">Cuenta de Usuario</a> <span class="sidebar-badge">Login</span></li>
                        </ul>
                    </div>

                    <?php if (empty($_SESSION['es_vip'])): ?>
                        <div class="sidebar-block">
                            <h3 class="sidebar-title">Publicidad Local</h3>
                            <div class="ad-card-sidebar">
                                <span class="ad-tag-badge">LOCAL PATROCINADO</span>
                                <div class="ad-title">Cafeteria La Redaccion</div>
                                <div class="ad-img-box">
                                    <img src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=600&q=80" alt="Cafeteria">
                                </div>
                                <div class="ad-desc">El mejor cafe de grano en Tijuana para acompañar tus lecturas nocturnas de periodicos.</div>
                                <a href="?accion=tienda" class="btn-buy-large" style="width:100%; font-size:0.75rem; padding:6px;">Ver Promocion</a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="sidebar-block">
                        <h3 class="sidebar-title">Estatus del Sistema</h3>
                        <p style="font-size:0.8rem; color:var(--pale-sky); line-height:1.4;">
                            Conexion MySQL: <b><?php echo $conexion_exitosa ? 'ACTIVA' : 'INACTIVA'; ?></b><br>
                            Perfil Activo: <b><?php echo $es_empleado ? 'Empleado' : ($es_lector ? 'Lector Registrado' : 'Visitante'); ?></b>
                        </p>
                    </div>
                </aside>

            </div>

            <!-- BOTONES DE ACCESO RÁPIDO A TIENDA Y VIP -->
            <div class="store-vip-section">
                <h2 class="section-headline-title" style="margin-bottom:15px;">
                    SERVICIOS, SUSCRIPCIONES VIP Y TIENDA
                </h2>
                <div class="headline-access-grid">
                    <a href="?accion=tienda" class="big-goth-btn">
                        <div class="btn-text">
                            <strong>TIENDA EN LINEA OFICIAL</strong>
                            <small>Catalogo de mercancias oficiales y productos de redaccion</small>
                        </div>
                        <span style="font-size:1.2rem; font-weight:800;">-></span>
                    </a>

                    <a href="?accion=vip" class="big-goth-btn btn-vip">
                        <div class="btn-text">
                            <strong>MEMBRESÍAS Y SUSCRIPCIONES VIP</strong>
                            <small>Acceso exclusivo a reportajes de investigacion y hemeroteca digital</small>
                        </div>
                        <span style="font-size:1.2rem; font-weight:800;">-></span>
                    </a>
                </div>
            </div>

            <!-- PANEL DE NAVEGACIÓN DE TABLAS BD (SOLO EMPLEADOS) -->
            <?php if ($es_empleado): ?>
                <nav class="monster-nav-container">
<?php
     echo "Bienvenidos a De Ultima";
?> 
  
  <!-- BARRA DE BÚSQUEDA EN TIEMPO REAL -->
  <div style="margin: 15px 0; position: relative; display: inline-block; width: 320px;">
      <input type="text" id="inputBuscador" placeholder="🔍 Buscar datos en la página..." autocomplete="off" style="width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; font-size: 14px;">
      <div id="resultadosBusqueda" style="position: absolute; top: 100%; left: 0; right: 0; background: #fff; border: 1px solid #ccc; border-top: none; z-index: 1000; max-height: 250px; overflow-y: auto; box-shadow: 0px 4px 6px rgba(0,0,0,0.1);"></div>
  </div>

  <!-- SCRIPT DE BÚSQUEDA AJAX -->
  <script>
  document.getElementById('inputBuscador').addEventListener('keyup', function() {
      let termino = this.value.trim();
      let contenedor = document.getElementById('resultadosBusqueda');

      if (termino.length === 0) {
          contenedor.innerHTML = '';
          return;
      }

      fetch('buscar.php?q=' + encodeURIComponent(termino))
          .then(response => response.text())
          .then(data => {
              contenedor.innerHTML = data;
          })
          .catch(error => console.error('Error:', error));
  });

  document.addEventListener('click', function(e) {
      if (!e.target.closest('#inputBuscador') && !e.target.closest('#resultadosBusqueda')) {
          document.getElementById('resultadosBusqueda').innerHTML = '';
      }
  });
  </script>

<br>
 <h3>Inicio</h3>
<br>
   <li><a href="?accion=veranuncios"> anuncios </a></li> 
   <li><a href="?accion=formularioanuncios"> formulario anuncios </a></li>
   <br>
   <li><a href="?accion=verarticulos"> articulos </a></li>
   <li><a href="?accion=formularioarticulos"> formulario articulos </a></li>
   <br>
   <li><a href="?accion=verautores"> autores </a></li>
   <li><a href="?accion=formularioautores"> formulario autores </a></li>
   <br>
   <li><a href="?accion=vercategoria_de_publicaciones"> categoria de publicaciones </a></li>
   <li><a href="?accion=formulariocategoriadepublicaciones"> formulario categoria de publicaciones </a></li>
   <br>
   <li><a href="?accion=vercolaboradores"> colaboradores</a></li>
   <li><a href="?accion=formulariocolaboradores"> formulario colaboradores</a></li>
   <br>
   <li><a href="?accion=vercomentarios"> comentarios</a></li>
   <li><a href="?accion=formulariocomentarios"> formulario comentarios</a></li>
   <br>
   <li><a href="?accion=verempleados"> empleados</a></li>
   <li><a href="?accion=formularioempleados"> formulario empleados</a></li>
   <br>
   <li><a href="?accion=verfavoritos"> favoritos</a></li>
   <li><a href="?accion=formulariofavoritos"> formulario favoritos</a></li>
   <br>
   <li><a href="?accion=verfuentes_de_informacion"> fuentes de informacion</a></li>
   <li><a href="?accion=formulariofuentesdeinformacion"> formulario fuentes de informacion</a></li>
   <br>
   <li><a href="?accion=vergeneros_literarios"> generos literarios</a></li>
   <li><a href="?accion=formulariogenerosliterarios"> formulario generos literarios</a></li>
   <br>
   <li><a href="?accion=verhorario_de_empleados"> horario de empleados</a></li>
   <li><a href="?accion=formulariohorariodeempleados"> formulario horario de empleados</a></li>
   <br>
   <li><a href="?accion=verimagenes"> imagenes</a></li>
   <li><a href="?accion=formularioimagenes"> formulario imagenes</a></li>
   <br>
   <li><a href="?accion=verlectores"> lectores</a></li>
   <li><a href="?accion=formulariolectores"> formulario lectores</a></li>
   <br>
   <li><a href="?accion=vermercancias"> mercancias</a></li>
   <li><a href="?accion=formulariomercancias"> formulario mercancias</a></li>
   <br>
   <li><a href="?accion=vernoticias"> noticias</a></li>
   <li><a href="?accion=formularionoticias"> formulario noticias</a></li>
   <br>
   <li><a href="?accion=verpagos"> pagos</a></li>
   <li><a href="?accion=formulariopagos"> formulario pagos</a></li>
   <br>
   <li><a href="?accion=verpatrocinadores"> patrocinadores</a></li>
   <li><a href="?accion=formulariopatrocinadores"> formulario patrocinadores</a></li>
   <br>
   <li><a href="?accion=verpublicaciones"> publicaciones</a></li>
   <li><a href="?accion=formulariopublicaciones"> formulario publicaciones</a></li>
   <br>
   <li><a href="?accion=verpublicidades"> publicidades</a></li>
   <li><a href="?accion=formulariopublicidades"> formulario publicidades</a></li>
   <br>
   <li><a href="?accion=versucursales"> sucursales</a></li>
   <li><a href="?accion=formulariosucursales"> formulario sucursales</a></li>
   <br>
   <li><a href="?accion=versuscripciones"> suscripciones</a></li>
   <li><a href="?accion=formulariosuscripciones"> formulario suscripciones</a></li>
   <br>
   <li><a href="?accion=vertemas"> temas</a></li>
   <li><a href="?accion=formulariotemas"> formulario temas</a></li>
   <br>
   <li><a href="?accion=vertipoempleados"> tipo empleados</a></li>
   <li><a href="?accion=formulariotipoempleados"> formulario tipo empleados</a></li>
   <br>
   <li><a href="?accion=vertipodepago"> tipo de pago </a></li>
   <li><a href="?accion=formulariotipodepago"> formulario tipo de pago </a></li>
   <br>
   <li><a href="?accion=vertiposueldo"> tipo de sueldo </a></li>
   <li><a href="?accion=formulariotiposueldo"> formulario tipo de sueldo </a></li>
   <br>
   <li><a href="?accion=vertipolector"> tipo lectores </a></li>
   <li><a href="?accion=formulariotipolector"> formulario tipo lectores </a></li>
   <br>
   <li><a href="?accion=vertiposuscripciones"> tipo suscripciones</a></li>
   <li><a href="?accion=formulariotiposuscripciones"> formulario tipo suscripciones</a></li>
   <br>
   <li><a href="?accion=vervideos"> videos </a></li>
   <li><a href="?accion=formulariovideos"> formulario videos </a></li>
   <br>
   <li><a href="?accion=vervotacionesarticulos"> votaciones articulos </a></li>
   <li><a href="?accion=formulariovotacionesarticulos"> formulario votaciones articulos </a></li>
   <br>
   <li><a href="?accion=vervotacionesautores"> votaciones autores </a></li>
   <li><a href="?accion=formulariovotacionesautores"> formulario votaciones autores </a></li>
                </nav>
            <?php endif; ?>

        <?php endif; ?>

    </div>

    <!-- MODAL NOTICIA ÚLTIMA HORA -->
    <div id="modalTickerNoticia" class="modal-overlay" style="display:none;">
        <div class="modal-box">
            <button class="modal-close-btn" onclick="cerrarModalTicker()">X</button>
            <span class="news-tag" style="background:#ff4757; color:#fff;">ULTIMA HORA</span>
            <h3 id="modalTkTitulo" style="font-size:1.25rem; font-weight:800; color:var(--pale-sky); margin-bottom:8px; line-height:1.3; text-transform:uppercase;"></h3>
            <div id="modalTkFecha" style="font-size:0.75rem; color:var(--dusty-denim); margin-bottom:14px; font-weight:bold;"></div>
            <p id="modalTkContenido" style="font-size:0.9rem; color:var(--pale-sky); line-height:1.5; margin-bottom:18px; white-space:pre-line;"></p>
        </div>
    </div>

    <!-- HOJA MODAL PARA IMPRESIÓN DIRECTA O PDF DE NOTICIAS Y ARTÍCULOS -->
    <div id="modalPeriodico" class="modal-overlay" style="display:none;">
        <div style="background:#ffffff; color:#111111; width:90%; max-width:700px; max-height:90vh; overflow-y:auto; padding:35px; font-family:'Georgia', serif; position:relative;">
            <button type="button" onclick="cerrarModal()" style="position:absolute; top:12px; right:15px; background:#ff007f; color:#fff; border:none; padding:6px 12px; font-weight:bold; cursor:pointer;">X CERRAR</button>
            
            <div style="text-align:right; margin-bottom:15px;">
                <button type="button" onclick="window.print()" style="background:#8350c4; color:#fff; border:none; padding:8px 16px; font-weight:bold; cursor:pointer;">
                    IMPRIMIR / GUARDAR PDF
                </button>
            </div>

            <div style="text-align:center; border-bottom:3px double #111; padding-bottom:10px; margin-bottom:15px;">
                <h1 style="font-size:28px; font-weight:900; margin:0; text-transform:uppercase;">DIARIO DE ÚLTIMA</h1>
                <div style="font-size:11px; text-transform:uppercase; color:#555;">Edicion Oficial de Imprenta / Noticias y Articulos</div>
                <div style="border-top:1px solid #111; border-bottom:1px solid #111; padding:4px 0; margin-top:8px; font-size:11px; font-weight:bold; display:flex; justify-content:space-between;">
                    <span>Tijuana, B.C.</span>
                    <span id="modalFecha"></span>
                    <span>Edicion Digital</span>
                </div>
            </div>

            <h2 id="modalTitulo" style="font-size:22px; margin:20px 0 10px 0; text-align:center; color:#111;"></h2>

            <div style="text-align:center; margin:15px 0;">
                <img id="modalImagenPdf" src="" alt="Fotografía Noticia / Artículo" style="max-width:100%; height:auto; max-height:280px; border:1px solid #333; display:none;">
            </div>

            <div id="modalTexto" style="text-align:justify; line-height:1.6; font-size:14px; white-space:pre-line; color:#222;"></div>
        </div>
    </div>

    <!-- MODAL QUIÉNES SOMOS -->
    <div id="modalQuienesSomos" class="modal-overlay" style="display:none;">
        <div class="modal-box" style="max-width:680px; border-color:var(--dusty-denim);">
            <button class="modal-close-btn" onclick="cerrarQuienesSomos()">X</button>
            <span class="news-tag" style="background:var(--dusty-denim); color:var(--shadow-grey);">ACERCA DE NUESTRO DIARIO</span>
            <h3 style="font-size:1.6rem; font-weight:900; color:var(--pale-sky); margin:10px 0; text-transform:uppercase;">
                ¿QUIÉNES SOMOS? — PERIÓDICO DIGITAL DE ÚLTIMA
            </h3>
            <div style="font-size:0.88rem; color:var(--pale-sky); line-height:1.6; margin-bottom:15px;">
                <p style="margin-bottom:10px;">
                    <b>De Última</b> es un medio periodistico independiente fundado en Tijuana, Baja California. Nuestra mision es entregar periodismo de investigacion riguroso, directo y transparente sobre los acontecimientos mas relevantes de la region fronteriza.
                </p>
                <p style="margin-bottom:10px;">
                    Bajo la direccion periodistica de <b>Mabel Good</b>, nuestra redaccion combina la etica periodistica clasica con tecnologia moderna para garantizar informacion rapida, veraz y objetiva.
                </p>
            </div>
            <div style="text-align:center; border-top:1px solid var(--deep-lilac); padding-top:14px;">
                <button onclick="cerrarQuienesSomos()" class="btn-submit" style="background:var(--dusty-denim); color:var(--shadow-grey);">Entendido / Cerrar</button>
            </div>
        </div>
    </div>

    <footer class="site-footer">
        <h2 class="footer-logo">DE ÚLTIMA</h2>
        <p class="footer-slogan">Las noticias, sin rodeos.</p>
        
        <div class="footer-links">
            <a href="index.php">Portada Noticias</a>
            <a href="#seccion-articulos">Articulos & Opinion</a>
            <a href="?accion=tienda">Tienda Oficial</a>
            <a href="?accion=vip">Membresias VIP</a>
            <a href="?accion=carrito">Mi Carrito</a>
            <a href="?accion=login">Acceder / Registrarse</a>
        </div>

        <div style="margin-top:15px;">
            <button type="button" class="btn-about-footer" onclick="abrirQuienesSomos()">
                ¿Quiénes Somos? — Conoce De Última
            </button>
        </div>

        <div style="margin-top:20px; font-size:0.75rem; color:var(--dusty-denim);">
            © <?php echo date('Y'); ?> De Última Tijuana, B.C. Todos los derechos reservados. Redaccion y Edicion Digital.
        </div>
    </footer>

    <!-- SCRIPTS JS COMPLETO -->
    <script>
    var listaMusica = [
        {
            titulo: 'Monster High — "Fright Song"',
            artista: 'Pista 1 de 9 — Tema Principal de Redaccion',
            src: 'fright_song.mp3',
            fallback: 'https://ia801503.us.archive.org/15/items/monster-high-fright-song/Monster%20High%20Fright%20Song.mp3'
        },
        {
            titulo: 'Gothic Dark Ambient — "Night Breeze"',
            artista: 'Pista 2 de 9 — Ambiente Periodistico Nocturno',
            src: 'musica_2.mp3',
            fallback: 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3'
        },
        {
            titulo: 'Cyber Gothic — "Midnight Deadline"',
            artista: 'Pista 3 de 9 — Edicion de Madrugada',
            src: 'musica_3.mp3',
            fallback: 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3'
        },
        {
            titulo: 'Press Lounge — "Front Page News"',
            artista: 'Pista 4 de 9 — Investigacion Periodistica',
            src: 'musica_4.mp3',
            fallback: 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3'
        },
        {
            titulo: 'Armando Orquez — "Pero, Te Amo"',
            artista: 'Pista 5 de 9 — Seleccion Musical',
            src: 'WhatsApp Audio 2026-11-16 at 4.57.32 PM.mpeg'
        },
        {
            titulo: 'Joan Sebastian — "Secreto de Amor"',
            artista: 'Pista 6 de 9 — Seleccion Musical',
            src: 'WhatsApp Audio 2026-11-16 at 4.59.47 PM.mpeg'
        },
        {
            titulo: 'Chayanne — "Lo Dejaría Todo"',
            artista: 'Pista 7 de 9 — Seleccion Musical',
            src: 'WhatsApp Audio 2026-11-16 at 5.04.00 PM.mpeg'
        },
        {
            titulo: 'Wolfgang Amadeus Mozart — "Lacrimosa (Réquiem)"',
            artista: 'Pista 8 de 9 — Clasica de Redaccion',
            src: 'WhatsApp Audio 2026-11-16 at 5.07.17 PM.mpeg'
        },
        {
            titulo: 'Hombres G — "Te Quiero"',
            artista: 'Pista 9 de 9 — Seleccion Musical',
            src: 'WhatsApp Audio 2026-11-16 at 4.52.31 PM.mpeg'
        }
    ];

    var currentTrackIndex = 0;

    function initPlaylist() {
        var select = document.getElementById('playlistSelect');
        if (!select) return;
        select.innerHTML = '';
        for (var i = 0; i < listaMusica.length; i++) {
            var opt = document.createElement('option');
            opt.value = i;
            opt.innerText = (i + 1) + '. ' + listaMusica[i].titulo;
            select.appendChild(opt);
        }

        var player = document.getElementById('mainAudioPlayer');
        if (player) {
            player.addEventListener('ended', function() {
                var autoNext = document.getElementById('autoNextCheck').checked;
                if (autoNext) {
                    playNextTrack(true);
                }
            });
        }
    }

    function loadTrack(index, autoPlay) {
        if (index < 0) index = listaMusica.length - 1;
        if (index >= listaMusica.length) index = 0;

        currentTrackIndex = index;
        var song = listaMusica[currentTrackIndex];

        var player = document.getElementById('mainAudioPlayer');
        var source = document.getElementById('mainAudioSource');
        var titleEl = document.getElementById('playerSongTitle');
        var artistEl = document.getElementById('playerSongArtist');
        var selectEl = document.getElementById('playlistSelect');

        if (titleEl) titleEl.innerText = 'Musica de Redaccion: ' + song.titulo;
        if (artistEl) artistEl.innerText = song.artista;
        if (selectEl) selectEl.value = currentTrackIndex;

        source.src = song.src;
        player.load();

        source.onerror = function() {
            if (song.fallback) {
                source.src = song.fallback;
                player.load();
                if (autoPlay) player.play();
            }
        };

        if (autoPlay) {
            player.play().catch(function(e) { console.log('Autoplay prevenido:', e); });
        }
    }

    function playNextTrack(autoPlay) { loadTrack(currentTrackIndex + 1, autoPlay !== undefined ? autoPlay : true); }
    function playPrevTrack() { loadTrack(currentTrackIndex - 1, true); }
    function selectTrackFromMenu(index) { loadTrack(parseInt(index), true); }

    window.addEventListener('DOMContentLoaded', function() {
        initPlaylist();

        setTimeout(function() {
            if (!sessionStorage.getItem('ad_molesto_visto')) {
                var modalAd = document.getElementById('modalAnuncioMolesto');
                if (modalAd) modalAd.style.display = 'flex';
            }
        }, 3000);
    });

    function cerrarAnuncioMolesto() {
        var el = document.getElementById('modalAnuncioMolesto');
        if (el) el.style.display = 'none';
        sessionStorage.setItem('ad_molesto_visto', 'true');
    }

    function cerrarBannerFlotante() {
        var el = document.getElementById('bannerFlotanteBottom');
        if (el) el.style.display = 'none';
    }

    function toggleDesplegable(id) {
        var el = document.getElementById(id);
        if (el.style.display === 'block') {
            el.style.display = 'none';
        } else {
            el.style.display = 'block';
        }
    }

    function abrirModalTicker(id, titulo, contenido, fecha, likes, imagen) {
        document.getElementById('modalTkTitulo').innerText = titulo;
        document.getElementById('modalTkContenido').innerText = contenido;
        document.getElementById('modalTkFecha').innerText = 'Fecha: ' + fecha;
        document.getElementById('modalTickerNoticia').style.display = 'flex';
    }

    function cerrarModalTicker() {
        document.getElementById('modalTickerNoticia').style.display = 'none';
    }

    function verPeriodico(titulo, contenido, fecha, imagen) {
        document.getElementById('modalTitulo').innerText = titulo;
        document.getElementById('modalTexto').innerText = contenido;
        document.getElementById('modalFecha').innerText = 'Fecha: ' + fecha;

        var imgEl = document.getElementById('modalImagenPdf');
        if (imagen && imagen.trim() !== '') {
            imgEl.src = imagen;
            imgEl.style.display = 'inline-block';
        } else {
            imgEl.style.display = 'none';
        }

        document.getElementById('modalPeriodico').style.display = 'flex';
    }

    function cerrarModal() {
        document.getElementById('modalPeriodico').style.display = 'none';
    }

    function abrirQuienesSomos() {
        document.getElementById('modalQuienesSomos').style.display = 'flex';
    }

    function cerrarQuienesSomos() {
        document.getElementById('modalQuienesSomos').style.display = 'none';
    }
    </script>
</body>
</html>