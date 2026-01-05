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
                            <label class="col-md-2 control-label" for="tipo">Tipo Paciente</label>
                            <div class="col-md-2">
                                <? $value = (set_value('tipo_persona'))?set_value('tipo_persona'):$data['tipo_persona']; ?>
                                <select id="tipo_persona" name="tipo_persona" class="form-control fw select2">
                                    <option value="1" <?=($value == 1)?'selected="selected"':'';?> >Neonatal</option>
                                    <option value="2"  <?=($value == 2)?'selected="selected"':'';?>>Adulto</option>
                                </select>
                            </div>
                           <div class="col-md-2">
                               <? $value = (set_value('codigo_fnd'))?set_value('codigo_fnd'):$data['codigo_fnd']; ?>
                               <input type="text" class="form-control" placeholder="Código de fundación" id="codigo_fnd" name="codigo_fnd" value="<?=($value)?>">
                           </div>
                           <label class="col-md-2 control-label" for="fecha_nacimiento">Fecha de Nacimiento</label>
                           <div class="col-md-2">
                               <? $value = (set_value('fecha_nacimiento'))?set_value('fecha_nacimiento'):$data['fecha_nacimiento']; ?>
                               <div class="input-group">
                                   <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" id="fecha_nacimiento" name="fecha_nacimiento" value="<?=formatoFecha($value)?>">
                                   <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                               </div>
                           </div>
                           <div class="col-md-2">
                               <div class="row">
                                   <div class="col-xs-12 col-sm-4 p-r-5">
                                       <input type="text" class="form-control" id="aa" name="aa" placeholder="año(s)">
                                   </div>
                                   <div class="col-xs-12 col-sm-4 p-l-0 p-r-5">
                                       <input type="text" class="form-control" id="mm" name="mm" placeholder="mes(es)">
                                   </div>
                                   <div class="col-xs-12 col-sm-4 p-l-0">
                                       <input type="text" class="form-control" id="dd" name="dd" placeholder="día(s)">
                                   </div>
                               </div>
                           </div>
                        </div>

                        <!-- atributos -->
                        <?if (isset($atributos) and is_array($atributos)): $col = 0?>
                        <hr>
                        <div class="form-group">
                            <?foreach ($atributos as $a) { ?>
                                <? $value = (isset($atributos_usuario[$a['id']]))?$atributos_usuario[$a['id']]:''; ?>
                                <label class="col-md-2 control-label" for="<?=$a['nombre']?>"><?=getAttrName($a['nombre'])?></label>
                                <div class="col-md-4 m-b-15">

                                    <?switch ($a['tipo']) {
                                        case '1':?>
                                            <?if($a['nombre']=='continuacion'){?>
                                            <select id="<?=$a['nombre']?>" name="atributo[<?=$a['id']?>]" class="form-control">
                                                <option value="N/A" <?=($value=='N/A')?'selected':''?> >N/A</option>
                                                <option value="Evolucionó" <?=($value=='Evolucinó')?'selected':''?> >Evolucionó</option>
                                                <option value="Obitó" <?=($value=='Obitó')?'selected':''?> >Obitó</option>
                                                <option value="Traslado" <?=($value=='Traslado')?'selected':''?> >Traslado</option>
                                            </select>   
                                            <?}else{?>
                                            <input type="text" id="<?=$a['nombre']?>" name="atributo[<?=$a['id']?>]" class="form-control" placeholder="<?=getAttrName($a['nombre'])?>" value="<?=$value?>">
                                            <?}?>
                                            <?    break;
                                        case '2':?>
                                            <div class="input-group">
                                                <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" id="<?=$a['nombre']?>" name="atributo[<?=$a['id']?>]" value="<?=$value?>">
                                                <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                            </div>
                                            <?    break;
                                        case '3':?>
                                            <div class="input-group">
                                                <div class="bootstrap-timepicker "><input type="text" class="form-control timepicker" value="<?=$value?>" placeholder="hh:mm" id="from-when" name="atributo[<?=$a['id']?>]" id="<?=$a['nombre']?>"></div>
                                                <span class="input-group-addon"><i class="glyphicon glyphicon-time"></i></span>
                                            </div>
                                            <?    break;
                                        default:
                                            # code...
                                            break;
                                    }?>

                                </div>
                            <?}?>
                        </div>
                        <hr>
                        <?endif;?>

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