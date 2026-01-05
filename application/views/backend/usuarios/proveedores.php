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
                                <!-- nombre, email -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="nombre">Denominación</label>
                                    <div class="col-md-4">
                                        <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Nombre de la empresa / proveedor">
                                    </div>
                                    <label class="col-md-2 control-label" for="email">Email</label>
                                    <div class="col-md-4">
                                        <input type="text" id="email" name="email" class="form-control" placeholder="Email">
                                    </div>
                                </div>

                                <!-- ruc, ciudad -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="ruc">RUC</label>
                                    <div class="col-md-4">
                                        <input type="text" id="ruc" name="ruc" class="form-control" placeholder="RUC">
                                    </div>
                                    <label class="col-md-2 control-label" for="ciudades_id">Ciudad</label>
                                    <div class="col-md-4">
                                        <select id="ciudades_id" name="ciudades_id" class="form-control fw select2">
                                            <option value="">Seleccionar ciudad</option>
                                            <?php foreach($ciudades as $d): ?>
                                                <option value="<?=$d->id?>"><?=$d->name?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- direccion -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="direccion">Dirección</label>
                                    <div class="col-md-10">
                                        <input type="text" id="direccion" name="direccion" class="form-control" placeholder="Dirección del proveedor">
                                    </div>
                                </div>

                                <!-- telefono, celular -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="telefono">Teléfono 1</label>
                                    <div class="col-md-4">
                                        <input type="text" id="telefono" name="telefono" class="form-control" placeholder="Teléfono #1">
                                    </div>
                                    <label class="col-md-2 control-label" for="telefono_1">Teléfono 2</label>
                                    <div class="col-md-4">
                                        <input type="text" id="telefono_1" name="telefono_1" class="form-control" placeholder="Teléfono #2">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="telefono_2">Teléfono 3</label>
                                    <div class="col-md-4">
                                        <input type="text" id="telefono_2" name="telefono_2" class="form-control" placeholder="Teléfono #3">
                                    </div>
                                    <label class="col-md-2 control-label" for="movil">Celular</label>
                                    <div class="col-md-4">
                                        <input type="text" id="movil" name="movil" class="form-control" placeholder="Celular">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-2 control-label">Archivos</label>
                                    <div class="col-md-10 dropzone">
                                        <input id="archivos" name="archivos[]" type="file" class="file-loading">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-lg-offset-2 col-lg-10">
                                        <button class="btn btn-inverse" type="submit">Guardar</button>
                                        <button class="btn btn-default" type="reset">Cancelar</button>
                                        <input type="hidden" name="tipos_usuarios_id" id="tipos_usuarios_id" value="<?=$tipos_usuarios_id?>" />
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
