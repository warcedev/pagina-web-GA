<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid">

    <!--<div class="page-title"><h3 class="title m-t-20"><?/*=ucfirst($modulo)*/?></h3></div>-->

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12 m-t-10">
            <form class="form-horizontal p-0 dropzone" role="form" enctype="multipart/form-data" method="post" action="<?=base_url().$base_modulo?>/editar/<?=$id?>">

                <ul class="nav nav-tabs">
                    <li class="active">
                        <a href="#datos" data-toggle="tab" aria-expanded="true">
                            <span class="visible-xs"><i class="fa fa-table"></i></span>
                            <span class="hidden-xs">Editar datos</span>
                        </a>
                    </li>
                </ul>

                <div class="tab-content m-b-0">
                    <!-- tab-datos -->
                    <div class="tab-pane active" id="datos">

                        <!-- nombre, email -->
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="nombre">Denominación</label>
                            <div class="col-md-4">
                                <? $value = (set_value('nombre'))?set_value('nombre'):$data['nombre']; ?>
                                <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Nombre de la empresa / proveedor" value="<?=$value?>">
                            </div>
                            <label class="col-md-2 control-label" for="email">Email</label>
                            <div class="col-md-4">
                                <? $value = (set_value('email'))?set_value('email'):$data['email']; ?>
                                <input type="text" id="email" name="email" class="form-control" placeholder="Email" value="<?=$value?>">
                            </div>
                        </div>

                        <!-- ruc, ciudad -->
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="ruc">RUC</label>
                            <div class="col-md-4">
                                <? $value = (set_value('ruc'))?set_value('ruc'):$data['ruc']; ?>
                                <input type="text" id="ruc" name="ruc" class="form-control" placeholder="RUC" value="<?=$value?>">
                            </div>
                            <label class="col-md-2 control-label" for="ciudades_id">Ciudad</label>
                            <div class="col-md-4">
                                <? $value = (set_value('ciudades_id'))?set_value('ciudades_id'):$data['ciudades_id']; ?>
                                <select id="ciudades_id" name="ciudades_id" class="form-control fw select2">
                                    <option value="">Seleccionar ciudad</option>
                                    <?php foreach($ciudades as $d): $selected=($d->id ==$value)?'selected="selected"':''; ?>
                                        <option value="<?=$d->id?>" <?=$selected?> ><?=$d->name?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- direccion -->
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="direccion">Dirección</label>
                            <div class="col-md-10">
                                <? $value = (set_value('direccion'))?set_value('direccion'):$data['direccion']; ?>
                                <input type="text" id="direccion" name="direccion" class="form-control" placeholder="Dirección del proveedor" value="<?=$value?>">
                            </div>
                        </div>

                        <!-- telefono, celular -->
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="telefono">Teléfono</label>
                            <div class="col-md-4">
                                <? $value = (set_value('telefono'))?set_value('telefono'):$data['telefono']; ?>
                                <input type="text" id="telefono" name="telefono" class="form-control" placeholder="Teléfono 1" value="<?=$value?>">
                            </div>
                            <label class="col-md-2 control-label" for="movil">Celular</label>
                            <div class="col-md-4">
                                <? $value = (set_value('telefono_1'))?set_value('telefono_1'):$data['telefono_1']; ?>
                                <input type="text" id="telefono_1" name="telefono_1" class="form-control" placeholder="Teléfono 2" value="<?=$value?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="telefono_2">Teléfono</label>
                            <div class="col-md-4">
                                <? $value = (set_value('telefono_2'))?set_value('telefono_2'):$data['telefono_2']; ?>
                                <input type="text" id="telefono_2" name="telefono_2" class="form-control" placeholder="Teléfono 3" value="<?=$value?>">
                            </div>
                            <label class="col-md-2 control-label" for="movil">Celular</label>
                            <div class="col-md-4">
                                <? $value = (set_value('movil'))?set_value('movil'):$data['movil']; ?>
                                <input type="text" id="movil" name="movil" class="form-control" placeholder="Celular" value="<?=$value?>">
                            </div>
                        </div>

                        <!-- tipo -->
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="tipo">Tipo Institucion</label>
                            <div class="col-md-4">
                                <? $value = (set_value('tipo'))?set_value('tipo'):$data['tipo']; ?>
                                <select id="tipo" name="tipo" class="form-control fw select2">
                                    <option value="">Seleccionar tipo de institución</option>
                                    <?php foreach($tiposInst as $key => $i): $selected=($key==$value)?'selected="selected"':''; ?>
                                    <option value="<?=$key?>" <?=$selected?>><?=$i?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-2 control-label">Archivos</label>
                            <div class="col-md-10 dropzone">
                                <input id="archivos" name="archivos[]" type="file" class="file-loading">
                            </div>
                        </div>

                    </div>
                    <!-- /tab-datos -->
                </div>
                <div class="form-group">
                    <div class="row m-0">
                        <div class="col-lg-12 p-15 m-0">
                            <input type="hidden" id="id" name="id" value="<?=$id?>" />
                            <button class="btn btn-inverse" type="submit">Guardar</button>
                            <a class="btn btn-default" href="<?=base_url().$base_modulo?>">Cancelar</a>
                            <input type="hidden" name="tipos_usuarios_id" id="tipos_usuarios_id" value="<?=$tipos_usuarios_id?>" />
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>


</div>

<!-- Page Content Ends -->
<!-- ================== -->