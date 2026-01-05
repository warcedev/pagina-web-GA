<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid">

    <!--<div class="page-title"><h3 class="title m-t-20"><?/*=ucfirst($modulo)*/?></h3></div>-->

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12 m-t-10">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#datos" data-toggle="tab" aria-expanded="true">
                        <span class="visible-xs"><i class="fa fa-table"></i></span>
                        <span class="hidden-xs"><?=ucfirst($modulo)?></span>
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
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="titulo">Titulo</label>
                                    <div class="col-md-10">
                                        <input type="text" id="titulo" name="titulo" class="form-control" placeholder="Titulo">
                                    </div>
                                </div>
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
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="tags">Tipo de contenido</label>
                                    <div class="col-md-3">
                                        <input type="text" id="tags" name="tags" class="form-control fw" placeholder="buscar etiquetas...">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-2 control-label">Etiquetas</label>
                                    <div class="col-md-4">
                                        <div class="field fw tagsinput" id="selected-tags" > </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-2 control-label">Texto</label>
                                    <div class="col-md-10">
                                        <textarea class="summernote" id="texto" name="texto"></textarea>
                                    </div>
                                </div>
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
