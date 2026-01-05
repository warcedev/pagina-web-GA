<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid">
    <div class="page-title">
        <h3 class="title m-t-20"><?=ucfirst($modulo)?></h3>
    </div>

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12">
            <form class="form-horizontal p-0 dropzone" role="form" enctype="multipart/form-data" method="post" action="<?=base_url().$base_modulo?>/editar/<?=$id?>">

                <ul class="nav nav-tabs">
                    <li class="active">
                        <a href="#datos" data-toggle="tab" aria-expanded="true">
                            <span class="visible-xs"><i class="fa fa-table"></i></span>
                            <span class="hidden-xs">Editar datos</span>
                        </a>
                    </li>
                    <li class="">
                        <a href="#permisos" data-toggle="tab" aria-expanded="false">
                            <span class="visible-xs"><i class="fa fa-newspaper-o"></i></span>
                            <span class="hidden-xs">Permisos</span>
                        </a>
                    </li>
                </ul>

                <div class="tab-content m-b-0">
                    <!-- tab-datos -->
                    <div class="tab-pane active" id="datos">

                        <div class="form-group">
                            <label class="col-md-2 control-label" for="nombre">Nombre</label>
                            <div class="col-md-4">
                                <?php $value = (set_value('nombre'))?set_value('nombre'):$data['nombre']; ?>
                                <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Nombre" value="<?=$value?>">
                            </div>
                            <label class="col-md-2 control-label" for="apellido">Apellido</label>
                            <div class="col-md-4">
                                <?php $value = (set_value('apellido'))?set_value('apellido'):$data['apellido']; ?>
                                <input type="text" id="apellido" name="apellido" class="form-control" placeholder="Apellido" value="<?=$value?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="email">Email</label>
                            <div class="col-md-4">
                                <?php $value = (set_value('email'))?set_value('email'):$data['email']; ?>
                                <input type="text" id="email" name="email" class="form-control" placeholder="Email" value="<?=$value?>">
                            </div>
                            <label class="col-md-2 control-label">Fecha</label>
                            <div class="col-md-4">
                                <div class="input-group">
                                    <?php $value = (set_value('fecha_nacimiento'))?set_value('fecha_nacimiento'):$data['fecha_nacimiento']; ?>
                                    <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" value="<?=formatoFecha($value)?>" id="fecha_nacimiento" name="fecha_nacimiento">
                                    <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="telefono">Teléfono</label>
                            <div class="col-md-4">
                                <?php $value = (set_value('telefono'))?set_value('telefono'):$data['telefono']; ?>
                                <input type="text" id="telefono" name="telefono" class="form-control" placeholder="Teléfono" value="<?=$value?>">
                            </div>
                            <label class="col-md-2 control-label" for="movil">Celular</label>
                            <div class="col-md-4">
                                <?php $value = (set_value('movil'))?set_value('movil'):$data['movil']; ?>
                                <input type="text" id="movil" name="movil" class="form-control" placeholder="Celular" value="<?=$value?>">
                            </div>
                        </div>

                        <?php if (isset($atributos) and is_array($atributos)): $col = 0?>
                        <hr>
                        <div class="form-group">
                            <?php foreach ($atributos as $a) {?>
                                <?php $value = (isset($atributos_usuario[$a['id']]))?$atributos_usuario[$a['id']]:''; ?>
                                <label class="col-md-2 control-label" for="<?=$a['nombre']?>"><?=getAttrName($a['nombre'])?></label>
                                <div class="col-md-4 m-b-15">

                                    <?php switch ($a['tipo']) {
                                        case '1':?>
                                            <input type="text" id="<?=$a['nombre']?>" name="atributo[<?=$a['id']?>]" class="form-control" placeholder="<?=getAttrName($a['nombre'])?>" value="<?=$value?>">
                                            <?php break;
                                        case '2':?>
                                            <div class="input-group">
                                                <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" id="<?=$a['nombre']?>" name="atributo[<?=$a['id']?>]" value="<?=$value?>">
                                                <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                            </div>
                                            <?php break;
                                        case '3':?>
                                            <div class="input-group">
                                                <div class="bootstrap-timepicker "><input type="text" class="form-control timepicker" value="<?=$value?>" placeholder="hh:mm" id="from-when" name="atributo[<?=$a['id']?>]" id="<?=$a['nombre']?>"></div>
                                                <span class="input-group-addon"><i class="glyphicon glyphicon-time"></i></span>
                                            </div>
                                            <?php break;
                                        default:
                                            # code...
                                            break;
                                    }?>

                                </div>
                            <?php }?>
                        </div>
                        <hr>
                        <?php endif;?>

                        <div class="form-group">
                            <label class="col-md-2 control-label" for="departamento">Departamento</label>
                            <div class="col-md-4">
                                <?php $value = (isset($departamentos_usuario))?$departamentos_usuario:array(); ?>
                                <select id="departamento" name="departamento" class="form-control fw simple-select2">
                                    <?php foreach($dptos as $d): $selected=(in_array($d->id,$value))?'selected':'' ?>
                                        <option value="<?=$d->id?>" <?=$selected?> ><?=$d->name?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <label class="col-md-2 control-label" for="tipos_usuarios_id">Tipo de Usuario</label>
                            <div class="col-md-4">
                                <?php $value = (set_value('tipos_usuarios_id'))?set_value('tipos_usuarios_id'):$data['tipos_usuarios_id']; ?>
                                <select id="tipos_usuarios_id" name="tipos_usuarios_id" class="form-control fw simple-select2">
                                    <?php foreach($tiposUsuarios as $d): $selected=($d->id == $value)?'selected':'' ?>
                                        <option value="<?=$d->id?>" <?=$selected?> ><?=$d->descripcion?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="modulos">Módulos</label>
                            <div class="col-md-10">
                                <select id="modulos" name="modulos[]" multiple class="form-control fw">
                                    <?php foreach($modulos_usuario as $m):  $selected = ($m->leer == 'S')? "selected": '' ;?>
                                        <option value="<?=$m->id?>" <?=$selected?> ><?=$m->descripcion?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label" for="usuario">ID Usuario (login)</label>
                            <div class="col-md-4">
                                <?php $value = (set_value('login'))?set_value('login'):$data['login']; ?>
                                <input type="text" id="usuario" name="usuario" class="form-control" placeholder="Usuario / Login" value="<?=$value?>">
                            </div>
                            <label class="col-md-2 control-label" for="clave">Password</label>
                            <div class="col-md-4">
                                <input type="password" id="clave" name="clave" class="form-control" placeholder="Password / Clave de acceso">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label">Imágenes</label>
                            <div class="col-md-10 dropzone">
                                <input id="archivos" name="archivos[]" type="file" class="file-loading">
                            </div>
                        </div>

                    </div>
                    <!-- /tab-datos -->

                    <!-- tab-modulos -->
                    <div class="tab-pane" id="permisos">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Módulo</th>
                                    <th>Leer</th>
                                    <th>Crear</th>
                                    <th>Eliminar</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                    
                                <?php foreach($modulos_usuario as $m): ?>
                                <tr>
                                    <td><?=$m->descripcion?></td>
                                    <td>
                                        <input type="checkbox" data-offstyle="info" data-onstyle="primary" class="toggle" name="leer[<?=$id?>][<?=$m->id?>]" value="<?=$m->leer?>" <?=($m->leer === 'S')?'checked':''?> />
                                    </td>
                                    <td>
                                        <input type="checkbox" data-offstyle="info" data-onstyle="primary" class="toggle" name="crear[<?=$id?>][<?=$m->id?>]" value="<?=$m->crear?>" <?=($m->crear === 'S')?'checked':''?> />
                                    </td>
                                    <td>
                                        <input type="checkbox" data-offstyle="primary" data-onstyle="primary" class="toggle" name="borrar[<?=$id?>][<?=$m->id?>]" value="<?=$m->borrar?>" <?=($m->crear === 'S')?'checked':''?>  />
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <tr>
                                    <td>Administrador de departamento</td>
                                    <td colspan="3">
                                        <input type="checkbox" data-offstyle="info" data-onstyle="primary" class="toggle" name="admindpto" value="S" <?=($adm === 'S')?'checked':''?> />
                                    </td>
                                </tr>
                                    
                            </tbody>
                        </table>
                    </div>
                    <!-- /tab-modulos -->

                </div>
                <div class="form-group">
                    <div class="row m-0">
                        <div class="col-lg-12 p-15 m-0">
                            <input type="hidden" id="id" name="id" value="<?=$id?>" />
                            <button class="btn btn-inverse" type="submit">Guardar</button>
                            <a class="btn btn-default" href="<?=base_url().$base_modulo?>">Cancelar</a>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>


</div>

<!-- Page Content Ends -->
<!-- ================== -->