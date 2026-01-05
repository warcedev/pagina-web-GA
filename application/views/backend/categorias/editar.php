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
                            <? $value = (set_value('parent'))?set_value('parent'):$data['parent']; ?>
                            <label class="col-md-2 control-label" for="parent">Categoría Padre</label>
                            <div class="col-md-4">
                                <select name="parent" id="parent" class="form-control">
                                    <option value="0">Seleccione la categoría superior</option>
                                    <?php foreach($cats as $row){ $selected = ($row['cat']===$value)?'selected="selected"':''; ?>
                                        <option value="<?=$row['cat']->id?>"><?=$row['cat']->descripcion?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="descripcion">Subcategoría</label>
                            <div class="col-md-4">
                                <select name="scats" id="scats" class="form-control">
                                    <option value="0">Seleccione una sub-categoría</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <? $value = (set_value('descripcion'))?set_value('descripcion'):$data['descripcion']; ?>
                            <label class="col-md-2 control-label" for="descripcion">Descripción categoría</label>
                            <div class="col-md-4">
                                <input type="text" id="descripcion" name="descripcion" class="form-control" placeholder="Descripcion del módulo" value="<?=$value?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label">Imagen</label>
                            <div class="col-md-10 dropzone">
                                <input id="archivos" name="archivos[]" type="file" class="file-loading">
                            </div>
                        </div>

                        <div class="form-group">
                          <div class="col-lg-offset-2 col-lg-10">
                              <input type="hidden" name="id" id="id" value="<?=$id?>">
                              <button class="btn btn-inverse" type="submit">Guardar</button>
                              <a href="" class="btn btn-default" href="<?=base_url().$base_modulo?>">Cancelar</a>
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
