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

                        <!-- fecha-publicacion / departamento -->
                        <div class="form-group">
                            <label class="col-md-2 control-label">Fecha de publicación</label>
                            <div class="col-md-3">
                                <div class="input-group">
                                    <? $value = (set_value('fecha'))?set_value('fecha'):$data['fecha']; ?>
                                    <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" value="<?=formatoFecha($value)?>" id="fecha" name="fecha">
                                    <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                </div>
                            </div>
                            <label class="col-md-2 control-label" for="did">Departamento</label>
                            <div class="col-md-4 m-t-5">
                                <? $value = (set_value('did'))?set_value('did'):$data['did']; ?>
                                <select id="did" name="did" class="form-control fw">
                                    <?php foreach($dptos as $d): $selected= ($value == $d->id)?'selected="selected"':''; ?>
                                        <option value="<?=$d->id?>" <?=$selected?> ><?=$d->name?></option>
                                    <?php endforeach; ?>
                                </select>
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

                        <!-- tags -->
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="tags">Etiquetas</label>
                            <div class="col-md-10">
                                <select id="tags" name="tags[]" multiple class="form-control fw select2">
                                    <?php foreach($tags as $tag):  $selected = "selected"; ?>
                                        <option value="<?=$tag->id?>" <?=$selected?> ><?=$tag->descripcion?></option>
                                    <?php endforeach; ?>
                                </select>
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
                        
                        <!-- acciones -->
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
