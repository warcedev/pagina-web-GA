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
                            <form class="form-horizontal p-20 dropzone" role="form" enctype="multipart/form-data" method="POST" action="<?=base_url("$base_modulo/nuevo")?>">

                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="nombre">Nombre</label>
                                    <div class="col-md-4">
                                        <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Nombre">
                                    </div>
                                    <label class="col-md-2 control-label" for="apellido">Apellido</label>
                                    <div class="col-md-4">
                                        <input type="text" id="apellido" name="apellido" class="form-control" placeholder="Apellido">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="email">Email</label>
                                    <div class="col-md-4">
                                        <input type="text" id="email" name="email" class="form-control" placeholder="Email">
                                    </div>
                                    <label class="col-md-2 control-label">Fecha de nacimiento</label>
                                    <div class="col-md-4">
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" id="fecha_nacimiento" name="fecha_nacimiento">
                                            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="telefono">Teléfono</label>
                                    <div class="col-md-4">
                                        <input type="text" id="telefono" name="telefono" class="form-control" placeholder="Teléfono">
                                    </div>
                                    <label class="col-md-2 control-label" for="movil">Celular</label>
                                    <div class="col-md-4">
                                        <input type="text" id="movil" name="movil" class="form-control" placeholder="Celular">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="departamento">Departamento</label>
                                    <div class="col-md-4">
                                        <select id="departamento" name="departamento" class="form-control fw select2">
                                        <?php foreach($dptos as $d): ?>
                                            <option value="<?=$d->id?>"><?=$d->name?></option>
                                        <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <label class="col-md-2 control-label" for="tipos_usuarios_id">Tipo de Usuario</label>
                                    <div class="col-md-4">
                                        <select id="tipos_usuarios_id" name="tipos_usuarios_id" class="form-control fw select2">
                                            <?php foreach($tiposUsuarios as $d): ?>
                                                <option value="<?=$d->id?>"><?=$d->descripcion?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="modulos">Módulos</label>
                                    <div class="col-md-10">
                                        <select id="modulos" name="modulos[]" multiple class="form-control fw select2"></select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="usuario">ID Usuario (login)</label>
                                    <div class="col-md-4">
                                        <input type="text" id="usuario" name="usuario" class="form-control" placeholder="Usuario / Login">
                                    </div>
                                    <label class="col-md-2 control-label" for="clave">Password</label>
                                    <div class="col-md-4">
                                        <input type="password" id="clave" name="clave" class="form-control" placeholder="Password / Clave de acceso">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-2 control-label">Avatar</label>
                                    <div class="col-md-10 dropzone">
                                        <input id="archivos" name="archivos[]" type="file" class="file-loading">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-lg-offset-2 col-lg-10">
                                        <button class="btn btn-inverse" type="submit">Guardar</button>
                                        <button class="btn btn-default" type="reset">Cancelar</button>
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
