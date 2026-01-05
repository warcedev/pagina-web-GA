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

                        <div class="form-group">
                            <label class="col-md-2 control-label" for="titulo">Descripción</label>
                            <div class="col-md-4">
                                <? $value = (set_value('description')) ? set_value('description') : $data['descripcion']; ?>
                                <input type="text" id="descripcion" name="descripcion" class="form-control" placeholder="Descripcion" value="<?= $value ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <!-- unidad -->
                            <label class="col-md-2 control-label" for="unidad">Unidad</label>
                            <div class="col-md-4">
                                <? $value = (set_value('unidad')) ? set_value('unidad') : $data['unidad']; ?>
                                <input type="text" id="unidad" name="unidad" class="form-control" placeholder="Ingrese la unidad de medida" value="<?=$value?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <!-- valor -->
                            <label class="col-md-2 control-label" for="valor">Valor por defecto</label>
                            <div class="col-md-4">
                                <? $value = (set_value('valor')) ? set_value('valor') : $data['valor']; ?>
                                <input type="text" id="valor" name="valor" class="form-control" placeholder="Ingrese un valor predeterminado" value="<?=$value?>">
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
