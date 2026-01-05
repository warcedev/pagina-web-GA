<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid">

    <!--<div class="page-title"><h3 class="title m-t-20"><?/*=ucfirst($modulo)*/?></h3></div>-->

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12 m-t-10">

            <!-- Article viewer -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <? $value = (set_value('titulo'))?set_value('titulo'):$data['titulo']; ?>
                    <h3 class="panel-title"><?=$value?></h3>
                </div>
                <div class="panel-body article">
                    <div class="media m-b-10 ">
                        <div class="media-body">
                            <? $desde = (set_value('activo_desde'))?set_value('activo_desde'):$data['activo_desde']; $ts_desde = strtotime($desde); ?>
                            <? $hasta = (set_value('activo_hasta'))?set_value('activo_hasta'):$data['activo_hasta']; $ts_hasta = strtotime($hasta); ?>
                            <span class="media-meta">Vigencia: <?=date('d/m/Y H:i:s',$ts_desde)." - ".date('d/m/Y H:i:s',$ts_hasta)?></span>
                            <div id="tags_tagsinput" class="tagsinput">
                                <?php foreach($tags as $tag): ?>
                                    <span class="tag"><span>&nbsp;<?=$tag->descripcion?>&nbsp;</span></span>
                                <?php endforeach; ?>
                                <div class="tags_clear"></div>
                            </div>
                        </div>
                    </div> <!-- media -->
                    <div class="article-content">
                        <? $value = (set_value('texto'))?set_value('texto'):$data['texto']; ?>
                        <?=$value?>
                    </div>

                    <hr/>

                    <!-- calendario -->
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">Calendario de <?=$modulo?></h3>
                        </div>
                        <div class="panel-body">
                            <div class="row m-b-30">
                                <!-- calendario -->
                                <div id='calendar' class="col-lg-12"></div>
                                <!-- /calendario -->
                            </div>
                        </div>
                    </div>
                    <!-- /calendario -->

                </div> <!-- panel-body -->
            </div> <!-- End panel -->
            <!-- End article viewer -->

        </div>

    </div>

</div>

<!-- Page Content Ends -->
<!-- ================== -->
