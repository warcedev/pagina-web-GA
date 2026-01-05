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
                        <span class="hidden-xs">Ver <?=$modulo?></span>
                    </a>
                </li>
            </ul>

            <div class="tab-content">

                <div class="tab-pane active" id="datos">

                    <!-- ============ CABECERA ============ -->

                    <!-- cliente -->
                    <div class="form-group">
                        <label class="col-md-2 control-label" for="clientPicker">Cliente</label>
                        <div class="col-md-1">
                            <? $value = (set_value('cid'))?set_value('cid'):$cabecera['cid']; ?>
                            <input type="text" readonly id="cid" name="cid" class="form-control fw" placeholder="Código" value="<?=$value?>">
                        </div>
                        <div class="col-md-9">
                            <? $value = (set_value('cliente'))?set_value('cliente'):$cabecera['cliente']; ?>
                            <input type="text" id="clientPicker" name="clientPicker" class="form-control fw" placeholder="buscar cliente..." value="<?=$value?>">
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
                        <div class="col-md-2">
                            <? $value = (set_value('nro_comprobante'))?set_value('nro_comprobante'):$cabecera['nro_comprobante']; ?>
                            <input type="text" readonly class="form-control" value="<?=formatoNroComprobante($value)?>" />
                        </div>
                        <div class="col-md-2">
                            <? $value = (set_value('fecha'))?set_value('fecha'):$cabecera['fecha']; ?>
                            <input type="text" readonly class="form-control" value="<?=formatoFecha($value)?>" />
                        </div>
                    </div>

                    <hr>

                    <!-- ============ DETALLE ============ -->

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
                        <? $total = 0; ?>
                        <? foreach($detalle as $item): $medida = explode('|',$item->mid); ?>
                            <tr>
                                <td><?=$item->pid?></td>
                                <td><?=$item->descripcion?></td>
                                <td><?=formatoMoneda($item->precio)?></td>
                                <td data-selected="<?=$medida[0]?>" data-factor="<?=$medida[2]?>" class="sMedida"><?=$medida[1]?></td>
                                <td><?=formatoDecimal($item->cantidad)?></td>
                                <td><?=formatoDecimal($item->iva_5)?></td>
                                <td><?=formatoDecimal($item->iva_10)?></td>
                                <td><?=($item->iva_5 > 0)?'IVA-5':'IVA-10'?></td>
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
                    </table>

                    <!-- iva_5 -->
                    <div class="form-group">
                        <label class="col-md-offset-7 col-md-2 control-label" for="iva_5">IVA 5</label>
                        <div class="col-md-3">
                            <? $value = (set_value('iva_5'))?set_value('iva_5'):$cabecera['iva_5']; ?>
                            <input type="text" readonly id="iva_5" name="iva_5" class="form-control text-right" placeholder="Gs." value="<?=formatoMoneda($value)?>">
                        </div>
                    </div>

                    <!-- iva_10 -->
                    <div class="form-group">
                        <label class="col-md-offset-7 col-md-2 control-label" for="iva_10">IVA 10</label>
                        <div class="col-md-3">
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

                <!-- acciones -->
                <div class="form-group">
                    <div class="col-md-12">
                        <a href="<?=base_url().$base_modulo?>" class="btn btn-default">Volver</a>
                    </div>
                </div>

            </div>

            </form>

        </div>

    </div>

</div>

<!-- Page Content Ends -->
<!-- ================== -->