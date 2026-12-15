<?php
  $bienvenida = "Bienvenidos a De Última";
?>

<!-- BANNER DE ACCESO RÁPIDO DEDICADO (TIENDA Y VIP) -->
<div class="main-access-buttons">
    <a href="?accion=tienda" class="big-goth-btn btn-shop">
        <span class="btn-icon">🛍️</span>
        <div class="btn-text">
            <strong>TIENDA EN LÍNEA</strong>
            <small>Boutique Oficial & Mercancías</small>
        </div>
    </a>

    <a href="?accion=vip" class="big-goth-btn btn-vip">
        <span class="btn-icon">👑</span>
        <div class="btn-text">
            <strong>MEMBRESÍAS VIP</strong>
            <small>Cripta de Suscripciones Exclusivas</small>
        </div>
    </a>
</div>

<!-- PANEL DE NAVEGACIÓN Y SISTEMA DE MÓDULOS -->
<nav class="monster-nav-container">
    <div class="monster-nav-header">
        <span class="skull-pulse">☠️</span>
        <span class="nav-title"><?php echo $bienvenida; ?> — Panel General</span>
        <span class="skull-pulse">🕷️</span>
    </div>

    <div class="monster-menu-grid">
        <!-- 1. Publicaciones & Noticias -->
        <div class="menu-category">
            <h4>📰 Publicaciones & Noticias</h4>
            <ul class="clean-menu-list">
                <li><a href="?accion=vernoticias">Ver Noticias</a><a href="?accion=formularionoticias" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=verarticulos">Ver Artículos</a><a href="?accion=formularioarticulos" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=verpublicaciones">Ver Publicaciones</a><a href="?accion=formulariopublicaciones" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=vercategoria_de_publicaciones">Categorías</a><a href="?accion=formulariocategoriadepublicaciones" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=vertemas">Temas de Redacción</a><a href="?accion=formulariotemas" class="link-form">+ Formulario</a></li>
            </ul>
        </div>

        <!-- 2. Anuncios & Publicidad -->
        <div class="menu-category">
            <h4>📢 Anuncios & Publicidad</h4>
            <ul class="clean-menu-list">
                <li><a href="?accion=veranuncios">Ver Anuncios</a><a href="?accion=formularioanuncios" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=verpublicidades">Publicidades</a><a href="?accion=formulariopublicidades" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=verpatrocinadores">Patrocinadores</a><a href="?accion=formulariopatrocinadores" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=tienda">Mercancías / Shop</a><a href="?accion=formulariomercancias" class="link-form">+ Formulario</a></li>
            </ul>
        </div>

        <!-- 3. Lectores & Comunidad -->
        <div class="menu-category">
            <h4>🖤 Lectores & Comunidad</h4>
            <ul class="clean-menu-list">
                <li><a href="?accion=verlectores">Lectores Registrados</a><a href="?accion=formulariolectores" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=vertipolector">Tipos de Lector</a><a href="?accion=formulariotipolector" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=vercomentarios">Comentarios</a><a href="?accion=formulariocomentarios" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=verfavoritos">Lista de Favoritos</a><a href="?accion=formulariofavoritos" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=vervotacionesarticulos">Votos en Artículos</a><a href="?accion=formulariovotacionesarticulos" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=vervotacionesautores">Votos en Autores</a><a href="?accion=formulariovotacionesautores" class="link-form">+ Formulario</a></li>
            </ul>
        </div>

        <!-- 4. Suscripciones & Pagos -->
        <div class="menu-category">
            <h4>💳 Suscripciones & Pagos</h4>
            <ul class="clean-menu-list">
                <li><a href="?accion=vip">Suscripciones Activas</a><a href="?accion=formulariosuscripciones" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=vertiposuscripciones">Tipos de Suscripción</a><a href="?accion=formulariotiposuscripciones" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=verpagos">Historial de Pagos</a><a href="?accion=formulariopagos" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=vertipodepago">Métodos de Pago</a><a href="?accion=formulariotipodepago" class="link-form">+ Formulario</a></li>
            </ul>
        </div>

        <!-- 5. Equipo & Personal -->
        <div class="menu-category">
            <h4>🗡️ Equipo & Personal</h4>
            <ul class="clean-menu-list">
                <li><a href="?accion=verautores">Autores de Notas</a><a href="?accion=formularioautores" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=vercolaboradores">Colaboradores</a><a href="?accion=formulariocolaboradores" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=verempleados">Directorio Empleados</a><a href="?accion=formularioempleados" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=vertipoempleados">Tipos de Empleado</a><a href="?accion=formulariotipoempleados" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=vertiposueldo">Tipos de Sueldo</a><a href="?accion=formulariotiposueldo" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=verhorario_de_empleados">Horarios Laborales</a><a href="?accion=formulariohorariodeempleados" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=versucursales">Sucursales Físicas</a><a href="?accion=formulariosucursales" class="link-form">+ Formulario</a></li>
            </ul>
        </div>

        <!-- 6. Multimedia & Fuentes -->
        <div class="menu-category">
            <h4>📹 Multimedia & Fuentes</h4>
            <ul class="clean-menu-list">
                <li><a href="?accion=verimagenes">Galería Imágenes</a><a href="?accion=formularioimagenes" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=vervideos">Videos Grabados</a><a href="?accion=formulariovideos" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=verfuentes_de_informacion">Fuentes de Información</a><a href="?accion=formulariofuentesdeinformacion" class="link-form">+ Formulario</a></li>
                <li><a href="?accion=vergeneros_literarios">Géneros Literarios</a><a href="?accion=formulariogenerosliterarios" class="link-form">+ Formulario</a></li>
            </ul>
        </div>
    </div>
</nav>