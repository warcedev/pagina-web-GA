<?=$header?>
    <body id="page-top">
    <?=$menu?>
    <div class="container-fluid p-0">
        <div class="flexslider border-0">
            <ul class="slides">
                <li>
                    <div class="container legends text-center">
                        <h1 class="text-md-center text-sm-center">40<span class="ch">años </span><span>de experiencia</span></h1>
                        <h1 class="text-md-center text-sm-center span-position">7<span class="ch">años </span><span>comprometidos con la excelencia</span>
                    </h1>
                    </div>
                    <img src="./tpl/img/retpo.jpg" />
                </li>
                <li>
                    <div class="container legends text-center">
                        <h2 class="text-md-center text-sm-center">Ofrecemos<span> herramientas de vanguardia y los recursos necesarios para que cada proyecto supere toda expectativa de calidad.</span></h2>
                    </div>
                    <img src="./tpl/img/clientes.jpg" />
                </li>
            </ul>
        </div>

    </div>
    <div class="resto container-fluid">
        <div class="row">
            <!-- que-hacemos -->
            <section class="container-fluid p-b-0 p-t-0">

                    <div class="row">
                        <div class="col-xs-12 col-md-7 p-t-50 p-b-20">
                            <div class="inner-container">

                                <h2 class="subtitle">Algunos de nuestros servicios</h2>
                                <h1 class="titulos">¿Que hacemos?</h1>
                                <img src="<?=$tpl?>img/quehacemos_responsive.jpg" class="img-fluid d-xl-none" style="margin: 0 0 40px;">
                                <div class="quehacemos-info p-20 p-l-0">
                                    <div class="row">
                                        <article class="col-sm-6 item" id="#">
                                            <div class="item_content">
                                                <i class="fas float-left"><img src="<?=$tpl?>img/icon-helmet.png"  alt="icono casco"/> </i>
                                                <h5 class="h5">
                                                    Gerenciamiento de<br />obras
                                                </h5>
                                                <div class="item_introtext float-left">
                                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec
                                                        sollicitudin augue sed purus feugiat bibendum. Suspendisse potenti.
                                                        Aenean est diam, malesuada ut gravida non, pharetra eu est. Donec
                                                        sed.</p>
                                                </div>
                                            </div>
                                            <div class="clearfix"></div>
                                        </article>
                                        <article class="col-sm-6 item" id="#">
                                            <div class="item_content">
                                                <i class="fas float-left"><img src="<?=$tpl?>img/icon-factory.png"  alt="icono fábrica"/> </i>
                                                <h5 class="h5">
                                                    Construcciones<br />Industriales
                                                </h5>
                                                <div class="item_introtext float-left">
                                                    <p>Contamos con amplios conocimientos en la ejecución de obras de diferentes
                                                        negocios e industrias, así como con la capacidad de superar todo tipo de desafíos.
                                                        Asimismo, para alcanzar las metas, creemos firmemente que es fundamental adentrarnos
                                                        en el quehacer del cliente y su funcionamiento.</p>
                                                    <p>Así, apostamos por que cada obra industrial opere conforme con el destino para el
                                                        que fue diseñada y reúna las condiciones para un óptimo funcionamiento productivo
                                                        en la brevedad posible.</p>
                                                </div>
                                            </div>
                                            <div class="clearfix"></div>
                                        </article>
                                        <article class="col-sm-6 item" id="#">
                                            <div class="item_content">
                                                <i class="fas float-left"><img src="<?=$tpl?>img/icon-building.png"  alt="icono edificio"/> </i>
                                                <h5 class="h5">
                                                    Construcciones<br />Civiles
                                                </h5>
                                                <div class="item_introtext float-left">
                                                    <p>Tenemos vasta experiencia en construcciones de edificios, establecimientos comerciales,
                                                        hoteles, clubes, urbanizaciones, residencias, centro de convenciones y puertos.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="clearfix"></div>
                                        </article>
                                        <article class="col-sm-6 item" id="#">
                                            <div class="item_content">
                                                <i class="fas float-left"><img src="<?=$tpl?>img/icon-rule.png"  alt="icono escuadra"/> </i>
                                                <h5 class="h5">
                                                    Servicios
                                                </h5>
                                                <div class="item_introtext float-left">
                                                    <p>Nuestro compromiso va más allá de la calidad, el cumplimiento de los precios y
                                                        el plazo de ejecución de los trabajos, ya que, en cada servicio que prestamos,
                                                        buscamos identificarnos con las necesidades de cada cliente, a través de una
                                                        comunicación fluida y una relación personalizada. </p>
                                                </div>
                                            </div>
                                            <div class="clearfix"></div>
                                        </article>
                                    </div>
                                </div>
                                <div class="row"></div>

                            </div>
                        </div>
                        <div class="col-xs-12 col-md-5" id="quehacemos" ></div>
                    </div>

            </section>

            <!-- valores-indicadores -->
            <section id="contador" class="container-fluid">
                <div class="container-fluid">
                    <div class="row align-items-start animated-numbers">
                        <div class="contenedor">
                            <div class="clmn text-center item">

                            </div>
                            <?php foreach($atributos as $key => $attr): ?>
                                <div class="clmn text-center item">
                                    <span id="item-<?=$attr->id?>" class='numscroller' data-number="<?=$attr->value?>"></span>
                                    <div class="desc">
                                        <?=$key?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            <div class="clmn text-center" id="seguimos">
                                <div class='numscroller'>
                                    Seguimos sumando logros
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- la-empresa -->
            <section id="empresa" class="container-fluid">
                <div class="container">
                    <h2 class="subtitle">Sobre la empresa</h2>
                    <h1 class="titulos">Capacidad de nuestro equipo</h1>
                    <p class="desc-section">
                        Garantizamos los recursos técnicos y humanos. La excelencia y el Know-How como respaldo<br />
                        para el desarrollo de diversos tipos de proyectos, incluyendo el emprendimiento de gran envergadura.
                    </p>
                    <div class="row align-items-start">
                        <div class="col-xl-4 col-md-4 col-sm-12">
                            <img src="<?=$tpl?>img/calidad.png" class="img-fluid sobre-empresa">
                        </div>
                        <div class="col-xl-4 col-md-4 col-sm-12">
                            <img src="<?=$tpl?>img/compromiso.png" class="img-fluid sobre-empresa">
                        </div>
                        <div class="col-xl-4 col-md-4 col-sm-12">
                            <img src="<?=$tpl?>img/experiencia.png" class="img-fluid sobre-empresa">
                        </div>
                    </div>
                </div>
            </section>

            <!-- proyectos -->
            <section id="proyectos" class="container-fluid">
                <div class="container">
                    <h2 class="subtitle">Nuestros Proyectos</h2>
                    <h1 class="titulos">Obras Recientes</h1>
                </div>
                <div class="row">
                    <div class="p-30 col-xl-4 col-md-4 col-sm-6 box-obras-recientes h-auto">
                        <span class="corner-b-l"></span>
                        <span class="corner-b-r"></span>
                    </div>
                    <div class="p-30 col-xl-4 col-md-4 col-sm-6 box-obras-recientes h-auto">
                        <span class="corner-b-l"></span>
                        <span class="corner-b-r"></span>
                    </div>
                    <div class="p-30 col-xl-4 col-md-4 col-sm-6 box-obras-recientes h-auto">
                        <span class="corner-b-l"></span>
                        <span class="corner-b-r"></span>
                    </div>
                    <?php
                    $col = 1;
                    foreach($galerias as $g): ?>
                    <div class="p-30 col-xl-4 col-md-4 col-sm-6 box-obras-recientes">
                        <a href="#" class="link-box-obras-recientes" style="background-image: url('<?=$g->img?>'); "></a>
                        <span class="corner-t-l"></span>
                        <span class="corner-t-r"></span>
                        <span class="corner-b-l"></span>
                        <span class="corner-b-r"></span>
                        <?php if($col == 3): ?>
                        <span class="corner-circle-r"><span class="circle-orange"></span></span>
                        <?php endif; ?>
                        <span class="corner-circle"><span class="circle-orange"></span></span>
                    </div>
                    <?php
                    if($col == 3):
                        $col = 1;
                    else:
                        $col++;
                    endif;
                    endforeach;
                    ?>
                    <div class="p-30 col-xl-4 col-md-4 col-sm-6 box-obras-recientes h-auto">
                        <span class="corner-circle"><span class="circle-orange"></span></span>
                        <span class="corner-t-l"></span>
                        <span class="corner-t-r"></span>
                    </div>
                    <div class="p-30 col-xl-4 col-md-4 col-sm-6 box-obras-recientes h-auto">
                        <span class="corner-circle"><span class="circle-orange"></span></span>
                        <span class="corner-t-l"></span>
                        <span class="corner-t-r"></span>
                    </div>
                    <div class="p-30 col-xl-4 col-md-4 col-sm-6 box-obras-recientes h-auto">
                        <span class="corner-circle"><span class="circle-orange"></span></span>
                        <span class="corner-circle-r"><span class="circle-orange"></span></span>
                        <span class="corner-t-l"></span>
                        <span class="corner-t-r"></span>
                    </div>
                </div>
                <div class="text-center">
                    <button onclick="window.location.href='./proyectos'">Ver todos los proyectos realizados</button>
                </div>
            </section>

            <!-- directorio -->
            <section id="founders" class="container-fluid">
                <div class="container">
                    <h2 class="subtitle">Grupo humano</h2>
                    <h1 class="titulos">¿Quiénes conforman nuestro equipo?</h1>
                    <p>
                        Gómez Abente esta compuesto por profesionales de primer nivel que aportan experiencia, talento y
                        trayectoria
                        bajo un compromiso con la excelencia.
                    </p>
                    <div class="row">
                        <div class="col-xl-3 col-md-3 col-sm-12 text-center sobre-founders text-center">
                            <img class="rounded-circle img-fluid" src="<?=$tpl?>img/1.jpg">
                            <h1 class="nombres">Ing. Santiago Gómez Grassi</h1>
                            <h2 class="cargo">Presidente</h2>
                        </div>
                        <div class="col-xl-3 col-md-3 col-sm-12 text-center sobre-founders">
                            <img class="rounded-circle img-fluid" src="<?=$tpl?>img/2.jpg">
                            <h1 class="nombres">Ing. Miguel Abente Brun</h1>
                            <h2 class="cargo">Director-Gerente</h2>
                        </div>
                        <div class="col-xl-3 col-md-3 col-sm-12 text-center sobre-founders">
                            <img class="rounded-circle img-fluid" src="<?=$tpl?>img/3.jpg">
                            <h1 class="nombres">Ing. Felipe Gómez Abente</h1>
                            <h2 class="cargo">Director</h2>
                        </div>
                        <div class="col-xl-3 col-md-3 col-sm-12 text-center sobre-founders">
                            <img class="rounded-circle img-fluid" src="<?=$tpl?>img/4.jpg">
                            <h1 class="nombres">Ing. Sebastián Gómez Abente</h1>
                            <h2 class="cargo">Director</h2>
                        </div>
                    </div>
                </div>
                <div class="text-center">
                    <button onclick="window.location.href='./grupo-humano'">Conocer al todo el equipo</button>
                </div>
            </section>

            <!-- contacto -->
            <section id="contacto" class="container-fluid mb-fix">
                <div style="display: flex">
                    <div class="col-5 map d-none d-xl-block" style="padding-right: 0; margin: 0 0 0 -14px;">
                        <div class="blend-map"></div>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3607.751782079092!2d-57.5676726849888!3d-25.278934083858147!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x945da61cc52a0145%3A0xda8c0f5a07877b30!2sGOMEZ+ABENTE+CONSTRUCCIONES!5e0!3m2!1sen!2spy!4v1565706923242!5m2!1sen!2spy"
                                frameborder="0" allowfullscreen></iframe>
                    </div>
                    <div class="col-5 col-12 col-xl-5 col-md-12 p-l-70 pd-100">
                        <div class="container">
                            <h2 class="subtitle">¿Quiere conocernos más?</h2>
                            <h1 class="titulos">Contáctenos</h1>
                            <div id="resultContacto">
                            <?php if($this->session->flashdata('tipo')): ?>
                                <?php if($this->session->flashdata('tipo') == 2): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert" style="width: 100%;">
                                    Gracias, <strong>Nombre</strong>. Su mensaje fue enviado con éxito. <strong>
                                        <a href="#" style="color: #155724">¿Enviar otro mensaje?</a></strong>.
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <?php else: ?>
                                <div class="alert alert-warning alert-dismissible fade show" role="alert" style="width: 100%;">
                                    <?=$this->session->flashdata('msg')?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <?php endif; ?>
                            <?php endif; ?>
                            </div>
                            <!-- mapa -->
                            <iframe class="iframe-responsive d-xl-none"
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3607.751782079092!2d-57.5676726849888!3d-25.278934083858147!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x945da61cc52a0145%3A0xda8c0f5a07877b30!2sGOMEZ+ABENTE+CONSTRUCCIONES!5e0!3m2!1sen!2spy!4v1565706923242!5m2!1sen!2spy"
                                    frameborder="0" allowfullscreen></iframe>
                            <!-- form -->
                            <form name="frmContacto"
                                  id="frmContacto"
                                  method="post"
                                  enctype="multipart/form-data"
                                  action="<?=base_url('enviar-consulta')?>" >
                                <div class="row">
                                    <div class="col-12 col-sm-6 form-group">
                                        <input type="text" class="form-control" placeholder="Nombre" id="nombre" name="nombre">
                                    </div>
                                    <div class="col-12 col-sm-6 form-group">
                                        <input type="text" class="form-control" placeholder="Teléfono" id="telefono" name="telefono">
                                    </div>
                                    <div class="col-12 form-group">
                                        <input type="text" class="form-control" placeholder="E-mail" id="email" name="email">
                                    </div>
                                    <div class="col-12 form-group">
                                        <textarea rows="6" type="text" class="form-control" placeholder="Mensaje" id="texto" name="texto"></textarea>
                                    </div>
                                    <div class="col-12 form-group">
                                        <button type="submit" class="btn btn-block btn-lg btn-enviar">Enviar Mensaje
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>

<?=$footer?>