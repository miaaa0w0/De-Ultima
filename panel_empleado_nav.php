<section class="table-view-container" style="margin-top:35px; border-top:4px double var(--deep-lilac);">
    <div class="table-header-flex" style="flex-wrap:wrap; gap:15px;">
        <div>
            <h3 class="table-title" style="font-size:1.45rem;">ARCHIVO GENERAL DE REDACCIÓN (34 TABLAS)</h3>
            <small style="color:var(--dusty-denim);">Panel exclusivo para editores y administradores</small>
        </div>

        <!-- Buscador AJAX en tiempo real -->
        <div style="position:relative; width:340px; max-width:100%;">
            <input type="text" id="inputBuscador" class="form-input" style="width:100%;" placeholder="Buscar noticias, artículos o mercancías..." autocomplete="off">
            <div id="resultadosBusqueda" style="position:absolute; top:100%; left:0; right:0; z-index:1000; max-height:260px; overflow-y:auto; border:1px solid var(--deep-lilac);"></div>
        </div>
    </div>

    <?php
    $grupos_tablas = [
        'Contenido Editorial' => [
            'noticias' => 'Noticias',
            'articulos' => 'Artículos',
            'publicaciones' => 'Publicaciones',
            'categoria_de_publicaciones' => 'Categorías de Publicación',
            'temas' => 'Temas',
            'generos_literarios' => 'Géneros Literarios',
            'fuentes_de_informacion' => 'Fuentes de Información'
        ],
        'Multimedia e Interacción' => [
            'imagenes' => 'Imágenes',
            'videos' => 'Videos',
            'comentarios' => 'Comentarios',
            'favoritos' => 'Favoritos',
            'votacionesarticulos' => 'Votaciones Artículos',
            'votacionesautores' => 'Votaciones Autores'
        ],
        'Personal y Autores' => [
            'autores' => 'Autores',
            'colaboradores' => 'Colaboradores',
            'empleados' => 'Empleados',
            'tipoempleados' => 'Tipos de Empleados',
            'horario_de_empleados' => 'Horario de Empleados',
            'tiposueldo' => 'Tipos de Sueldo',
            'sucursales' => 'Sucursales'
        ],
        'Lectores y Suscripciones' => [
            'lectores' => 'Lectores',
            'tipolector' => 'Tipos de Lectores',
            'suscripciones' => 'Suscripciones',
            'tiposuscripciones' => 'Planes de Suscripción',
            'pagos' => 'Pagos',
            'tipodepago' => 'Tipos de Pago'
        ],
        'Tienda y Publicidad' => [
            'mercancias' => 'Mercancías',
            'anuncios' => 'Anuncios',
            'publicidades' => 'Publicidades',
            'patrocinadores' => 'Patrocinadores'
        ]
    ];
    ?>

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:18px;">
        <?php foreach ($grupos_tablas as $categoria => $items): ?>
            <div style="background:var(--shadow-grey); border:1px solid var(--deep-lilac); padding:14px;">
                <h4 style="font-family:'Playfair Display', serif; font-size:1.05rem; border-bottom:1px solid var(--dusty-denim); padding-bottom:6px; margin-bottom:10px;">
                    <?php echo $categoria; ?>
                </h4>
                <ul style="list-style:none;">
                    <?php foreach ($items as $slug => $nombre_visible): ?>
                        <li style="display:flex; justify-content:space-between; align-items:center; padding:6px 0; border-bottom:1px dashed rgba(201,224,235,0.12); font-size:0.82rem;">
                            <a href="?accion=ver<?php echo $slug; ?>" style="color:var(--pale-sky); text-decoration:none; font-weight:600;">
                                <?php echo $nombre_visible; ?>
                            </a>
                            <a href="?accion=formulario<?php echo $slug; ?>" style="background:var(--midnight-violet); color:var(--dusty-denim); border:1px solid var(--dusty-denim); padding:2px 7px; text-decoration:none; font-size:0.72rem; font-weight:700;">
                                + Nuevo
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</section>