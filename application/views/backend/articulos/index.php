<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid">

    <!--<div class="page-title"> <h3 class="title m-t-20"><?/*=ucfirst($modulo)*/?></h3> </div>-->

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12 m-t-10">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#datos" data-toggle="tab" aria-expanded="true">
                        <span class="visible-xs"><i class="fa fa-table"></i></span>
                        <span class="hidden-xs">Artículos</span>
                    </a>
                </li>
                <li class="">
                    <a href="#nuevo" data-toggle="tab" aria-expanded="false">
                        <span class="visible-xs"><i class="fa fa-newspaper-o"></i></span>
                        <span class="hidden-xs">Nuevo</span>
                    </a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane active" id="datos">
                    <!-- grilla-datos -->
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">Listado de <?=$modulo?></h3>
                        </div>
                        <div class="panel-body">
                            <table id="tbl-data" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                <thead>
                                <tr>
                                    <? foreach($cols as $col){ ?>
                                        <th><?=ucfirst($col)?></th>
                                    <? } ?>
                                </tr>
                                </thead>
                            </table>

                        </div>
                    </div>
                    <!-- /grilla-datos -->
                </div>
                <div class="tab-pane" id="nuevo">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">Cargar <?=$modulo?></h3>
                        </div>
                        <div class="panel-body">
                            
                            <form class="form-horizontal p-20 dropzone" role="form" enctype="multipart/form-data" method="POST" action="<?=base_url().$base_modulo?>/nuevo">

                                <!-- titulo -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="titulo">Titulo</label>
                                    <div class="col-md-10">
                                        <? $value = ($formdata)?$formdata['titulo']:''; ?>
                                        <input type="text" id="titulo" name="titulo" class="form-control" placeholder="Titulo" value="<?=$value?>">
                                    </div>
                                </div>

                                <!-- fecha  -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label">Fecha de publicación</label>
                                    <div class="col-md-4">
                                        <div class="input-group">
                                            <? $value = ($formdata)?$formdata['fecha']:''; ?>
                                            <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" value="<?=$value?>" id="fecha" name="fecha">
                                            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- desde (fecha / hora) -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label">Fecha Inicio</label>
                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <? $value = ($formdata)?$formdata['from']:''; ?>
                                            <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" value="<?=$value?>" id="from" name="from">
                                            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                        </div>
                                    </div>
                                    <label class="col-md-2 control-label">Hora Inicio</label>
                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <? $value = ($formdata)?$formdata['from-when']:''; ?>
                                            <div class="bootstrap-timepicker"><input type="text" class="form-control timepicker" value="<?=$value?>" placeholder="hh:mm" id="from-when" name="from-when"></div>
                                            <span class="input-group-addon"><i class="glyphicon glyphicon-time"></i></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- hasta (fecha / hora) -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label">Fecha Fin</label>
                                    <div class="col-md-3">
                                        <div class="input-group">
                                             <? $value = ($formdata)?$formdata['to']:''; ?>
                                            <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" value="<?=$value?>" id="to" name="to">
                                            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                        </div>
                                    </div>
                                    <label class="col-md-2 control-label">Hora Fin</label>
                                    <div class="col-md-3">
                                        <div class="input-group">
                                             <? $value = ($formdata)?$formdata['to-when']:''; ?>
                                            <div class="bootstrap-timepicker"><input type="text" class="form-control timepicker" value="<?=$value?>" placeholder="hh:mm" id="to-when" name="to-when"></div>
                                            <span class="input-group-addon"><i class="glyphicon glyphicon-time"></i></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- tags -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="tags">Etiquetas</label>
                                    <div class="col-md-10">
                                        <select id="tags" name="tags[]" multiple class="form-control fw select2"></select>
                                    </div>
                                </div>
                                
                                <!-- texto -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label">Texto</label>
                                    <div class="col-md-10">
                                         <? $value = ($formdata)?$formdata['texto']:''; ?>
                                        <textarea class="summernote" id="texto" name="texto"><?=$value?></textarea>
                                    </div>
                                </div>

                                <!-- archivos -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label">Galería artículos</label>
                                    <div class="col-md-10 dropzone">
                                        <input id="archivos" name="archivos[]" type="file" multiple class="file-loading">
                                    </div>
                                </div>

                                <!-- acciones -->
                                <div class="form-group">
                                    <div class="col-lg-offset-2 col-lg-10">
                                        <button class="btn btn-inverse" type="submit">Guardar</button>
                                        <button class="btn btn-default" type="reset">Cancelar</button>
                                    </div>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Page Content Ends -->
<!-- ================== -->
