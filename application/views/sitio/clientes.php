<?=$header?>
    <body id="page-top">
    <?=$menu?>
    <section id="internas" class="container-fluid pb-5">
        <div class="container-fluid on">
            <h1 class="titulos text-center">Clientes</h1>
            <div class="row">
                <div class="col-8 offset-2">
                    <p>
                        Nuestros clientes no sólo son el motivo por el cual nos constituimos como empresa, sino que son los que nos empujan a mejorar continuamente nuestros servicios, motivándonos a crecer y a fijarnos metas cada vez más altas.
                    </p>
                    <p>
                        La eficiencia, la capacidad y la honestidad que caracterizan a nuestra empresa se conjugan para ofrecer lo mejor a cada cliente a través de un trato personalizado, con el fin de superar ampliamente sus expectativas y dejarlo totalmente satisfecho. En Gómez Abente Construcciones, el resultado de nuestras obras nos enorgullecen, pero consideramos que nuestro mayor logro es cuando nuestros clientes vuelven a trabajar con nosotros.
                    </p>
                    <p style="margin-bottom: 60px; ">
                        Algunos de los clientes que han depositado su confianza en nosotros son:
                    </p>
                </div>
            </div>
            <div class="row marcas ">
                <div class="col-xs-12 col-9 no-float m-auto">
                    <div class="row">
                        <?php
                        foreach($clientes as $item):
                            if(count($item->galeria) > 0): $imagen = $item->galeria[0];
                                ?>
                                <div class="col-lg-3 col-md-3 col-sm-4">
                                    <img src="<?=media()."usuarios/".$imagen->src?>" class="img-fluid">
                                </div>
                            <?php
                            endif;
                        endforeach;
                        ?>
                    </div>
                </div>

            </div>
        </div>
    </section>
<?=$footer?>