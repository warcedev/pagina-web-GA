<div class="wraper container-fluid">

    <!--<div class="page-title"><h3 class="title m-t-20">Opciones</h3></div>-->

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12 m-t-10">
            <!-- grilla-datos -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Listado de parámetros</h3>
                </div>
                <div class="panel-body">
                    <button class="btn btn-primary m-b-10" data-toggle="modal" data-target="#mdl-lote">Crear nuevo Lote</button>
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

    </div>

</div>
<!-- modal parametro -->
<div id="mdl-lote" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="<?=base_url()?>cms/productos/agregarLote">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title">Agregar Lote</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name" class="control-label">Lote</label>
                            <input type="text" class="form-control" id="lote" name="lote" placeholder="Lote">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name" class="control-label">Cantidad</label>
                            <input type="text" class="form-control" id="cantidad" name="cantidad" placeholder="Cantidad">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="value" class="control-label">Fecha Vencimiento</label>
                        <div class="input-group">
                            <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" value="" id="vencimiento" name="vencimiento">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="value" class="control-label">Producto</label>
                            <select id="productos_id" name="productos_id" class="form-control fw select2">
                                <?php foreach($productos as $d):?>
                                    <option value="<?=$d->id?>"><?=$d->nombre?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <input type="hidden" id="productos_id" name="productos_id" value="">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-white" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-info">Guardar</button>
            </div>
            </form>
        </div>
    </div>
</div><!-- /.modal -->
<!-- Page Content Ends -->
<!-- ================== -->
