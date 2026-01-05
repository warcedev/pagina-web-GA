<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid">

    <!--<div class="page-title"> <h3 class="title m-t-20"><?/*=ucfirst($modulo)*/?></h3> </div>-->

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12 m-t-10">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Editar <?=$modulo?></h3>
                </div>
                <div class="panel-body">
                    <form class="form-horizontal p-20 dropzone" role="form" enctype="multipart/form-data" method="post" action="<?=base_url("$base_modulo/editar/$id")?>">

                        <!-- titulo -->
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="titulo">Titulo</label>
                            <div class="col-md-10">
                                <? $value = (set_value('titulo'))?set_value('titulo'):$data['titulo']; ?>
                                <input type="text" id="titulo" name="titulo" class="form-control" placeholder="Titulo" value="<?=$value?>">
                            </div>
                        </div>

                        <!-- area,proyectista  -->
                        <div class="form-group">
                            <label class="col-md-2 control-label">Area</label>
                            <div class="col-md-4">
                                <div class="input-group">
                                    <? $value = (set_value('area'))?set_value('area'):$data['area']; ?>
                                    <input type="text" class="form-control" value="<?=$value?>" id="area" name="area">
                                    <span class="input-group-addon"><i class="fa fa-ruler-horizontal"></i></span>
                                </div>
                            </div>
                            <label class="col-md-2 control-label">Proyectista</label>
                            <div class="col-md-4">
                                <div class="input-group">
                                    <? $value = (set_value('proyectista'))?set_value('proyectista'):$data['proyectista']; ?>
                                    <input type="text" class="form-control" value="<?=$value?>" id="proyectista" name="proyectista">
                                    <span class="input-group-addon"><i class="fa fa-pen-square"></i></span>
                                </div>
                            </div>
                        </div>

                        <!-- area,proyectista  -->
                        <div class="form-group">
                            <label class="col-md-2 control-label">Ubicación</label>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <? $value = (set_value('ubicacion'))?set_value('ubicacion'):$data['ubicacion']; ?>
                                    <input type="text" class="form-control" value="<?=$value?>" id="ubicacion" name="ubicacion">
                                    <span class="input-group-addon"><i class="fa fa-map-marked-alt"></i></span>
                                </div>
                            </div>
                            <label class="col-md-1 control-label" for="cid">Cliente</label>
                            <div class="col-md-3">
                                <select id="cid" name="cid" class="form-control fw select2">
                                <?php foreach($cliente as $user):  $selected = "selected"; ?>
                                    <option value="<?=$user->id?>" <?=$selected?> ><?=$user->nombre?></option>
                                <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- tags -->
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="tags">Etiquetas</label>
                            <div class="col-md-10">
                                <select id="tags" name="tags[]" multiple class="form-control fw select2">
                                    <?php foreach($tags as $tag):  $selected = "selected"; ?>
                                        <option value="<?=$tag->id?>" <?=$selected?> ><?=$tag->descripcion?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <!-- texto -->
                        <div class="form-group">
                            <label class="col-md-2 control-label">Texto</label>
                            <div class="col-md-10">
                                <? $value = (set_value('texto'))?set_value('texto'):$data['texto']; ?>
                                <textarea class="summernote" name="texto" id="texto" ><?=$value?></textarea>
                            </div>
                        </div>
                        
                        <!-- archivos -->
                        <div class="form-group">
                            <label class="col-md-2 control-label">Galería artículo</label>
                            <div class="col-md-10 dropzone">
                                <input id="archivos" name="archivos[]" type="file" multiple class="file-loading">
                            </div>
                        </div>
                        
                        <!-- acciones -->
                        <div class="form-group">
                            <div class="col-lg-offset-2 col-lg-10">
                                <input type="hidden" id="id" name="id" value="<?=$id?>" />
                                <button class="btn btn-inverse" type="submit">Guardar</button>
                                <a class="btn btn-default" href="<?=base_url("$base_modulo")?>">Cancelar</a>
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
