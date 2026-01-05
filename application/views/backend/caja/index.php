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
                            <a class="btn btn-primary m-b-10" id="btnPrint" href="javascript:;">Imprimir Rotulos</a> 
                            <select id="tamaño">
                                <option value="CHICO" data-tipo="CHICO">Chico</option>
                                <option value="GRANDE" data-tipo="GRANDE">Grande</option>

                            </select>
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
                                    <label class="col-md-2 control-label" for="pid">Paciente</label>
                                    <div class="col-md-4">
                                        <select id="pid" name="pid" class="form-control fw">
                                            <?php foreach($pacientes as $d): ?>
                                                <option value="<?=$d->id?>" data-tipo="<?=$d->tipo_persona?>"><?=$d->nombre?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <label class="col-md-2 control-label" for="iid">Institución</label>
                                    <div class="col-md-4">
                                        <select id="iid" name="iid" class="form-control fw">
                                            <?php foreach($instituciones as $d): ?>
                                                <option value="<?=$d->id?>" data-tipo="<?=$d->tipo?>"><?=$d->nombre?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- sala,indicado_por -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="sala">Sala</label>
                                    <div class="col-md-4">
                                        <input type="text" id="sala" name="sala" class="form-control" placeholder="Indique la sala del paciente">
                                    </div>
                                    <label class="col-md-2 control-label" for="indicado_por">Formulación indicada por</label>
                                    <div class="col-md-4">
                                        <input type="text" id="indicado_por" name="indicado_por" class="form-control" placeholder="Nombre completo">
                                    </div>
                                </div>

                                <!-- volumen_total,goteo -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="volumen_total">Volumen Total</label>
                                    <div class="col-md-4">
                                        <input type="text" id="volumen_total" name="volumen_total" class="form-control" placeholder="ml">
                                    </div>
                                    <label class="col-md-2 control-label" for="goteo">Goteo</label>
                                    <div class="col-md-4">
                                        <input type="text" id="goteo" name="goteo" class="form-control" placeholder="mL/h">
                                    </div>
                                </div>

                                <!-- vct,kcal_np -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="n">N</label>
                                    <div class="col-md-4">
                                        <input type="text" id="n" name="n" class="form-control" placeholder="gr.">
                                    </div>
                                    <label class="col-md-2 control-label" for="kcal_np_gr_n">Kcal. NP/gr. N</label>
                                    <div class="col-md-4">
                                        <input type="text" id="kcal_np_gr_n" name="kcal_np_gr_n" class="form-control" placeholder="">
                                    </div>
                                </div>

                                <!-- n,kcal_np_gr_n -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="vct">VCT</label>
                                    <div class="col-md-4">
                                        <input type="text" id="vct" name="vct" class="form-control" placeholder="Kcal.">
                                    </div>
                                    <label class="col-md-2 control-label" for="kcal_np">Kcal NP</label>
                                    <div class="col-md-4">
                                        <input type="text" id="kcal_np" name="kcal_np" class="form-control" placeholder="">
                                    </div>
                                </div>
                                 <div class="form-group">
                                    <label class="col-md-2 control-label" for="fundacion">Precio fundacion</label>
                                    <div class="col-md-4">
                                        <input type="checkbox" id="fundacion" name="fundacion" class="form-control" placeholder="">
                                    </div>
                                </div>

                                <hr>

                                <!-- ============ DETALLE ============ -->

                                <!-- picker (producto) -->
                                <div class="form-group">
                                    <div class="col-md-3">
                                        <input type="text" id="picker" name="picker" class="form-control fw" placeholder="buscar producto...">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" id="fc" name="fc" class="form-control" placeholder="Factor de Ajuste">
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
                                        <th>Ajuste</th>
                                        <th>Subtotal</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <? $total = 0; ?>
                                    <? foreach($preloaded as $item): ?>
                                        <tr>
                                            <td><?=$item->id?></td>
                                            <td><?=$item->descripcion?></td>
                                            <td><?=$item->precio?></td>
                                            <td><?=formatoDecimal(DEFAULT_QTTY)?></td>
                                            <td><?=formatoDecimal(DEFAULT_QTTY)?></td>
                                            <td><?=formatoMoneda(DEFAULT_SUBTTL)?></td>
                                            <td class="actions">
                                                <a href="#" class="hidden on-editing save-row"><i class="fa fa-save"></i></a>
                                                <a href="#" class="hidden on-editing cancel-row"><i class="fa fa-times"></i></a>
                                                <a href="#" class="on-default edit-row"><i class="fa fa-pencil"></i></a>
                                                <a href="#" class="on-default remove-row"><i class="fa fa-trash-o"></i></a>
                                            </td>
                                        </tr>
                                        <? $total+=0; ?>
                                    <? endforeach; ?>
                                    </tbody>
                                </table>

                                <!-- subtotal -->
                                <div class="form-group">
                                    <label class="col-md-offset-7 col-md-2 control-label" for="subtotal">Subtotal (Insumos)</label>
                                    <div class="col-md-3">
                                        <input type="text" readonly id="subtotal" name="subtotal" class="form-control text-right" placeholder="Gs." value="">
                                    </div>
                                </div>

                                <!-- costo_fijo -->
                                <div class="form-group">
                                    <label class="col-md-offset-7 col-md-2 control-label" for="costo_fijo">Costo Fijo</label>
                                    <div class="col-md-3">
                                        <input type="text" id="costo_fijo" name="costo_fijo" class="form-control text-right" placeholder="Gs." value="">
                                    </div>
                                </div>

                                <!-- descuento -->
                                <div class="form-group">
                                    <label class="col-md-offset-7 col-md-2 control-label" for="descuento">Descuento</label>
                                    <div class="col-md-3">
                                        <input type="text" readonly id="descuento" name="descuento" class="form-control text-right" placeholder="Gs." value="">
                                    </div>
                                </div>

                                <!-- ganancia -->
                                <div class="form-group">
                                    <label class="col-md-offset-7 col-md-2 control-label" for="ganancia">Ganancia</label>
                                    <div class="col-md-3">
                                        <input type="text" id="ganancia" name="ganancia" class="form-control text-right" placeholder="Gs." value="">
                                    </div>
                                </div>

                                <!-- pago_doctor -->
                                <div class="form-group">
                                    <label class="col-md-offset-7 col-md-2 control-label" for="pago_doctor">Pago Dr</label>
                                    <div class="col-md-3">
                                        <input type="text" id="pago_doctor" name="pago_doctor" class="form-control text-right" placeholder="Gs." value="">
                                    </div>
                                </div>

                                <!-- iva_5 -->
                                <div class="form-group">
                                    <label class="col-md-offset-7 col-md-2 control-label" for="iva_5">IVA 5</label>
                                    <div class="col-md-1 p-t-10">
                                        <input type="checkbox" data-offstyle="info" data-onstyle="primary" id="aplica_iva5" name="aplica_iva5" value="S" />
                                    </div>
                                    <div class="col-md-2">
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
