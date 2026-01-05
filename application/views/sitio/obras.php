<?=$header?>
    <body id="page-top">
    <?=$menu?>
    <div class="wrapper mt-4">
        <!--body content start-->
        <section class="body-content page-content">
            <div class="text-center">
                <ul class="portfolio-filter">
                    <li class="active"><a href="#" data-filter="*"> Todas las obras</a> </li>
                    <?php foreach($tags as $tag): $strTag = strtolower($tag->slug); ?>
                        <li><a href="#" data-filter=".<?=$strTag?>"><?=$tag->slug?></a> </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="portfolio portfolio-masonry c-4 gutter">
                <?php foreach($galerias as $tag => $items): ?>
                    <?php foreach($items as $obra): ?>
                    <div class="portfolio-item <?=strtolower($tag)?> ">
                        <div class="thumb">
                            <img src="<?=$obra->img?>" alt="">
                            <div class="portfolio-hover">
                                <div class="portfolio-description">
                                    <h4><a href="<?=base_url("sitio/obra/$obra->id")?>"title="<?=$obra->titulo?>">Ver</a></h4>
                                    <p><a href="<?=base_url("sitio/obra/$obra->id")?>"><?=$obra->titulo?></a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
<?=$footer?>