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

                        <!-- nombre,codigo -->
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="nombre">Nombre</label>
                            <div class="col-md-4">
                                <? $value = (set_value('nombre')) ? set_value('nombre') : $data['nombre']; ?>
                                <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Nombre" value="<?=$value?>">
                            </div>
                            <label class="col-md-2 control-label" for="codigo">Código</label>
                            <div class="col-md-4">
                                <? $value = (set_value('codigo')) ? set_value('codigo') : $data['codigo']; ?>
                                <input type="text" id="codigo" name="codigo" class="form-control" placeholder="Código" value="<?=$value?>">
                            </div>
                        </div>

                        <!-- precio,moneda -->
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="precio">Precio(Costo)</label>
                            <div class="col-md-4">
                                <? $value = (set_value('precio')) ? set_value('precio') : $data['precio']; ?>
                                <input type="text" id="precio" name="precio" class="form-control" placeholder="Precio" value="<?=$value?>">
                            </div>
                            <label class="col-md-2 control-label" for="monedas_id">Moneda</label>
                            <div class="col-md-4">
                                <? $value = (set_value('monedas_id')) ? set_value('monedas_id') : $data['monedas_id']; ?>
                                <select id="monedas_id" name="monedas_id" class="form-control fw">
                                    <?php foreach($monedas as $d): $selected=($value==$d->id)?'selected="selected"':''; ?>
                                        <option value="<?=$d->id?>" <?=$selected?> ><?=$d->simbolo," - ",$d->desc?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- proveedor,unidad de medida -->
                        <div class="form-group">
                            <!-- proveedor -->
                            <label class="col-md-2 control-label" for="proveedor_id">Proveedor</label>
                            <div class="col-md-4">
                                <? $value = (set_value('proveedor_id')) ? set_value('proveedor_id') : $data['proveedor_id']; ?>
                                <select id="proveedor_id" name="proveedor_id" class="form-control fw">
                                    <?php foreach($proveedores as $d): $selected=($value==$d->id)?'selected="selected"':''; ?>
                                        <option value="<?=$d->id?>" <?=$selected?> ><?=$d->nombre?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <!-- unicad_medida -->
                            <label class="col-md-2 control-label" for="unidades_medidas_id">Unidad de Medida</label>
                            <div class="col-md-4">
                                <? $value = (set_value('unidades_medidas_id')) ? set_value('unidades_medidas_id') : $data['unidades_medidas_id']; ?>
                                <select id="unidades_medidas_id" name="unidades_medidas_id" class="form-control fw">
                                    <?php foreach($uMedidas as $d): $selected=($value==$d->id)?'selected="selected"':''; ?>
                                        <option value="<?=$d->id?>" <?=$selected?> ><?=$d->descripcion?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- precargar -->
                        <div class="form-group">
                            <label class="col-md-2 control-label p-t-0" for="precargar">Precargar en pedido</label>
                            <div class="col-md-2">
                                <? $value = (set_value('precargar')) ? set_value('precargar') : $data['precargar']; ?>
                                <input type="checkbox" class="toggle-field" data-offstyle="info" data-onstyle="primary" name="precargar" id="precargar" value="<?=$value?>" <?=($value === 'S')?'checked':''?> />
                            </div>
                            <div class="col-md-2">
                                <? $value = (set_value('orden')) ? set_value('orden') : $data['orden']; ?>
                                <input type="text" id="orden" name="orden" class="form-control" placeholder="Peso / Orden" value="<?=$value?>">
                            </div>
                            <label class="col-md-2 control-label" for="tipo">Tipo</label>
                                <div class="col-md-4">
                                <? $value = (set_value('tipo')) ? set_value('tipo') : $data['tipo']; ?>
                                <select id="tipo" name="tipo" class="form-control fw">
                                <?php foreach($tiposProd as $key => $t): $selected = ($value == $key)?'selected="selected"':''; ?>
                                    <option value="<?=$key?>" <?=$selected?> ><?=$t?></option>
                                <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-2 control-label" for="medidas">Medidas</label>
                            <div class="col-md-3">
                                <input type="text" id="medidas" name="medidas" class="form-control fw" placeholder="buscar medidas...">
                            </div>
                        </div>
                        
                        <!-- tags -->
                        <div class="form-group">
                            <label class="col-md-2 control-label">Medidas</label>
                            <div class="col-md-4">
                                <div class="field fw tagsinput" id="selected-medidas" >
                                <? foreach($medidas as $medida): ?>
                                    <span class="tag" data-id="<?=$medida->id?>">
                                        <span><?=$medida->descripcion?></span><a href="javascript:;" class="close" title="Eliminar medida">x</a><input type="hidden" name="medida[]" id="medida_<?=$medida->id?>" value="<?=$medida->id?>">
                                    </span>
                                <? endforeach; ?>
                                </div>
                            </div>
                        </div>


                        <!-- descripcion -->
                        <div class="form-group">
                            <label class="col-md-2 control-label">Descripción</label>
                            <div class="col-md-10">
                                <? $value = (set_value('descripcion')) ? set_value('descripcion') : $data['descripcion']; ?>
                                <textarea class="summernote" id="descripcion" name="descripcion"><?=$value?></textarea>
                            </div>
                        </div>

                        <!-- archivos -->
                        <div class="form-group">
                            <label class="col-md-2 control-label">Galería productos</label>
                            <div class="col-md-10 dropzone">
                                <input id="archivos" name="archivos[]" type="file" multiple class="file-loading">
                            </div>
                        </div>

                        <!-- acciones -->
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