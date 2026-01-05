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
                        <span class="hidden-xs">Pedidos</span>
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
                            <a class="btn btn-primary m-b-10" id="btnPrint" href="javascript:;">Imprimir Facturas</a> 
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
                            
                            <form class="form-horizontal p-20 dropzone" id="frmVenta" name="frmVenta" role="form" enctype="multipart/form-data" method="POST" action="<?=base_url().$base_modulo?>/nuevo">

                                <!-- ============ CABECERA ============ -->

                                <!-- cliente -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="clientPicker">Cliente</label>
                                    <div class="col-md-1">
                                        <input type="text" readonly id="cid" name="cid" class="form-control fw" placeholder="Código">
                                    </div>
                                    <div class="col-md-9">
                                        <input type="text" id="clientPicker" name="clientPicker" class="form-control fw" placeholder="buscar cliente...">
                                    </div>
                                </div>
                                <!-- cliente -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="tipo_comprobante">Condición de venta</label>
                                    <div class="col-md-2">
                                        <select class="form-control" name="tipo_comprobante" id="tipo_comprobante">
                                            <option>Seleccionar valor</option>
                                            <option value="FCR">Venta crédito</option>
                                            <option value="FCO">Venta contado</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <select class="form-control" name="serie_comprobante" id="serie_comprobante">
                                            <option>--- SERIE ---</option>
                                        </select>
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
                                        <th>Medida</th>
                                        <th>Cantidad</th>
                                        <th>IVA 5</th>
                                        <th>IVA 10</th>
                                        <th>Tipo Imp.</th>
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

                                <!-- iva_5 -->
                                <div class="form-group">
                                    <label class="col-md-offset-7 col-md-2 control-label" for="iva_5">IVA 5</label>
                                    <div class="col-md-3">
                                        <input type="text" readonly id="iva_5" name="iva_5" class="form-control text-right" placeholder="Gs." value="">
                                    </div>
                                </div>

                                <!-- iva_10 -->
                                <div class="form-group">
                                    <label class="col-md-offset-7 col-md-2 control-label" for="iva_10">IVA 10</label>
                                    <div class="col-md-3">
                                        <input type="text" readonly id="iva_10" name="iva_10" class="form-control text-right" placeholder="Gs." value="">
                                    </div>
                                </div>

                                <!-- total -->
                                <div class="form-group">
                                    <label class="col-md-offset-7 col-md-2 control-label" for="total">Total</label>
                                    <div class="col-md-3">
                                        <input type="text" id="total" name="total" class="form-control text-right" placeholder="Gs." value="">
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
