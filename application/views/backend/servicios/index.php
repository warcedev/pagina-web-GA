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
                        <span class="hidden-xs">Formularios</span>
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
                                        <input type="text" id="titulo" name="titulo" class="form-control" placeholder="Titulo">
                                    </div>
                                </div>

                                <!-- desde (fecha / hora) -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label">Fecha Inicio</label>
                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" id="from" name="from">
                                            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                        </div>
                                    </div>
                                    <label class="col-md-2 control-label">Hora Inicio</label>
                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <div class="bootstrap-timepicker"><input type="text" class="form-control timepicker" placeholder="hh:mm" id="from-when" name="from-when"></div>
                                            <span class="input-group-addon"><i class="glyphicon glyphicon-time"></i></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- hasta (fecha / hora) -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label">Fecha Fin</label>
                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" id="to" name="to">
                                            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                        </div>
                                    </div>
                                    <label class="col-md-2 control-label">Hora Fin</label>
                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <div class="bootstrap-timepicker"><input type="text" class="form-control timepicker" placeholder="hh:mm" id="to-when" name="to-when"></div>
                                            <span class="input-group-addon"><i class="glyphicon glyphicon-time"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <!-- calendario -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="calendarios_id">Calendario</label>
                                    <div class="col-md-4 m-t-5">
                                        <select id="calendarios_id" name="calendarios_id" class="form-control fw">
                                            <opcion value="0">Sin calendario</opcion>
                                            <?php foreach($cals as $c): ?>
                                                <option value="<?=$c->id?>"><?=$c->titulo?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <!-- buscar-tag -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="tags">Tipo de contenido</label>
                                    <div class="col-md-3">
                                        <input type="text" id="tags" name="tags" class="form-control fw" placeholder="buscar etiquetas...">
                                    </div>
                                </div>

                                <!-- tags -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label">Etiquetas</label>
                                    <div class="col-md-4">
                                        <div class="field fw tagsinput" id="selected-tags" > </div>
                                    </div>
                                </div>

                                <!-- texto -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label">Texto</label>
                                    <div class="col-md-10">
                                        <textarea class="summernote" id="texto" name="texto"></textarea>
                                    </div>
                                </div>

                                <!-- archivos -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label">Galería artículos</label>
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
                                                <div id="campos-formulario" class="servicio-container"></div>
                                                <input type="hidden" name="fields" id="fields" value="" />
                                                <!-- /drop-target -->
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <!-- acciones -->
                                <div class="form-group">
                                    <div class="col-lg-offset-2 col-lg-10">
                                        <button class="btn btn-inverse" id="sendForm" type="button">Guardar</button>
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
