<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid">

    <!--<div class="page-title"> <h3 class="title m-t-20"><?/*=ucfirst($modulo)*/?></h3> </div>-->

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12 m-t-10">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Editar <?=$modulo?></h3>
                </div>
                <div class="panel-body">
                    <form class="form-horizontal p-20 dropzone" role="form" enctype="multipart/form-data" method="post" action="<?=base_url().$base_modulo?>/editar/<?=$id?>">
                        
                        <!-- titulo -->
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="titulo">Titulo</label>
                            <div class="col-md-10">
                                <? $value = (set_value('titulo'))?set_value('titulo'):$data['titulo']; ?>
                                <input type="text" id="titulo" name="titulo" class="form-control" placeholder="Titulo" value="<?=$value?>">
                            </div>
                        </div>

                        <!-- desde (fecha / hora) -->
                        <div class="form-group">
                            <label class="col-md-2 control-label">Fecha Inicio</label>
                            <div class="col-md-3">
                                <div class="input-group">
                                    <? $ts = strtotime($data['activo_desde']); ?>
                                    <? $value = date('d/m/Y',$ts)?>
                                    <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" id="from" name="from" value="<?=$value?>">
                                    <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                </div>
                            </div>
                            <label class="col-md-2 control-label">Hora Inicio</label>
                            <div class="col-md-3">
                                <div class="input-group">
                                    <? $value = ($ts > 0)?date('H:i',$ts):''; ?>
                                    <div class="bootstrap-timepicker"><input type="text" class="form-control timepicker" placeholder="hh:mm" id="from-when" name="from-when" value="<?=$value?>"></div>
                                    <span class="input-group-addon"><i class="glyphicon glyphicon-time"></i></span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- hasta (fecha / hora) -->
                        <div class="form-group">
                            <label class="col-md-2 control-label">Fecha Fin</label>
                            <div class="col-md-3">
                                <div class="input-group">
                                    <? $ts = strtotime($data['activo_hasta']); ?>
                                    <? $value = date('d/m/Y',$ts)?>
                                    <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" id="to" name="to" value="<?=$value?>">
                                    <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                </div>
                            </div>
                            <label class="col-md-2 control-label">Hora Fin</label>
                            <div class="col-md-3">
                                <div class="input-group">
                                    <? $value = ($ts > 0)?date('H:i',$ts):''; ?>
                                    <div class="bootstrap-timepicker"><input type="text" class="form-control timepicker" placeholder="hh:mm" id="to-when" name="to-when" value="<?=$value?>"></div>
                                    <span class="input-group-addon"><i class="glyphicon glyphicon-time"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="calendarios_id">Calendario</label>
                            <div class="col-md-4 m-t-5">
                                <? $value = (set_value('calendarios_id'))?set_value('calendarios_id'):$cid; ?>
                                <select id="calendarios_id" name="calendarios_id" class="form-control fw">
                                    <opcion value="0">Sin calendario</opcion>
                                    <?php foreach($cals as $d): $selected= ($value == $d->id)?'selected="selected"':''; ?>
                                        <option value="<?=$d->id?>" <?=$selected?> ><?=$d->titulo?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <!-- buscar-tag -->
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="tags">Tipos de contenido</label>
                            <div class="col-md-3">
                                <input type="text" id="tags" name="tags" class="form-control fw" placeholder="buscar etiquetas...">
                            </div>
                        </div>
                        
                        <!-- tags -->
                        <div class="form-group">
                            <label class="col-md-2 control-label">Etiquetas</label>
                            <div class="col-md-4">
                                <div class="field fw tagsinput" id="selected-tags" >
                                <? foreach($tags as $tag): ?>
                                    <span class="tag" data-id="2">
                                        <span><?=$tag->descripcion?></span><a href="javascript:;" class="close" title="Eliminar tag">x</a><input type="hidden" name="tag[]" id="tag_<?=$tag->id?>" value="<?=$tag->id?>">
                                    </span>
                                <? endforeach; ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- texto -->
                        <div class="form-group">
                            <label class="col-md-2 control-label">Texto</label>
                            <div class="col-md-10">
                                <? $value = (set_value('texto'))?set_value('texto'):$data['texto']; ?>
                                <textarea class="summernote" name="texto" id="texto" ><?=$value?></textarea>
                            </div>
                        </div>
                        
                        <!-- archivos -->
                        <div class="form-group">
                            <label class="col-md-2 control-label">Galería artículo</label>
                            <div class="col-md-10 dropzone">
                                <input id="archivos" name="archivos[]" type="file" multiple class="file-loading">
                            </div>
                        </div>

                        <!-- campos -->
                        <div class="form-group">
                            <div class="col-lg-2">
                                <div class="panel panel-color panel-inverse">
                                    <div class="panel-heading">
                                        <h3 class="panel-title"> Tipos de campos</h3>
                                    </div>
                                    <div class="panel-body">
                                        <div id="campos" class="campos-container">
                                            <?php foreach ($tipos_campo as $tc): ?>
                                                <?=sprintf($tc->codigo,$tc->id)?>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-lg-10">
                                <div class="panel panel-color panel-inverse">
                                    <div class="panel-heading">
                                        <h3 class="panel-title"> Diseñador de formulario de servicio</h3>
                                    </div>
                                    <div class="panel-body">
                                        <!-- drop-target -->
                                        <div id="campos-formulario" class="servicio-container">
                                            <?php $idx = 0; ?>
                                            <?php foreach($campos as $campo): ?>
                                                <div class="form-group" data-field-type="<?=$campo->tipos_campos_id?>" data-name="<?=$campo->nombre?>" data-index="" id="field-<?=$idx?>"><?=$campo->meta?></div>
                                            <?php $idx++; endforeach; ?>

                                        </div>
                                        <input type="hidden" name="fields" id="fields" value="" />
                                        <!-- /drop-target -->
                                    </div>
                                </div>
                            </div>

                        </div>
                        
                        <!-- acciones -->
                        <div class="form-group">
                            <div class="col-lg-offset-2 col-lg-10">
                                <input type="hidden" id="id" name="id" value="<?=$id?>" />
                                <button class="btn btn-inverse" id="sendForm" type="button">Guardar</button>
                                <a class="btn btn-default" href="<?=base_url().$base_modulo?>">Cancelar</a>
                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>

</div>

<!-- Page Content Ends -->
<!-- ================== -->
