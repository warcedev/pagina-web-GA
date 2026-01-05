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
                                    <label class="col-md-2 control-label" for="pid">Proveedor</label>
                                    <div class="col-md-4">
                                        <select id="proveedor_id" name="proveedor_id" class="form-control simple-select2 fw">
                                            <?php foreach($proveedores as $d): ?>
                                                <option value="<?=$d->id?>"><?=$d->nombre?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <label class="col-md-2 control-label" for="iid">Deposito</label>
                                    <div class="col-md-4">
                                        <select id="depositos_id" name="depositos_id" class="form-control simple-select2 fw">
                                            <?php foreach($depositos as $d): ?>
                                                <option value="<?=$d->id?>"><?=$d->descripcion?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- tipo_comprobante,serie_comprobante,nro_comprobante -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="tipo_comprobante">Comprobante</label>
                                    <div class="col-md-3">
                                        <select name="tipo_comprobante" id="tipo_comprobante" class="form-control simple-select2 fw">
                                            <option value="">Seleccione el tipo de comprobante</option>
                                            <?php foreach($tipos_comprobantes as $key => $value): ?>
                                            <option value="<?=$key?>"><?=$value?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="text" id="serie_comprobante" name="serie_comprobante" class="form-control" placeholder="Serie del comprobante">
                                    </div>
                                    <div class="col-md-5">
                                        <input type="text" id="nro_comprobante" name="nro_comprobante" class="form-control" placeholder="Numero de comprobante">
                                    </div>
                                </div>

                                <!-- fecha_comprobante -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="fecha_comprobante">Fecha de Comprobante</label>
                                    <div class="col-md-3">
                                        <input type="text" id="fecha_comprobante" name="fecha_comprobante" class="form-control datepicker" placeholder="dd/mm/yyy">
                                    </div>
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
                                        <th>Precio</th>
                                        <th>Cantidad</th>
                                        <th>Cant. Comprobante</th>
                                        <th>Medida</th>
                                        <th>Lote</th>
                                        <th>Vencimiento</th>
                                        <th>Subtotal</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                    <tr>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                    </tfoot>
                                </table>

                                <!-- total -->
                                <div class="form-group">
                                    <label class="col-md-offset-6 col-md-2 control-label" for="total">Total</label>
                                    <div class="col-md-4">
                                        <input type="text" id="total" name="total" class="form-control" placeholder="0" value="">
                                    </div>
                                </div>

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
