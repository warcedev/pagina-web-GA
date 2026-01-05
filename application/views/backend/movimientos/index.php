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
                        <span class="hidden-xs">Stock</span>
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
                            <h3 class="panel-title">Compras</h3>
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

                            <form class="form-horizontal p-20 dropzone" id="frmPedido" name="frmPedido" role="form" enctype="multipart/form-data" method="POST" action="<?=base_url().$base_modulo?>/nuevo">

                                <!-- ============ CABECERA ============ -->

                                <!-- paciente,institucion -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="pid">Tipo de Movimiento</label>
                                    <div class="col-md-4">
                                        <select id="tipos_movimientos_id" name="tipos_movimientos_id" class="form-control fw">
                                            <?php foreach($tipos_movimientos as $tipo): ?>
                                            <option value="<?=$tipo->id?>"><?=$tipo->descripcion?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <label class="col-md-2 control-label" for="depositos_id">Deposito Destino</label>
                                    <div class="col-md-4">
                                        <select id="depositos_id" name="depositos_id" class="form-control simple-select2 fw">
                                            <?php foreach($depositos as $d): ?>
                                            <option value="<?=$d->id?>"><?=$d->descripcion?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div id="formulario">
                                </div>    

                                <hr>

                                <!-- ============ DETALLE ============ -->

                                <!-- picker (producto) -->
                                <div class="form-group">
                                    <div class="col-md-3">
                                        <input type="text" id="picker" name="picker" class="form-control fw" placeholder="buscar producto...">
                                    </div>
                                </div>

                                <!-- tabla-detalle -->
                                <table class="table table-bordered table-striped" id="datatable-editable">
                                    <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Producto</th>
                                        <th>Medidas</th>
                                        <th>Cantidad</th>
                                        <th>Lotes</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>

                                

                                <!-- acciones -->
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <button class="btn btn-inverse" type="submit">Guardar</button>
                                        <button class="btn btn-default" type="button" id="btnCancel">Cancelar</button>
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
