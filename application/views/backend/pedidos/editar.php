<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid">

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12 m-t-10">

            <form class="form-horizontal dropzone" id="frmPedido" name="frmPedido" role="form" enctype="multipart/form-data" method="post" action="<?=base_url().$base_modulo?>/editar/<?=$id?>">

            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#datos" data-toggle="tab" aria-expanded="true">
                        <span class="visible-xs"><i class="fa fa-table"></i></span>
                        <span class="hidden-xs">Editar <?=$modulo?></span>
                    </a>
                </li>
                <li class="">
                    <a href="#seguimiento" data-toggle="tab" aria-expanded="false">
                        <span class="visible-xs"><i class="fa fa-newspaper-o"></i></span>
                        <span class="hidden-xs">Seguimiento</span>
                    </a>
                </li>
            </ul>

            <div class="tab-content">

                <div class="tab-pane active" id="datos">

                    <!-- nuevo-pedido -->
                    <div class="panel-group panel-group-joined panel-formulario" id="editar-pedido">

                        <!-- ============ CABECERA ============ -->
                        <div class="panel panel-inverse cabecera">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                    <a id="btnPanelCabecera" data-toggle="collapse" data-parent="#editar-pedido" href="#collapseOne">Datos del pedido</a>
                                </h4>
                            </div>
                            <div id="collapseOne" class="panel-collapse collapse in">
                                <div class="panel-body">

                                    <!-- fecha,id -->
                                    <div class="form-group">
                                        <label class="col-md-2 control-label" for="id">Nro de Pedido</label>
                                        <div class="col-md-4">
                                            <? $value = (set_value('lote'))?set_value('lote'):$cabecera['lote']; ?>
                                            <input type="text" id="lote" name="lote" class="form-control" value="<?=$value?>" readonly>
                                        </div>
                                        <label class="col-md-2 control-label" for="fecha_pedido">Fecha pedido</label>
                                        <div class="col-md-4">
                                            <? $value = (set_value('fecha_pedido'))?set_value('fecha_pedido'):$cabecera['fecha_pedido']; ?>
                                            <input type="text" id="fecha_pedido" name="fecha_pedido" class="form-control datepicker" placeholder="dd/mm/aaaa" value="<?=formatoFecha($value)?>" >
                                        </div>
                                    </div>

                                    <!-- paciente,institucion -->
                                    <div class="form-group">
                                        <label class="col-md-2 control-label" for="pid">Paciente</label>
                                        <div class="col-md-4">
                                            <? $value = (set_value('pid'))?set_value('pid'):$cabecera['pid']; ?>
                                            <select id="pid" name="pid" class="form-control fw select2" >
                                                <option value="<?=$def_paciente->id?>" data-tipo="0" data-edad="0" <?=($d->id == $value)?'selected="selected"':'';?> ><?=$def_paciente->desc?></option>
                                                <?php foreach($pacientes as $d): $selected = ($d->id == $value)?'selected="selected"':''; ?>
                                                    <option value="<?=$d->id?>" data-tipo="<?=$d->tipo_persona?>" data-edad="<?=$d->edad?>" <?=$selected?>><?=$d->nombre?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <label class="col-md-2 control-label" for="iid">Institución</label>
                                        <div class="col-md-4">
                                            <? $value = (set_value('iid'))?set_value('iid'):$cabecera['iid']; ?>
                                            <select id="iid" name="iid" class="form-control fw select2" >
                                                <?php foreach($instituciones as $d): $selected = ($d->id == $value)?'selected="selected"':''; ?>
                                                    <option value="<?=$d->id?>" <?=$selected?> data-tipo="<?=$d->tipo?>"><?=$d->nombre?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- sala,indicado_por -->
                                    <div class="form-group">
                                        <label class="col-md-2 control-label" for="edad_paciente">Edad del paciente</label>
                                        <div class="col-md-2">
                                            <input type="text" id="edad_paciente" name="edad_paciente" class="form-control" placeholder="Edad" value="<?=$paciente->edad?>" >
                                        </div>
                                        <label class="col-md-1 control-label" for="sala">Sala</label>
                                        <div class="col-md-1">
                                            <? $value = (set_value('sala'))?set_value('sala'):$cabecera['sala']; ?>
                                            <input type="text" id="sala" name="sala" class="form-control" placeholder="Indique la sala del paciente" value="<?=$value?>" >
                                        </div>
                                        <label class="col-md-2 control-label" for="indicado_por">Formulación indicada por</label>
                                        <div class="col-md-4">
                                            <? $value = (set_value('indicado_por'))?set_value('indicado_por'):$cabecera['indicado_por']; ?>
                                            <select id="indicado_por" name="indicado_por" class="select2-usuario fw" >
                                                <option value="<?=$value?>" selected="selected"><?=$value?></option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- volumen_total,goteo -->
                                    <div class="form-group">
                                        <label class="col-md-2 control-label" for="peso_paciente">Peso paciente</label>
                                        <div class="col-md-4">
                                            <? $value = (set_value('peso_paciente'))?set_value('peso_paciente'):$cabecera['peso_paciente']; ?>
                                            <input type="text" id="peso_paciente" name="peso_paciente" class="form-control" placeholder="Kgr" value="<?=formatoDecimal($value)?>" >
                                        </div>
                                        <label class="col-md-2 control-label" for="diagnostico">Diagnóstico</label>
                                        <div class="col-md-4">
                                            <? $value = (set_value('diagnostico'))?set_value('diagnostico'):$cabecera['diagnostico']; ?>
                                            <input type="text" id="diagnostico" name="diagnostico" class="form-control" placeholder="Diagnóstico del paciente" value="<?=$value?>" >
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <? $value = (set_value('kcal_np_gr_n'))?set_value('kcal_np_gr_n'):$cabecera['kcal_np_gr_n']; ?>
                                        <label class="col-md-2 control-label" for="kcal_np_gr_n">Kcal. NP/gr. N</label>
                                        <div class="col-md-2">
                                            <input type="text" id="kcal_np_gr_n" name="kcal_np_gr_n" class="form-control" placeholder="" value="<?=formatoDecimal($value)?>" >
                                        </div>
                                        <? $value = (set_value('n'))?set_value('n'):$cabecera['n']; ?>
                                        <label class="col-md-1 control-label" for="n">N</label>
                                        <div class="col-md-1">
                                            <input type="text" id="n" name="n" class="form-control" placeholder="gr." value="<?=formatoDecimal($value)?>" >
                                        </div>
                                        <label class="col-md-2 control-label p-t-5" for="volumen_total">
                                            Volumen Total
                                            <button type="button" class="btn btn-sm btn-inverse m-l-5" id="btnPresVolumenTotal" data-float="<?=DEFAULT_FLOAT?>" >
                                                <i class="fa fa-gear"></i>
                                            </button>
                                        </label>
                                        <div class="col-md-1">
                                            <? $value = (set_value('volumen_total'))?set_value('volumen_total'):$cabecera['volumen_total']; ?>
                                            <input type="text" id="volumen_total" name="volumen_total" class="form-control" placeholder="ml" value="<?=formatoDecimal($value)?>">
                                        </div>
                                        <label class="col-md-1 control-label p-t-5 p-l-5" for="goteo">
                                            Goteo
                                            <button type="button" class="btn btn-sm btn-inverse m-l-5" id="btnPresGoteo" data-float="<?=DEFAULT_FLOAT?>" >
                                                <i class="fa fa-gear"></i>
                                            </button>
                                        </label>
                                        <div class="col-md-2">
                                            <? $value = (set_value('goteo'))?set_value('goteo'):$cabecera['goteo']; ?>
                                            <input type="text" id="goteo" name="goteo" class="form-control" placeholder="mL/h" value="<?=formatoDecimal($value)?>">
                                        </div>
                                    </div>

                                    <!-- n,kcal_np_gr_n -->
                                    <div class="form-group">
                                        <? $value = (set_value('vct'))?set_value('vct'):$cabecera['vct']; ?>
                                        <label class="col-md-2 control-label" for="vct">VCT</label>
                                        <div class="col-md-1">
                                            <input type="text" id="vct" name="vct" class="form-control" placeholder="Kcal." value="<?=$value?>" >
                                        </div>
                                        <? $value = (set_value('kcal_np'))?set_value('kcal_np'):$cabecera['kcal_np']; ?>
                                        <label class="col-md-1 control-label" for="kcal_np">Kcal NP</label>
                                        <div class="col-md-2">
                                            <input type="text" id="kcal_np" name="kcal_np" class="form-control" placeholder="" value="<?=$value?>" >
                                        </div>
                                        <label class="col-md-2 control-label">Tipo Institución</label>
                                        <div class="col-md-2">
                                            <? $value = (set_value('tipo_institucion'))?set_value('tipo_institucion'):$cabecera['tipo_institucion']; ?>
                                            <select name="tipo_institucion" id="tipo-institucion" class="select2" >
                                                <?php foreach($tInstitucion as $key => $val): $selected = ($key === $value)?'selected="selected"':'' ?>
                                                    <option value="<?=$key?>" <?=$selected?>><?=$val?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <? $value = (set_value('codigo_fnd'))?set_value('codigo_fnd'):$cabecera['codigo_fnd']; ?>
                                            <input type="text" class="form-control" id="codigo_fnd" name="codigo_fnd" placeholder="Código fundación" value="<?=$value?>" >
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- ============ DETALLE ============ -->
                        <div class="panel panel-inverse detalle">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                    <a id="btnPanelDetalle" data-toggle="collapse" data-parent="#editar-pedido" href="#collapseTwo" class="collapsed">Valores de la nutrición</a>
                                </h4>
                            </div>
                            <div id="collapseTwo" class="panel-collapse collapse">
                                <div class="panel-body">

                                    <!-- picker (producto) -->
                                    <div class="form-group">
                                        <div class="col-md-3">
                                            <input type="text" id="picker" name="picker" class="form-control fw" placeholder="buscar producto...">
                                        </div>
                                        <div class="col-md-3">
                                            <? $value = (set_value('fc'))?set_value('fc'):$cabecera['fc']; ?>
                                            <input type="text" id="fc" name="fc" class="form-control" placeholder="Factor de Ajuste" value="<?=$value?>">
                                        </div>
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
                                        <? foreach($detalle as $item): ?>
                                            <?php
                                            $classRow = '';
                                            $precioMl = 0;
                                            if($item->tipo == 1):
                                                $classRow = 'descartables';
                                                $precioMl = $item->precio;
                                            else:
                                                $precioMl = formatoMoneda($item->precio/$item->medida->factor);
                                            endif;
                                            ?>
                                            <tr data-tipo="<?=$item->tipo?>" class="<?=$classRow?>">
                                                <td><?=$item->pid?></td>
                                                <td><?=$item->descripcion?></td>
                                                <?php if($item->medida->id > 0): ?>
                                                    <td class="sMedida" data-selected="<?=$item->medida->id?>" data-factor="<?=$item->medida->factor?>"><?=$item->medida->descripcion?></td>
                                                <?php else: ?>
                                                    <td><?=$item->medida->descripcion?></td>
                                                <?php endif; ?>
                                                <td><?=formatoMoneda($item->precio)?></td>
                                                <td><?=$precioMl?></td>
                                                <td><?=formatoDecimal($item->cantidad)?></td>
                                                <td><?=formatoDecimal($item->cantidad_medida)?></td>
                                                <td><?=formatoMoneda($item->subtotal)?></td>
                                                <td class="actions">
                                                    <a href="#" class="hidden on-editing save-row"><i class="fa fa-save"></i></a>
                                                    <a href="#" class="hidden on-editing cancel-row"><i class="fa fa-times"></i></a>
                                                    <a href="#" class="on-default edit-row"><i class="fa fa-pencil"></i></a>
                                                    <a href="#" class="on-default remove-row"><i class="fa fa-trash-o"></i></a>
                                                </td>
                                            </tr>
                                            <? $total+=$item->subtotal; ?>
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

                    <!-- subtotal -->
                    <div class="form-group">
                        <label class="col-md-offset-7 col-md-2 control-label" for="subtotal">Subtotal (Insumos)</label>
                        <div class="col-md-3">
                            <? $value = (set_value('subtotal'))?set_value('subtotal'):$cabecera['subtotal']; ?>
                            <input type="text" readonly id="subtotal" name="subtotal" class="form-control text-right" placeholder="Gs." value="<?=formatoMoneda($value)?>">
                        </div>
                    </div>

                    <!-- costo_fijo -->
                    <div class="form-group">
                        <label class="col-md-offset-7 col-md-2 control-label" for="costo_fijo">Costo Fijo</label>
                        <div class="col-md-3">
                            <? $value = (set_value('costo_fijo'))?set_value('costo_fijo'):$cabecera['costo_fijo']; ?>
                            <input type="text" id="costo_fijo" name="costo_fijo" class="form-control text-right" placeholder="Gs." value="<?=formatoMoneda($value)?>">
                        </div>
                    </div>

                    <!-- descuento -->
                    <div class="form-group">
                        <label class="col-md-offset-7 col-md-2 control-label" for="descuento">Descuento</label>
                        <div class="col-md-3">
                            <? $value = (set_value('descuento'))?set_value('descuento'):$cabecera['descuento']; ?>
                            <input type="text" readonly id="descuento" name="descuento" class="form-control text-right" placeholder="Gs." value="<?=formatoMoneda($value)?>">
                        </div>
                    </div>

                    <!-- ganancia -->
                    <div class="form-group">
                        <label class="col-md-offset-7 col-md-2 control-label" for="ganancia">Ganancia (%)</label>
                        <div class="col-md-3">
                            <? $value = (set_value('ganancia'))?set_value('ganancia'):$cabecera['ganancia']; ?>
                            <input type="text" id="ganancia" name="ganancia" class="form-control text-right" placeholder="Ingrese el %" value="<?=formatoMoneda($value)?>">
                        </div>
                    </div>

                    <!-- pago_doctor -->
                    <div class="form-group">
                        <label class="col-md-offset-7 col-md-2 control-label" for="pago_doctor">Pago Dr</label>
                        <div class="col-md-3">
                            <? $value = (set_value('pago_doctor'))?set_value('pago_doctor'):$cabecera['pago_doctor']; ?>
                            <input type="text" id="pago_doctor" name="pago_doctor" class="form-control text-right" placeholder="Gs." value="<?=formatoMoneda($value)?>">
                        </div>
                    </div>

                    <!-- iva_5 -->
                    <div class="form-group">
                        <label class="col-md-offset-7 col-md-2 control-label" for="iva_5">IVA 5</label>
                        <div class="col-md-1">
                            <? $value = (set_value('aplica_iva5'))?set_value('aplica_iva5'):$cabecera['aplica_iva5']; ?>
                            <input type="checkbox" class="toggle" data-offstyle="info" data-onstyle="primary" id="aplica_iva5" name="aplica_iva5" value="S" <?=($value == 'S')?'checked':''?> />
                        </div>
                        <div class="col-md-2">
                            <? $value = (set_value('iva_5'))?set_value('iva_5'):$cabecera['iva_5']; ?>
                            <input type="text" readonly id="iva_5" name="iva_5" class="form-control text-right" placeholder="Gs." value="<?=formatoMoneda($value)?>">
                        </div>
                    </div>

                    <!-- iva_10 -->
                    <div class="form-group">
                        <label class="col-md-offset-7 col-md-2 control-label" for="iva_10">IVA 10</label>
                        <div class="col-md-1">
                            <? $value = (set_value('aplica_iva10'))?set_value('aplica_iva10'):$cabecera['aplica_iva10']; ?>
                            <input type="checkbox" class="toggle" data-offstyle="info" data-onstyle="primary" id="aplica_iva10" name="aplica_iva10" value="S" <?=($value == 'S')?'checked':''?> />
                        </div>
                        <div class="col-md-2">
                            <? $value = (set_value('iva_10'))?set_value('iva_10'):$cabecera['iva_10']; ?>
                            <input type="text" readonly id="iva_10" name="iva_10" class="form-control text-right" placeholder="Gs." value="<?=formatoMoneda($value)?>">
                        </div>
                    </div>

                    <!-- total -->
                    <div class="form-group">
                        <label class="col-md-offset-7 col-md-2 control-label" for="total">Total</label>
                        <div class="col-md-3">
                            <? $value = (set_value('total'))?set_value('total'):$cabecera['total']; ?>
                            <input type="text" id="total" name="total" class="form-control text-right" placeholder="Gs." value="<?=formatoMoneda($value)?>">
                        </div>
                    </div>

                </div>
                <div class="tab-pane" id="seguimiento">

                    <!-- seguimiento -->
                    <div class="timeline-2">
                        <?php foreach($seguimiento as $item): $ts = strtotime($item->fecha_reg); ?>
                            <div class="time-item">
                                <div class="item-info">
                                    <div class="text-muted"><?=formatoFecha($item->fecha_reg)?></div>
                                    <div class="tag-estados"><?=tagEstado($item->tag)?></div>
                                    <div class="text-muted"><?=$item->texto?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- estado -->
                    <div class="form-group">
                        <label class="col-md-2 control-label" for="estado">Estado</label>
                        <div class="col-md-4">
                            <? $value = (set_value('estado_actual'))?set_value('estado_actual'):$estado_actual; ?>
                            <select id="estado" name="estado" class="form-control fw select2">
                                <?php foreach($estados as $d): $selected = ($d->id == $value)?'selected="selected"':''; ?>
                                <option value="<?=$d->id?>" <?=$selected?>><?=$d->descripcion?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="hidden" id="estado_actual" name="estado_actual" value="<?=$value?>">
                        </div>
                    </div>

                    <!-- observacion_seguimiento -->
                    <div class="form-group">
                        <label class="col-md-2 control-label">Observación</label>
                        <div class="col-md-10">
                            <textarea class="summernote" id="texto_estado" name="texto_estado"></textarea>
                        </div>
                    </div>

                </div>

                <!-- acciones -->
                <div class="form-group">
                    <div class="col-md-12">
                        <input type="hidden" name="cantidad_total" id="cantidad_total" value="0">
                        <? $value = (set_value('volumen_total_real'))?set_value('volumen_total_real'):$cabecera['volumen_total_real']; ?>
                        <input type="hidden" name="volumen_total_real" id="volumen_total_real" value="<?=$value?>">
                        <? $value = (set_value('goteo_real'))?set_value('goteo_real'):$cabecera['goteo_real']; ?>
                        <input type="hidden" name="goteo_real" id="goteo_real" value="<?=$value?>">
                        <button class="btn btn-inverse" type="submit">Guardar</button>
                        <button class="btn btn-default" type="button" id="btnCancel">Cancelar</button>
                    </div>
                </div>

            </div>

            </form>

        </div>

    </div>

</div>

<!-- Page Content Ends -->
<!-- ================== -->