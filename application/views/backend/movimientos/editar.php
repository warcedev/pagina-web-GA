<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid">

    <!--<div class="page-title"> <h3 class="title m-t-20"><?/*=ucfirst($modulo)*/?></h3> </div>-->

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
            </ul>

            <div class="tab-content">

                <div class="tab-pane active" id="datos">

                    <!-- ============ CABECERA ============ -->

                    <!-- proveedor_id,depositos_id -->
                    <div class="form-group">
                        <label class="col-md-2 control-label" for="pid">Proveedor</label>
                        <div class="col-md-4">
                            <? $value = (set_value('proveedor_id'))?set_value('proveedor_id'):$cabecera['proveedor_id']; ?>
                            <select id="proveedor_id" name="proveedor_id" class="form-control fw">
                                <?php foreach($proveedores as $d): $selected = ($value==$d->id)?'selected="selected"':''; ?>
                                    <option value="<?=$d->id?>" <?=$selected?> ><?=$d->nombre?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <label class="col-md-2 control-label" for="iid">Deposito</label>
                        <div class="col-md-4">
                            <? $value = (set_value('depositos_id'))?set_value('depositos_id'):$cabecera['depositos_id']; ?>
                            <select id="depositos_id" name="depositos_id" class="form-control fw">
                                <?php foreach($depositos as $d): $selected = ($value==$d->id)?'selected="selected"':''; ?>
                                    <option value="<?=$d->id?>" <?=$selected?> ><?=$d->descripcion?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- fecha_hora -->
                    <div class="form-group">
                        <label class="col-md-2 control-label" for="fecha_hora">Fecha/Hora del movimiento</label>
                        <div class="col-md-4">
                            <? $value = (set_value('fecha_hora'))?set_value('fecha_hora'):$cabecera['fecha_hora']; ?>
                            <input type="text" id="fecha_hora" name="fecha_hora" class="form-control datepicker" placeholder="dd/mm/yyy" value="<?=formatoFecha($value)?>">
                        </div>
                        <label class="col-md-2 control-label" for="tipos_movimientos_id">Tipo de Movimiento</label>
                        <div class="col-md-4">
                            <? $value = (set_value('tipos_movimientos_id'))?set_value('tipos_movimientos_id'):$cabecera['tipos_movimientos_id']; ?>
                            <select name="tipo_comprobante" id="tipo_comprobante" class="form-control fw">
                                <option value="">Seleccione el tipo de comprobante</option>
                                <?php foreach($tipos_movimientos as $d): $selected=($d->id == $value)?'selected="selected"':''; ?>
                                    <option value="<?=$d->id?>" <?=$selected?> ><?=$d->descripcion?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- tipo_comprobante,serie_comprobante,nro_comprobante -->
                    <div class="form-group">
                        <label class="col-md-2 control-label" for="tipo_comprobante">Comprobante</label>
                        <div class="col-md-3">
                            <? $value = (set_value('tipo_comprobante'))?set_value('tipo_comprobante'):$cabecera['tipo_comprobante']; ?>
                            <select name="tipo_comprobante" id="tipo_comprobante" class="form-control fw">
                                <option value="">Seleccione el tipo de comprobante</option>
                                <?php foreach($tipos_comprobantes as $key => $value): $selected=($key == $value)?'selected="selected"':''; ?>
                                    <option value="<?=$key?>" <?=$selected?> ><?=$value?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <? $value = (set_value('serie_comprobante'))?set_value('serie_comprobante'):$cabecera['serie_comprobante']; ?>
                            <input type="text" id="serie_comprobante" name="serie_comprobante" class="form-control" placeholder="Serie del comprobante" value="<?=$value?>">
                        </div>
                        <div class="col-md-5">
                            <? $value = (set_value('nro_comprobante'))?set_value('nro_comprobante'):$cabecera['nro_comprobante']; ?>
                            <input type="text" id="nro_comprobante" name="nro_comprobante" class="form-control" placeholder="Numero de comprobante" value="<?=$value?>">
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
                            <th>Medidas</th>
                            <th>Cantidad</th>
                            <th>Lotes</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        <? $total = 0; ?>
                        <? foreach($detalle as $item): ?>
                            <tr>
                                <td><?=$item->pid?></td>
                                <td><?=$item->descripcion?></td>
                                <td data-selected="<?=$medida[0]?>" data-factor="<?=$medida[2]?>" class="sMedida"><?=$medida[1]?></td>
                                <td><?=formatoDecimal($item->cantidad_medida)?></td>
                                <td><?=formatoMoneda($item->lote)?></td>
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
                    </table>

                    <!-- total -->
                    <div class="form-group">
                        <label class="col-md-offset-6 col-md-2 control-label" for="goteo">Total</label>
                        <div class="col-md-4">
                            <? $value = (set_value('total'))?set_value('total'):$cabecera['total']; ?>
                            <input type="text" id="total" name="total" class="form-control" placeholder="Gs." value="<?=formatoMoneda($value)?>">
                        </div>
                    </div>

                </div>

                <!-- acciones -->
                <div class="form-group">
                    <div class="col-md-12">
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