<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid form-carga-form-solicitud">

    <!--<div class="page-title"><h3 class="title m-t-20"><?/*=ucfirst($modulo)*/?></h3></div>-->

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12 m-t-10">

            <?php $j = array(); foreach ($sdata as $value) { $j[] = $value; } ?>
            <? $value = (set_value('titulo')) ? set_value('titulo') : $data['titulo']; ?>

            <form class="form-horizontal dropzone" role="form" enctype="multipart/form-data" method="post" action="<?= base_url() . $base_modulo ?>/guardarSeguimiento/<?= $id ?>">
                <ul class="nav nav-tabs">
                    <li class="active">
                        <a href="#datos" data-toggle="tab" aria-expanded="true">
                            <span class="visible-xs"><i class="fa fa-table"></i></span>
                            <span class="hidden-xs"><?=$value?></span>
                        </a>
                    </li>
                    <li class="">
                        <a href="#seguimiento" data-toggle="tab" aria-expanded="false">
                            <span class="visible-xs"><i class="fa fa-newspaper-o"></i></span>
                            <span class="hidden-xs">Seguimiento de solicitud</span>
                        </a>
                    </li>
                </ul>

                <div class="tab-content">

                    <div class="tab-pane active" id="datos">

                        <!-- Form viewer -->
                        <div class="media m-b-10 ">
                            <div class="media-body">
                                <? $ts = strtotime($data['activo_desde']); $desde = date('d/m/Y', $ts); ?>
                                <? $ts = strtotime($data['activo_hasta']); $hasta = date('d/m/Y', $ts); ?>
                                <span class="media-meta">Vigencia del servicio: <?= $desde ?> - <?= $hasta ?></span>
                                <div id="tags_tagsinput" class="tagsinput">
                                    <?php foreach ($tags as $tag): ?>
                                        <span class="tag"><span>&nbsp;<?= $tag->descripcion ?>&nbsp;</span></span>
                                    <?php endforeach; ?>
                                    <div class="tags_clear"></div>
                                </div>
                            </div>
                        </div> <!-- media -->
                        <div class="article-content">
                            <? $value = (set_value('texto')) ? set_value('texto') : $data['texto']; ?>
                        </div>

                        <div class="servicio-container m-b-10">
                            <div class="alert alert-info"><?= $value ?></div>
                            <?php foreach ($campos as $key => $campo): ?>
                                <? $remplazo = $campo->nombre . '" value = "' . $j[$key] . '"' ?>
                                <? $campo->meta = str_replace('</textarea>', $j[$key] . '</textarea>', $campo->meta) ?>
                                <div class="form-group" id="field-<?= $campo->nombre ?>"><?= str_replace('_fieldName_', $remplazo, $campo->meta) ?></div>
                            <?php endforeach; ?>
                        </div>

                    </div><!-- DATOS-SOLICITUD -->
                    <div class="tab-pane" id="seguimiento">

                        <div class="timeline-2">
                            <?php foreach($seguimiento as $item): $ts = strtotime($item->fecha_reg); ?>
                            <div class="time-item">
                                <div class="item-info">
                                    <div class="text-muted"><?=formatoFecha($item->fecha_reg)?></div>
                                    <div class="tag-estados"><?=tagEstado($item->tag)?></div>
                                    <div class="text-muted"><?=$item->texto?></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- estado -->
                        <div class="form-group">
                            <label class="col-sm-12">Estado</label>
                            <div class="col-sm-12">
                                <? $value = (set_value('id_estados'))?set_value('id_estados'):$solicitud['id_estados']; ?>
                                <select id="id_estados_nuevo" name="id_estados_nuevo" class="form-control fw">
                                    <?php foreach($estados as $d): $selected= ($value == $d->id)?'selected="selected"':''; ?>
                                        <option value="<?=$d->id?>" <?=$selected?> ><?=$d->descripcion?></option>
                                    <?php endforeach; ?>
                                </select>
                                <input type="hidden" name="id_estados_actual" id="id_estados_actual" value="<?=$value?>" />
                            </div>
                        </div>

                        <!-- texto -->
                        <div class="form-group">
                            <label class="col-sm-12">Comentarios</label>
                            <div class="col-sm-12">
                                <textarea class="summernote" id="texto" name="texto"></textarea>
                            </div>
                        </div>

                    </div><!-- SEGUIMIENTO -->

                    <!-- acciones -->
                    <div class="form-group m-t-20">
                        <div class="col-lg-12">
                            <input type="hidden" id="id" name="id" value="<?=$id?>" />
                            <input type="hidden" id="sid" name="sid" value="<?=$data['id']?>" />
                            <input type="hidden" id="uid" name="uid" value="<?=$this->session->userdata('uid')?>" />
                            <input type="hidden" id="fuid" name="fuid" value="<?=$solicitud['uid']?>" />
                            <button class="btn btn-inverse" id="sendForm" type="submit">Guardar</button>
                            <a class="btn btn-default" href="<?=base_url().$base_modulo?>">Cancelar</a>
                        </div>
                    </div>

                </div>
            </form>

        </div>

    </div>

</div>

<!-- Page Content Ends -->
<!-- ================== -->
