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
                        <span class="hidden-xs">Resumen de producción para facturación</span>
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

                                <!-- tipo-reporte -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="tipo-reporte">Tipo</label>
                                    <div class="col-md-4 p-t-5">
                                        <select id="tipo-reporte" name="tipo-reporte" class="form-control fw select2">
                                            <?php foreach($tProdFacturacion as $key => $val): ?>
                                            <option value="<?=$key?>"><?=$val?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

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

                                <!-- hasta (fecha) -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="to">Fecha Hasta</label>
                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" id="to" name="to">
                                            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                        </div>
                                    </div>
                                </div>


                                <div id="filtros-dinamicos">

                                </div>

                                <!-- acciones -->
                                <div class="form-group">
                                    <div class="col-lg-offset-2 col-lg-10">
                                        <input type="hidden" name="tipo" id="tipo" value="produccion-facturacion" />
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
