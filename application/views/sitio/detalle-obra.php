<?=$header?>
    <body id="page-top">
    <?=$menu?>
    <div class="wrapper mt-5">
    <!--body content start-->
    <section class="body-content">

        <div class="container">
            <div class="row m-b-2">

                <div class="col-9">
                    <div class="heading-title-side-border text-left">
                        <h4 class="text-uppercase"><?=$obra->titulo?></h4>
                        <div class="title-border-container">
                            <div class="title-border"></div>
                        </div>
                    </div>
                    <div>
                        <?=clearFont($obra->texto)?>
                    </div>
                    <ul class="portfolio-meta m-bot-30">
                        <li><span> Cliente </span> <?=$obra->cliente?></li>
                        <li><span> Proyectista </span> <?=$obra->proyectista?></li>
                        <li><span> Ubicación </span> <?=$obra->ubicacion?></li>
                        <li><span> Área </span> <?=$obra->area?></li>
                    </ul>
                    <div>
                        <?php foreach($obra->tags as $tag): ?>
                        <a href="#" class="btn btn-small btn-rounded btn-dark-solid  "> <?=$tag?> </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="col-3">
                    <div class="portfolio portfolio-masonry c-1 gutter">
                        <div class="portfolio-item <?=implode(' ',$obra->tags)?> ">
                            <div class="thumb">
                                <div class="portfolio-slider">
                                    <ul class="slides">
                                    <?php foreach($obra->galeria as $item): ?>
                                        <li><a href="<?=media()?>articulos/<?=$item->src?>" title="<?=$obra->titulo?>"><img src="<?=media()?>articulos/<?=$item->src?>" alt=""></a></li>
                                    <?php endforeach; ?>
                                    </ul>
                                </div>
                                <div class="portfolio-hover">
                                    <div class="portfolio-description">
                                        <h4><a href="<?=media()?>articulos/<?=$item->src?>" title="<?=$obra->titulo?>">Ver</a></h4>
                                        <p><a href="#"><?=implode(' ',$obra->tags)?></a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</div>

<?=$footer?>