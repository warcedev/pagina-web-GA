<!-- Page Content Start -->
<!-- ================== -->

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
                    <form class="form-horizontal p-20 dropzone" role="form" enctype="multipart/form-data" method="post" action="<?=base_url().$base_modulo?>/editar/<?=$id?>">
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="nombre">Nombre</label>
                            <div class="col-md-10">
                                <? $value = (set_value('nombre'))?set_value('nombre'):$data['nombre']; ?>
                                <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Nombre" value="<?=$value?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label">Texto</label>
                            <div class="col-md-10">
                                <? $value = (set_value('descripcion'))?set_value('descripcion'):$data['descripcion']; ?>
                                <div class="summernote" id="editor" name="editor"><?=$value?></div>
                                <input type="hidden" name="descripcion" id="descripcion" value="<?=$value?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label">Imágenes</label>
                            <div class="col-md-10 dropzone">
                                <input id="archivos" name="archivos[]" type="file" class="file-loading">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-lg-offset-2 col-lg-10">
                                <input type="hidden" id="id" name="id" value="<?=$id?>" />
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