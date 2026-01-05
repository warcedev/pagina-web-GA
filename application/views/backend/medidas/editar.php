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
                    <form class="form-horizontal p-20" role="form" enctype="multipart/form-data" method="post" action="<?=base_url().$base_modulo?>/editar/<?=$id?>">

                        
                        <div class="form-group">
                            <? $value = (set_value('descripcion'))?set_value('descripcion'):$data['descripcion']; ?>
                            <label class="col-md-2 control-label" for="descripcion">Descripción Medida</label>
                            <div class="col-md-4">
                                <input type="text" id="descripcion" name="descripcion" class="form-control" value="<?=$value?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <? $value = (set_value('valor'))?set_value('valor'):$data['valor']; ?>
                            <label class="col-md-2 control-label" for="valor">Cantidad medida</label>
                            <div class="col-md-4">
                                <input type="text" id="valor" name="valor" class="form-control" value="<?=$value?>">
                            </div>
                            <? $value = (set_value('factor'))?set_value('factor'):$data['factor']; ?>
                            <label class="col-md-2 control-label" for="factor">Valor de escala</label>
                            <div class="col-md-4">
                                <input type="text" id="factor" name="factor" class="form-control" value="<?=$value?>">
                            </div>
                        </div>

                        <div class="form-group">
                          <div class="col-lg-offset-2 col-lg-10">
                              <input type="hidden" name="id" id="id" value="<?=$id?>">
                              <button class="btn btn-inverse" type="submit">Guardar</button>
                              <a class="btn btn-default" href="<?=base_url().$base_modulo?>">Cancelar</a>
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
