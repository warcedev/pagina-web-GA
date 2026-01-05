<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid">

    <!--<div class="page-title"><h3 class="title m-t-20"><?/*=ucfirst($modulo)*/?></h3></div>-->

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12 m-t-10">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#datos" data-toggle="tab" aria-expanded="true">
                        <span class="visible-xs"><i class="fa fa-table"></i></span>
                        <span class="hidden-xs"><?=ucfirst($modulo)?></span>
                    </a>
                </li>
                <li class="">
                    <a href="#nuevo" data-toggle="tab" aria-expanded="false">
                        <span class="visible-xs"><i class="fa fa-newspaper-o"></i></span>
                        <span class="hidden-xs">Nuevo</span>
                    </a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane active" id="datos">
                    <!-- grilla-datos -->
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">Listado de <?=$modulo?></h3>
                        </div>
                        <div class="panel-body">
                            <table id="tbl-data" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                <thead>
                                <tr>
                                    <? foreach($cols as $col){ ?>
                                        <th><?=ucfirst($col)?></th>
                                    <? } ?>
                                </tr>
                                </thead>
                            </table>

                        </div>
                    </div>
                    <!-- /grilla-datos -->
                </div>
                <div class="tab-pane" id="nuevo">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">Cargar <?=$modulo?></h3>
                        </div>
                        <div class="panel-body">
                            <form class="form-horizontal p-20 dropzone" role="form" enctype="multipart/form-data" method="POST" action="<?=base_url().$base_modulo?>/nuevo">
                                <!-- nombre, apellido -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="nombre">Nombre</label>
                                    <div class="col-md-1">
                                        <input type="text" id="prefijo" name="prefijo" class="form-control" placeholder="Ej. RN">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Nombre">
                                    </div>
                                    <label class="col-md-2 control-label" for="apellido">Apellido</label>
                                    <div class="col-md-4">
                                        <input type="text" id="apellido" name="apellido" class="form-control" placeholder="Apellido">
                                    </div>
                                </div>

                                <!-- telefono, celular -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="telefono">Teléfono</label>
                                    <div class="col-md-2">
                                        <input type="text" id="telefono" name="telefono" class="form-control" placeholder="Teléfono 1">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="text" id="telefono_1" name="telefono_1" class="form-control" placeholder="Teléfono 2">
                                    </div>
                                    <label class="col-md-2 control-label" for="telefono_2">Celular</label>
                                    <div class="col-md-2">
                                        <input type="text" id="telefono_2" name="telefono_2" class="form-control" placeholder="Celular 1">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="text" id="movil" name="movil" class="form-control" placeholder="Celular 2">
                                    </div>
                                </div>
                                

                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="tipo_paciente">Tipo Paciente</label>
                                    <div class="col-md-2">
                                        <select name="tipo_persona" class="form-control fw select2" id="tipo_paciente">
                                            <option value="1">Neonatal</option>
                                            <option value="2">Adulto</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="text" class="form-control" id="codigo_fnd" name="codigo_fnd" placeholder="Código de fundación">
                                    </div>
                                    <label class="col-md-2 control-label" for="fecha_nacimiento">Fecha de Nacimiento</label>
                                    <div class="col-md-2">
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" id="fecha_nacimiento" name="fecha_nacimiento">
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

                                <?if (isset($atributos) and is_array($atributos)): $col = 0?>
                                <hr>
                                <div class="form-group">
                                <?foreach ($atributos as $a) {?>

                                    <label class="col-md-2 control-label" for="<?=$a['nombre']?>"><?=getAttrName($a['nombre'])?></label>
                                    <div class="col-md-4 m-b-15">

                                        <?switch ($a['tipo']) {
                                            case '1':?>
                                                <input type="text" id="<?=$a['nombre']?>" name="atributo[<?=$a['id']?>]" class="form-control" placeholder="<?=getAttrName($a['nombre'])?>">
                                                <?    break;
                                            case '2':?>
                                                <div class="input-group">
                                                    <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" id="<?=$a['nombre']?>" name="atributo[<?=$a['id']?>]">
                                                    <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                                </div>
                                                <?    break;
                                            case '3':?>
                                                <div class="input-group">
                                                    <div class="bootstrap-timepicker "><input type="text" class="form-control timepicker" placeholder="hh:mm" id="from-when" name="atributo[<?=$a['id']?>]" id="<?=$a['nombre']?>"></div>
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

                                <div class="form-group">
                                    <div class="col-lg-offset-2 col-lg-10">
                                        <button class="btn btn-inverse" type="submit">Guardar</button>
                                        <button class="btn btn-default" type="reset">Cancelar</button>
                                        <input type="hidden" name="tipos_usuarios_id" id="tipos_usuarios_id" value="<?=$tipos_usuarios_id?>" />
                                    </div>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Page Content Ends -->
<!-- ================== -->
