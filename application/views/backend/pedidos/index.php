<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid">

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
                            <div class="row">
                                <div class="col-xs-12 col-sm-7">
                                    <div class="row">
                                        <div class="col-xs-4 col-sm-2">
                                            <a class="btn btn-primary fw m-b-10" id="btnPrint" href="javascript:;"><i class="fa fa-print"></i> Rotulos</a>
                                        </div>
                                        <div class="col-xs-4 col-sm-1">
                                            <a class="btn btn-default fw m-b-10" id="selectAll" href="javascript:;"><i class="fa fa-check-square"></i></a>
                                        </div>
                                        <div class="col-xs-4 col-sm-2">
                                            <div class="form-group">
                                                <select id="tamaño" class="form-control">
                                                    <option value="CHICO" data-tipo="CHICO">Chico</option>
                                                    <option value="GRANDE" data-tipo="GRANDE">Grande</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-3 col-sm-push-2">
                                    <div class="row">
                                        <div class="col-xs-7">
                                            <a class="btn btn-primary fw m-b-10 text-left" id="btnSeguimiento" href="javascript:;"><i class="fa fa-copy"></i> Seguimiento</a>
                                        </div>
                                        <div class="col-xs-5">
                                            <a class="btn btn-primary fw m-b-10 text-left" id="btnCopiar" href="javascript:;"><i class="fa fa-copy"></i> Copiar</a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <table id="tbl-data" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                <thead>
                                <tr>
                                    <?php foreach($cols as $col){ ?>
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
                            <div class="row">
                                <div class="col-xs-6 col-sm-6"><h3 class="panel-title p-t-10">Cargar <?=$modulo?></h3></div>
                                <div class="col-xs-6 col-sm-6 text-right">
                                    <button id="btnAddMedico" class="btn btn-inverse"><span class="fa fa-user-plus"></span> Médico</button>
                                    <button id="btnAddPaciente" class="btn btn-inverse"><span class="fa fa-user-plus"></span> Paciente</button>
                                    <button id="btnAddInstitucion" class="btn btn-inverse"><span class="fa fa-building"></span> Institución</button>
                                </div>
                            </div>
                        </div>
                        <div class="panel-body">
                            
                            <form class="form-horizontal dropzone" id="frmPedido" name="frmPedido" role="form" enctype="multipart/form-data" method="POST" action="<?=base_url().$base_modulo?>/nuevo">

                                <!-- nuevo-pedido -->
                                <div class="panel-group panel-group-joined panel-formulario" id="nuevo-pedido">

                                    <!-- ============ CABECERA ============ -->
                                    <div class="panel panel-inverse cabecera">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a id="btnPanelCabecera" data-toggle="collapse" data-parent="#nuevo-pedido" href="#collapseOne">Datos del pedido</a>
                                            </h4>
                                        </div>
                                        <div id="collapseOne" class="panel-collapse collapse in">
                                            <div class="panel-body">

                                                <!-- fecha_pedido,id-->
                                                <div class="form-group">
                                                    <label class="col-md-2 control-label" for="fecha_pedido">Fecha pedido</label>
                                                    <div class="col-md-4">
                                                        <input type="text" id="fecha_pedido" name="fecha_pedido" class="form-control datepicker" placeholder="dd/mm/aaaa" >
                                                    </div>

                                                    <label class="col-md-2 control-label" for="lote">Nro de Pedido</label>
                                                    <div class="col-md-4">
                                                        <input type="text" id="lote" name="lote" class="form-control" value="" placeholder="Nro de Lote" readonly>
                                                    </div>
                                                </div>

                                                <!-- paciente,institucion -->
                                                <div class="form-group">
                                                    <label class="col-md-2 control-label" for="pid">Paciente</label>
                                                    <div class="col-md-4">
                                                        <select id="pid" name="pid" class="select2-usuario fw" ></select>
                                                    </div>
                                                    <label class="col-md-2 control-label" for="iid">Institución</label>
                                                    <div class="col-md-4">
                                                        <select id="iid" name="iid" class="select2-usuario fw" ></select>
                                                    </div>
                                                </div>

                                                <!-- edad,sala,indicado_por -->
                                                <div class="form-group">
                                                    <label class="col-md-2 control-label" for="edad_paciente">Edad del paciente</label>
                                                    <div class="col-md-1">
                                                        <input type="text" id="edad_paciente" name="edad_paciente" class="form-control" placeholder="Edad" >
                                                    </div>
                                                    <label class="col-md-1 control-label" for="sala">Sala</label>
                                                    <div class="col-md-2">
                                                        <input type="text" id="sala" name="sala" class="form-control" placeholder="Nro de Sala" >
                                                    </div>
                                                    <label class="col-md-2 control-label" for="indicado_por">Formulación indicada por</label>
                                                    <div class="col-md-4">
                                                        <select id="indicado_por" name="indicado_por" class="select2-usuario fw" ></select>
                                                    </div>
                                                </div>

                                                <!-- peso_paciente, dx -->
                                                <div class="form-group">

                                                    <label class="col-md-2 control-label" for="peso_paciente">Peso paciente</label>
                                                    <div class="col-md-4">
                                                        <input type="text" id="peso_paciente" name="peso_paciente" class="form-control" placeholder="Kgr" >
                                                    </div>
                                                    <label class="col-md-2 control-label" for="diagnostico">Diagnóstico</label>
                                                    <div class="col-md-4">
                                                        <input type="text" id="diagnostico" name="diagnostico" class="form-control" placeholder="Diagnóstico del paciente" >
                                                    </div>

                                                </div>

                                                <!-- kcal, n, volumen,goteo -->
                                                <div class="form-group">
                                                    <label class="col-md-2 control-label" for="kcal_np_gr_n">Kcal. NP/gr. N</label>
                                                    <div class="col-md-2">
                                                        <input type="text" id="kcal_np_gr_n" name="kcal_np_gr_n" class="form-control" placeholder="" >
                                                    </div>
                                                    <label class="col-md-1 control-label" for="n">N</label>
                                                    <div class="col-md-1">
                                                        <input type="text" id="n" name="n" class="form-control" placeholder="gr." >
                                                    </div>
                                                    <label class="col-md-2 control-label p-t-5" for="volumen_total">
                                                        Volumen Total
                                                        <button type="button" class="btn btn-sm btn-inverse m-l-5" id="btnPresVolumenTotal" data-float="<?=DEFAULT_FLOAT?>" >
                                                            <i class="fa fa-gear"></i>
                                                        </button>
                                                    </label>
                                                    <div class="col-md-1">
                                                        <input type="text" id="volumen_total" name="volumen_total" class="form-control" placeholder="ml">
                                                    </div>

                                                    <label class="col-md-1 control-label p-t-5 p-l-5" for="goteo">
                                                        Goteo
                                                        <button type="button" class="btn btn-sm btn-inverse m-l-5" id="btnPresGoteo" data-float="<?=DEFAULT_FLOAT?>" >
                                                            <i class="fa fa-gear"></i>
                                                        </button>
                                                    </label>
                                                    <div class="col-md-2">
                                                        <input type="text" id="goteo" name="goteo" class="form-control" placeholder="mL/h">
                                                    </div>
                                                </div>

                                                <!-- vct,kcal_np,tipo_institucion,codigo_fnd -->
                                                <div class="form-group">
                                                    <label class="col-md-2 control-label" for="vct">VCT</label>
                                                    <div class="col-md-1">
                                                        <input type="text" id="vct" name="vct" class="form-control" placeholder="Kcal." >
                                                    </div>
                                                    <label class="col-md-1 control-label" for="kcal_np">Kcal NP</label>
                                                    <div class="col-md-2">
                                                        <input type="text" id="kcal_np" name="kcal_np" class="form-control" placeholder="" >
                                                    </div>
                                                    <label class="col-md-2 control-label" >Tipo Institución</label>
                                                    <div class="col-md-2 p-t-5">
                                                        <select name="tipo_institucion" id="tipo-institucion" class="select2" >
                                                            <?php $default = false; ?>
                                                            <?php foreach($tInstitucion as $key => $val): $selected = (!$default)?'selected="selected"':''; $default = true; ?>
                                                                <option value="<?=$key?>" <?=$selected?> ><?=$val?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <input type="text" class="form-control" id="codigo_fnd" name="codigo_fnd" placeholder="Código fundación"  />
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                    <!-- ============ DETALLE ============ -->
                                    <div class="panel panel-inverse detalle">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a id="btnPanelDetalle" data-toggle="collapse" data-parent="#nuevo-pedido" href="#collapseTwo" class="collapsed">Valores de la nutrición</a>
                                            </h4>
                                        </div>
                                        <div id="collapseTwo" class="panel-collapse collapse">
                                            <div class="panel-body">

                                                <!-- picker (producto) -->
                                                <div class="row m-b-10">

                                                    <div class="col-sm-3">
                                                        <div class="form-group m-0">
                                                            <input type="text" id="picker" name="picker" class="form-control fw" placeholder="buscar producto...">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-1">
                                                        <div class="form-group m-0">
                                                            <input type="text" id="fc" name="fc" class="form-control" placeholder="Factor de Ajuste" value="1">
                                                        </div>
                                                    </div>
                                                    <!-- PRODUCCION-ADELANTADA -->
                                                    <div class="col-sm-4">
                                                        <div class="row">
                                                            <div class="form-group m-0">
                                                                <div class="col-sm-2">
                                                                    <input type="checkbox" data-offstyle="info" data-onstyle="primary" id="prod_adelantada" name="prod_adelantada" value="S" />
                                                                </div>
                                                                <label class="col-sm-5 p-t-5" for="prod_adelantada">Producción adelantada</label>
                                                                <div class="col-sm-5 fecha adelantada_dias_off">
                                                                    <input type="text" id="prod_adelantada_fecha" name="prod_adelantada_fecha" class="form-control datepicker" >
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4 p-t-5 text-right">
                                                        <div class="form-group m-0 dias adelantada_dias_off">
                                                            <label class="cr-styled">
                                                                <input type="radio" name="prod_adelantada_dias" value="DO">
                                                                <i class="fa"></i> DO
                                                            </label>
                                                            <label class="cr-styled">
                                                                <input type="radio" name="prod_adelantada_dias" value="LU">
                                                                <i class="fa"></i> LU
                                                            </label>
                                                            <label class="cr-styled">
                                                                <input type="radio" name="prod_adelantada_dias" value="MA">
                                                                <i class="fa"></i> MA
                                                            </label>
                                                            <label class="cr-styled">
                                                                <input type="radio" name="prod_adelantada_dias" value="MI">
                                                                <i class="fa"></i> MI
                                                            </label>
                                                            <label class="cr-styled">
                                                                <input type="radio" name="prod_adelantada_dias" value="JU">
                                                                <i class="fa"></i> JU
                                                            </label>
                                                            <label class="cr-styled">
                                                                <input type="radio" name="prod_adelantada_dias" value="VI">
                                                                <i class="fa"></i> VI
                                                            </label>
                                                            <label class="cr-styled">
                                                                <input type="radio" name="prod_adelantada_dias" value="SA">
                                                                <i class="fa"></i> SA
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <!-- /PRODUCCION-ADELANTADA -->
                                                </div>

                                                <!-- tabla-detalle -->
                                                <table class="table table-bordered table-striped" id="datatable-editable">
                                                    <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Producto</th>
                                                        <th>Medida</th>
                                                        <th>Precio</th>
                                                        <th>Precio ml</th>
                                                        <th>Cantidad</th>
                                                        <th>Ajuste</th>
                                                        <th>Subtotal</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <? $total = 0; ?>
                                                    <? foreach($preloaded as $item): ?>
                                                        <?php
                                                        $classRow = '';
                                                        $precioMl = 0;
                                                        if($item->tipo == 1):
                                                            $classRow = 'descartables';
                                                            $precioMl = $item->precio;
                                                        else:
                                                            $precioMl = formatoMoneda(formatoNumeroDB($item->precio)/1000);
                                                        endif;
                                                        ?>
                                                        <tr data-tipo="<?=$item->tipo?>" class="<?=$classRow?>">
                                                            <td><?=$item->id?></td>
                                                            <td><?=$item->descripcion?></td>
                                                            <td><?=formatoDecimal(DEFAULT_QTTY)?></td>
                                                            <td><?=$item->precio?></td>
                                                            <td><?=$precioMl?></td>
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
                                                    </tr>
                                                    </tfoot>
                                                </table>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <!-- /nuevo-pedido -->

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
                                        <input type="text" id="costo_fijo" name="costo_fijo" class="form-control text-right" placeholder="Gs." value="<?=formatoMoneda(PED_COSTO_FIJO)?>">
                                    </div>
                                </div>

                                <!-- descuento -->
                                <div class="form-group">
                                    <label class="col-md-offset-7 col-md-2 control-label" for="descuento">Descuento</label>
                                    <div class="col-md-3">
                                        <input type="text" readonly id="descuento" name="descuento" class="form-control text-right" placeholder="Gs." value="<?=formatoMoneda(PED_COSTO_FIJO)?>">
                                    </div>
                                </div>

                                <!-- ganancia -->
                                <div class="form-group">
                                    <label class="col-md-offset-7 col-md-2 control-label" for="ganancia">Ganancia (%)</label>
                                    <div class="col-md-3">
                                        <input type="text" id="ganancia" name="ganancia" class="form-control text-right" placeholder="Ingrese el %" value="">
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
                                    <div class="col-md-1">
                                        <input type="checkbox" class="toggle" data-offstyle="info" data-onstyle="primary" id="aplica_iva5" name="aplica_iva5" value="S" />
                                    </div>
                                    <div class="col-md-2">
                                        <input type="text" readonly id="iva_5" name="iva_5" class="form-control text-right" placeholder="Gs." value="">
                                    </div>
                                </div>

                                <!-- iva_10 -->
                                <div class="form-group">
                                    <label class="col-md-offset-7 col-md-2 control-label" for="iva_10">IVA 10</label>
                                    <div class="col-md-1">
                                        <input type="checkbox" class="toggle" data-offstyle="info" data-onstyle="primary" id="aplica_iva10" name="aplica_iva10" value="S" />
                                    </div>
                                    <div class="col-md-2">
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
                                        <input type="hidden" name="cantidad_total" id="cantidad_total" value="0" />
                                        <input type="hidden" name="volumen_total_real" id="volumen_total_real" value="0" />
                                        <input type="hidden" name="goteo_real" id="goteo_real" value="0" />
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
