<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid">

    <!--<div class="page-title"><h3 class="title m-t-20"><?/*=ucfirst($modulo)*/?></h3></div>-->

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12 m-t-10">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Editar <?=$modulo?></h3>
                </div>
                <div class="panel-body">
                    <form class="form-horizontal p-20 dropzone" role="form" enctype="multipart/form-data" method="post" action="<?=base_url().$base_modulo?>/editar/<?=$id?>">

                        <div class="form-group">
                            <label class="col-md-2 control-label" for="title">Titulo</label>
                            <div class="col-md-10">
                                <? $value = (set_value('title'))?set_value('title'):$data['title']; ?>
                                <input type="text" id="title" name="title" class="form-control" placeholder="Titulo" value="<?=$value?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="calendarios_id">Departamento</label>
                            <div class="col-md-4 m-t-5">
                                <? $value = (set_value('calendarios_id'))?set_value('calendarios_id'):$data['calendarios_id']; ?>
                                <select id="calendarios_id" name="calendarios_id" class="form-control fw">
                                    <?php foreach($cals as $d): $selected= ($value == $d->id)?'selected="selected"':''; ?>
                                        <option value="<?=$d->id?>" <?=$selected?> ><?=$d->titulo?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-10 col-md-offset-2"><hr></div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label">Fecha Inicio</label>
                            <div class="col-md-3">
                                <div class="input-group">
                                    <? $ts = (set_value('start'))?set_value('start'):$data['start']; $ts = $ts/1000; ?>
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
                                    <? $ts = (set_value('end'))?set_value('end'):$data['end']; $ts = $ts/1000; ?>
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
                            <label class="col-md-2 control-label">Detalles del evento</label>
                            <div class="col-md-10">
                                <? $value = (set_value('body'))?set_value('body'):$data['body']; ?>
                                <textarea class="summernote" id="body" name="body"><?=$value?></textarea>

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