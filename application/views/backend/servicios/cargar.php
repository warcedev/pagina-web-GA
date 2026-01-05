<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid form-carga-form-solicitud">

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
                            <? $ts = strtotime($data['activo_desde']); $desde = date('d/m/Y',$ts); ?>
                            <? $ts = strtotime($data['activo_hasta']); $hasta = date('d/m/Y',$ts);?>

                            <span class="media-meta">Vigencia del servicio: <?=$desde?> - <?=$hasta?></span>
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
                    </div>

                    <form class="form-horizontal dropzone" role="form" enctype="multipart/form-data" method="post" action="<?= base_url() . $base_modulo ?>/guardar/<?= $id ?>">
                        <div class="servicio-container m-b-10">

                            <div class="alert alert-info"><?=$value?></div>
                            <?php foreach ($campos as $key => $campo): ?>
                                <?php //var_dump($campo); ?>
                                <div class="form-group" id="field-<?=$campo->nombre?>"><?=str_replace('_fieldName_',$campo->nombre,$campo->meta) ?></div>
                            <?php endforeach; ?>

                        </div>
                        <input type="hidden" name="sid" value="<?=$id?>" />

                        <!-- acciones -->
                        <div class="form-group m-t-20">
                            <div class="col-lg-12">
                                <input type="hidden" id="sid" name="sid" value="<?=$id?>" />
                                <input type="hidden" id="uid" name="uid" value="<?=$this->session->userdata('uid')?>" />
                                <button class="btn btn-inverse" id="sendForm" type="submit">Guardar</button>
                                <a class="btn btn-default" href="<?=base_url().$base_modulo?>">Cancelar</a>
                            </div>

                        </div>

                    </form>
                    <?php //echo renderGallery($archivos,"Galería del artículo",$modulo,false); ?>

                </div> <!-- panel-body -->
            </div> <!-- End panel -->
            <!-- End article viewer -->

        </div>

    </div>

</div>

<!-- Page Content Ends -->
<!-- ================== -->
