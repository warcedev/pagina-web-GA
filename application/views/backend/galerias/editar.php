<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid">
    <div class="page-title">
        <h3 class="title m-t-20"><?=ucfirst($modulo)?></h3>
    </div>

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Editar <?=$modulo?></h3>
                </div>
                <div class="panel-body">
                    <form class="form-horizontal p-20 dropzone" role="form" enctype="multipart/form-data" method="post" action="<?=base_url().$base_modulo?>/editar/<?=$id?>">
                        
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="titulo">Titulo</label>
                            <div class="col-md-10">
                                <? $value = (set_value('titulo'))?set_value('titulo'):$data['titulo']; ?>
                                <input type="text" id="titulo" name="titulo" class="form-control" placeholder="Titulo" value="<?=$value?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="did">Departamento</label>
                            <div class="col-md-4 m-t-5">
                                <? $value = (set_value('did'))?set_value('did'):$data['did']; ?>
                                <select id="did" name="did" class="form-control fw">
                                    <?php foreach($dptos as $d): $selected= ($value == $d->id)?'selected="selected"':''; ?>
                                        <option value="<?=$d->id?>" <?=$selected?> ><?=$d->name?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <label class="col-md-2 control-label" for="tipos_galerias_id">Tipo de galería</label>
                            <div class="col-md-4 m-t-5">
                                <? $value = (set_value('tipos_galerias_id'))?set_value('tipos_galerias_id'):$data['tipos_galerias_id']; ?>
                                <select id="tipos_galerias_id" name="tipos_galerias_id" class="form-control fw">
                                    <?php foreach($tipos as $t): $selected= ($value == $t->id)?'selected="selected"':''; ?>
                                        <option value="<?=$t->id?>" <?=$selected?> ><?=ucfirst(strtolower($t->descripcion))?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-10 col-md-offset-2"><hr></div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="tags">Tipos de contenido</label>
                            <div class="col-md-3">
                                <input type="text" id="tags" name="tags" class="form-control fw" placeholder="buscar etiquetas...">
                            </div>
                        </div>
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
                        <div class="form-group">
                            <div class="col-md-10 col-md-offset-2"><hr></div>
                        </div>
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
                            <div class="col-md-10 col-md-offset-2"><hr></div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label">Imagen</label>
                            <?php
                              $meta = array2Object($data['meta']);
                              $lg = (isset($meta->big))?$meta->big:array2Object(unserialize(ART_IMG));
                              $sm = (isset($meta->thumb))?$meta->thumb:array2Object(unserialize(ART_THUMB));
                            ?>

                            <div class="col-md-4">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <span class="input-group-addon">Ancho</span>
                                            <input type="text" class="form-control " placeholder="px" id="lg_w" name="lg_w" value="<?=$lg->w?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <span class="input-group-addon">Alto</span>
                                            <input type="text" class="form-control " placeholder="px" id="lg_h" name="lg_h" value="<?=$lg->h?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <label class="col-md-2 control-label">Miniatura</label>
                            <div class="col-md-4">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <span class="input-group-addon">Ancho</span>
                                            <input type="text" class="form-control " placeholder="px" id="sm_w" name="sm_w" value="<?=$sm->w?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <span class="input-group-addon">Alto</span>
                                            <input type="text" class="form-control " placeholder="px" id="sm_h" name="sm_h" value="<?=$sm->h?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-10 col-md-offset-2"><hr></div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label">Descripción</label>
                            <div class="col-md-10">
                                <? $value = (set_value('descripcion'))?set_value('descripcion'):$data['descripcion']; ?>
                                <textarea class="summernote" name="descripcion" id="descripcion" ><?=$value?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label">Imágenes</label>
                            <div class="col-md-10 dropzone">
                                <input id="archivos" name="archivos[]" type="file" multiple class="file-loading">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-lg-offset-2 col-lg-10">
                                <input type="hidden" id="id" name="id" value="<?=$id?>" />
                                <button class="btn btn-inverse" type="submit">Guardar</button>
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
