<?php $permisos = $this->session->userdata('permisos'); ?>
<!-- Navbar Start -->
<nav class="navigation">
    <ul class="list-unstyled">
        <li class=""><a href="<?=base_url()?>cms/main"><i class="zmdi zmdi-view-dashboard"></i> <span class="nav-label">Inicio</span></a></li>
        <?php if(isGranted('usuarios')){ ?>
        <li class="has-submenu <?=($current == 'usuarios')?'active':''?>">
            <a href="#"><i class="fa fa-users"></i> <span class="nav-label">Usuarios</span><span class="menu-arrow"></span></a>
            <ul class="list-unstyled">
                <li><a href="<?=base_url()?>cms/usuarios">Listado de usuarios</a></li>
                <li><a href="<?=base_url()?>cms/usuarios/clientes">Clientes</a></li>
            </ul>
        </li>
        <?php } if(isGranted('articulos')) { ?>
        <li class="has-submenu <?=($current == 'articulos')?'active':''?>">
            <a href="#"><i class="fa fa-file-alt"></i> <span class="nav-label">Artículos</span><span class="menu-arrow"></span></a>
            <ul class="list-unstyled">
                <li><a href="<?=base_url()?>cms/articulos">Artículos</a></li>
                <li><a href="<?=base_url()?>cms/obras">Obras</a></li>
                <li><a href="<?=base_url()?>cms/tags">Tipos</a></li>
            </ul>
        </li>
        <?php } if(isGranted('galerias')) { ?>
        <li class="has-submenu <?=($current == 'galerias')?'active':''?>">
            <a href="#"><i class="fa fa-images"></i> <span class="nav-label">Galerías</span><span class="menu-arrow"></span></a>
            <ul class="list-unstyled">
                <li><a href="<?=base_url()?>cms/galerias">Galerias</a></li>
            </ul>
        </li>
        <?php } if(isGranted('eventos')) { ?>
            <li class="has-submenu <?=($current == 'eventos')?'active':''?>">
                <a href="#"><i class="fa fa-calendar-alt"></i> <span class="nav-label">Eventos</span><span class="menu-arrow"></span></a>
                <ul class="list-unstyled">
                    <li><a href="<?=base_url()?>cms/eventos">Eventos</a></li>
                    <li><a href="<?=base_url()?>cms/calendarios">Calendarios</a></li>
                </ul>
            </li>
        <?php } if(isGranted('opciones')) { ?>
            <li class="has-submenu <?=($current == 'opciones')?'active':''?>">
                <a href="#"><i class="fa fa-cog"></i> <span class="nav-label">Opciones</span><span class="menu-arrow"></span></a>
                <ul class="list-unstyled">
                    <li><a href="<?=base_url()?>cms/modulos">Módulos</a></li>
                    <li><a href="<?=base_url()?>cms/opciones">Opciones</a></li>
                    <li><a href="<?=base_url()?>cms/atributos">Atributos</a></li>
                    <li><a href="<?=base_url()?>cms/estados">Estados</a></li>
                </ul>
            </li>
        <? } ?>
    </ul>
</nav>
