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

                        <!-- nombre, apellido -->
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="nombre">Nombre</label>
                            <div class="col-md-1">
                                <? $value = (set_value('prefijo'))?set_value('prefijo'):$data['prefijo']; ?>
                                <input type="text" id="prefijo" name="prefijo" class="form-control" placeholder="Ej. RN" value="<?=$value?>">
                            </div>
                            <div class="col-md-3">
                                <? $value = (set_value('nombre'))?set_value('nombre'):$data['nombre']; ?>
                                <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Nombre" value="<?=$value?>">
                            </div>
                            <label class="col-md-2 control-label" for="apellido">Apellido</label>
                            <div class="col-md-4">
                                <? $value = (set_value('apellido'))?set_value('apellido'):$data['apellido']; ?>
                                <input type="text" id="apellido" name="apellido" class="form-control" placeholder="Apellido" value="<?=$value?>">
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


                       <div class="form-group">
                           <label class="col-md-2 control-label" for="fecha_nacimiento">Fecha de Nacimiento</label>
                           <div class="col-md-2">
                               <? $value = (set_value('fecha_nacimiento'))?set_value('fecha_nacimiento'):$data['fecha_nacimiento']; ?>
                               <div class="input-group">
                                   <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" id="fecha_nacimiento" name="fecha_nacimiento" value="<?=formatoFecha($value)?>">
                                   <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                               </div>
                           </div>
                           <label class="col-md-2 control-label col-md-offset-2" for="registro_prof">Nro. Registro / Especialidad </label>
                           <div class="col-md-2">
                               <? $value = (set_value('registro_prof'))?set_value('registro_prof'):$data['registro_prof']; ?>
                               <input type="text" id="registro_prof" name="registro_prof" class="form-control" placeholder="Registro Profesional" value="<?=($value)?>" >
                           </div>
                           <div class="col-md-2 p-t-5">
                               <? $value = (set_value('especialidad'))?set_value('especialidad'):$data['especialidad']; ?>
                               <select class="select2 fw" name="especialidad" id="especialidad">
                                   <option>Seleccionar la especialidad</option>
                                   <?php
                                   foreach($especialidades as $key => $val): $selected = ($val === $value)?'selected':'';
                                       echo "<option value=\"$val\" $selected >$val</option>";
                                   endforeach;
                                   ?>
                               </select>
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