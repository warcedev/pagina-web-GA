<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid">
    <div class="page-title"> <h3 class="title m-t-20"><?=ucfirst($modulo)?></h3> </div>

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#generar_reporte" data-toggle="tab" aria-expanded="true">
                        <span class="visible-xs"><i class="fa fa-table"></i></span>
                        <span class="hidden-xs">Generar Reporte</span>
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
                <div class="tab-pane active" id="generar_reporte">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">Generar reporte de pacientes</h3>
                        </div>
                        <div class="panel-body">

                            <form class="form-horizontal p-20 dropzone" role="form" enctype="multipart/form-data" method="POST" action="<?=base_url().$base_modulo?>/exportar/pacientes">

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

                                <!-- acciones -->
                                <div class="form-group">
                                    <div class="col-lg-offset-2 col-lg-10">
                                        <a href="<?=base_url()?>cms/reportes/exportar/pacientes" class="btn btn-inverse">Generar reporte</a>
                                        <button class="btn btn-inverse" id="sendForm" type="button">Generar reporte</button>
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
