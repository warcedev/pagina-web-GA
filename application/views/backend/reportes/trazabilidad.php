<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid">

    <!--<div class="page-title"> <h3 class="title m-t-20"><?/*=ucfirst($modulo)*/?></h3> </div>-->

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12 p-t-10">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#generar_reporte" data-toggle="tab" aria-expanded="true">
                        <span class="visible-xs"><i class="fa fa-table"></i></span>
                        <span class="hidden-xs"><?=ucfirst($header)?></span>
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
                                    <label class="col-md-2 control-label" for="tipo_trazabilidad">Tipo</label>
                                    <div class="col-md-4 p-t-5">
                                        <select id="tipo_trazabilidad" name="tipo_trazabilidad" class="form-control fw select2">
                                            <option value="">Seleccionar el tipo de objeto</option>
                                            <?php foreach($tUsrTrazabilidad as $key => $val): ?>
                                            <option value="<?=$key?>"><?=$val?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- cliente/paciente -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="uid">Seleccione Cliente / Paciente</label>
                                    <div class="col-md-4 p-t-5">
                                        <select id="uid" name="uid" class="form-control fw select2"></select>
                                    </div>
                                </div>

                                <div id="filtros-dinamicos">

                                </div>

                                <!-- acciones -->
                                <div class="form-group">
                                    <div class="col-lg-offset-2 col-lg-10">
                                        <input type="hidden" name="tipo" id="tipo" value="trazabilidad" />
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
