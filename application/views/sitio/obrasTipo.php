<?=$header?>
    <body id="page-top">
    <?=$menu?>
    <div class="container-fluid" id="clientes">
        <div class="container">
            <div class="col-xl-8 col-lg-8 col-md-12 m-auto">
                <div class="legends-internas text-center">
                    <h1>Ofrecemos<span> herramientas de vanguardia y los recursos necesarios para que cada proyecto supere toda expectativa de calidad.</span></h1>
                </div>
            </div>
        </div>
    </div>
    <section id="internas" class="container-fluid">
        <div class="container on">
            <h1 class="titulos text-center"><?=$tipo?></h1>
            <div class="grid" id="boxes">
                <?php foreach($obras as $obra):
                    $data = $obra['art'];
                    $galeria = array2Object($obra['gal']);
                    $imgPath = $media."articulos/thumbs/".$galeria[0]->src; ?>
                <div class="box post type-photo small masonry-brick">
                    <div class="post-content clearfix">
                        <div class="photo-wrap">
                            <img src="<?=$imgPath?>" class="photo" />
                        </div>
                        <div class="caption clearfix rte">
                            <h4><?=$data->titulo?></h4>
                            <?=$data->texto?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?=$footer?>