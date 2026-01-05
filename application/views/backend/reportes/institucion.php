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
                        <span class="hidden-xs">Pacientes por Institución</span>
                    </a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane active" id="generar_reporte">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">Generar reporte</h3>
                        </div>
                        <div class="panel-body">

                            <form class="form-horizontal p-20 dropzone" id="frmExportar" role="form" enctype="multipart/form-data" method="POST" action="<?=base_url().$base_modulo?>/exportar">

                                <!-- desde (fecha) -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="from">Fecha Desde</label>
                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" id="from" name="from">
                                            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- hasta (fecha / hora) -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="to">Fecha Hasta</label>
                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" id="to" name="to">
                                            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- institucion -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="iid">Institución</label>
                                    <div class="col-md-4">
                                        <select id="iid" name="iid" class="form-control select2 fw">
                                            <?php foreach($instituciones as $d): ?>
                                                <option value="<?=$d->id?>" data-tipo="<?=$d->tipo?>"><?=$d->nombre?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- acciones -->
                                <div class="form-group">
                                    <div class="col-lg-offset-2 col-lg-10">
                                        <input type="hidden" name="tipo" id="tipo" value="institucion" />
                                        <button class="btn btn-inverse" type="submit">Generar reporte</button>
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
