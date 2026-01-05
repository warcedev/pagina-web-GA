<div class="wraper container-fluid">

    <!--<div class="page-title"><h3 class="title m-t-20"><?/*=ucfirst($modulo)*/?></h3></div>-->

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12 m-t-10">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Editar <?=$modulo?></h3>
                </div>
                <div class="panel-body">
                    <form class="form-horizontal p-20" role="form" enctype="multipart/form-data" method="post" action="<?= base_url() . $base_modulo ?>/editar/<?= $id ?>">

                        <!-- codigo -->
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="codigo">Código</label>
                            <div class="col-md-2">
                                <? $value = (set_value('codigo')) ? set_value('codigo') : $data['codigo']; ?>
                                <input type="text" id="codigo" name="codigo" class="form-control" placeholder="Código de moneda" value="<?=$value?>">
                            </div>
                            <label class="col-md-2 control-label" for="simbolo">Símbolo</label>
                            <div class="col-md-2">
                                <? $value = (set_value('simbolo')) ? set_value('simbolo') : $data['simbolo']; ?>
                                <input type="text" id="simbolo" name="simbolo" class="form-control" placeholder="Símbolo" value="<?=$value?>">
                            </div>
                        </div>
                        <!-- descripcion,codigo -->
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="titulo">Descripción</label>
                            <div class="col-md-6">
                                <? $value = (set_value('description')) ? set_value('description') : $data['descripcion']; ?>
                                <input type="text" id="descripcion" name="descripcion" class="form-control" placeholder="Descripcion" value="<?=$value?>">
                            </div>
                        </div>
                        <!-- compra,venta -->
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="compra">Compra</label>
                            <div class="col-md-2">
                                <? $value = (set_value('compra')) ? set_value('compra') : $data['compra']; ?>
                                <input type="number" id="compra" name="compra" class="form-control" placeholder="Cotización compra" value="<?=$value?>">
                            </div>
                            <label class="col-md-2 control-label" for="venta">Venta</label>
                            <div class="col-md-2">
                                <? $value = (set_value('venta')) ? set_value('venta') : $data['venta']; ?>
                                <input type="number" id="venta" name="venta" class="form-control" placeholder="Cotización venta" value="<?=$value?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-lg-offset-2 col-lg-10">
                                <input type="hidden" name="id" id="id" value="<?= $id ?>">
                                <button class="btn btn-inverse" type="submit">Guardar</button>
                                <a class="btn btn-default" href="<?= base_url() . $base_modulo ?>">Cancelar</a>
                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>

</div>

<!-- Page Content Ends -->
<!-- ================== -->
