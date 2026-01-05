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

                        <!-- nombre, deposito -->
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="nombre">Nombre</label>
                            <div class="col-md-4">
                                <? $value = (set_value('nombre'))?set_value('nombre'):$data['nombre']; ?>
                                <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Nombre identificador del módulo - clave" value="<?=$value?>">
                            </div>
                            <label class="col-md-2 control-label" for="proveedor_id">Proveedor</label>
                            <div class="col-md-4">
                                <? $value = (set_value('depositos_id')) ? set_value('depositos_id') : $data['depositos_id']; ?>
                                <select id="depositos_id" name="depositos_id" class="form-control fw">
                                    <?php foreach ($depositos as $d): $selected = ($value == $d->id) ? 'selected="selected"' : ''; ?>
                                    <option value="<?= $d->id ?>" <?= $selected ?> ><?= $d->descripcion ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- filas,columnas -->
                        <div class="form-group">
                            <label for="filas" class="col-md-2 control-label">Filas</label>
                            <div class="col-md-4">
                                <? $value = (set_value('filas')) ? set_value('filas') : $data['filas']; ?>
                                <input type="text" class="form-control" id="filas" name="filas" placeholder="Nro. de filas en el estante" value="<?= $value ?>">
                            </div>
                            <label for="columnas" class="col-md-2 control-label">Columnas</label>
                            <div class="col-md-4">
                                <? $value = (set_value('columnas')) ? set_value('columnas') : $data['columnas']; ?>
                                <input type="text" class="form-control" id="columnas" name="columnas" placeholder="Espacios por fila en el estante" value="<?= $value ?>">
                            </div>
                        </div>

                        <hr>

                        <div class="elements containers">
                            <a href="Javascript:;" id="btnAgregarContenedor" class="btn btn-primary m-b-10">Agregar contenedor</a>

                            <!-- contenedores -->
                            <div class="row">
                            <?php foreach($contenedores as $contenedor): ?>
                                <?php
                                    $col = $contenedor;
                                    $dropUrl = base_url().$base_modulo.'/vaciarContenedor/'.$col->id;
                                    $removeUrl = base_url().$base_modulo.'/eliminarContenedor/'.$col->id;
                                ?>
                                <div class="col-sm-1 col-md-2">
                                    <div class="panel <?= ($col->items > 0) ? 'bg-primary' : '' ?>">
                                        <div class="panel-body">
                                            <div class="h2 <?= ($col->items > 0) ? 'text-white' : '' ?> m-t-10"><?= $col->items ?></div>
                                            <p class="<?= ($col->items > 0) ? 'text-white' : '' ?> text-muted m-b-10"><?=$col->etiqueta?></p>
                                            <span class="container-op">
                                                    <a href="Javascript:;" class="btn btn-icon btn-sm btn-default m-b-5 btnEdit" data-id="<?=$col->id?>" title="editar">
                                                        <i class="fa fa-pencil-square-o"></i>                                                    </a>
                                                    <a href="Javascript:;"class="btn btn-icon btn-sm btn-default m-b-5" data-url="<?=$dropUrl?>" onclick="checkDrop(this);" title="vaciar">
                                                        <i class="fa fa-trash-o"></i>
                                                    </a>
                                                    <a href="Javascript:;"class="btn btn-icon btn-sm btn-default m-b-5" data-url="<?=$removeUrl?>" onclick="checkDeleteContenedor(this);" title="eliminar">
                                                        <i class="fa fa-ban"></i>
                                                    </a>
                                                </span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            </div>
                            <!-- /contenedores -->

                        </div>
                        <div class="form-group">
                            <div class="col-lg-12">
                                <input type="hidden" name="id" id="id" value="<?=$id?>">
                                <button class="btn btn-inverse" type="submit">Guardar</button>
                                <a class="btn btn-default" href="<?=base_url($base_modulo)?>">Cancelar</a>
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
