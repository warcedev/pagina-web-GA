<!-- modal parametro -->
<div id="mdl-parametro" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="<?=base_url()?>cms/opciones/nuevo">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title">Crear opción / parámetro</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name" class="control-label">Nombre</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Nombre de la opción">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="value" class="control-label">Valor</label>
                            <input type="text" class="form-control" id="value" name="value" placeholder="Valor de la opción">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-white" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-info">Guardar</button>
            </div>
            </form>
        </div>
    </div>
</div><!-- /.modal -->

<!-- modal tipo campo -->
<div id="mdl-tipo-campo" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="<?=base_url()?>cms/servicios/nuevoTipo">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title">Crear tipo de campo</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name" class="control-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre del tipo de campo">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group no-margin">
                            <label for="codigo" class="control-label">Código de campo</label>
                            <textarea class="form-control autogrow" id="codigo" placeholder="<código>"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-white" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-info">Guardar</button>
            </div>
            </form>
        </div>
    </div>
</div><!-- /.modal -->

<!-- modal atributos campo -->
<div id="mdl-atributos" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title">Atributos del campo</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="fieldLabel" class="control-label">Etiqueta</label>
                            <input type="text" class="form-control" id="fieldLabel" name="fieldLabel" placeholder="Etiqueta del campo">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="fieldName" class="control-label">Nombre del campo</label>
                            <input type="text" class="form-control" id="fieldName" name="fieldName" placeholder="Nombre del campo">
                        </div>
                    </div>
                    <div class="col-md-12"><hr></div>
                    <div class="col-md-12 field" >
                        
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-white" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-info" id="btnSave">Aplicar cambios</button>
            </div>
            
        </div>
    </div>
</div><!-- /.modal -->

<!-- modal atributo extra -->
<div id="mdl-atributo" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="<?=base_url()?>cms/atributos/nuevo">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title">Crear atributo extra</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="name" class="control-label">Nombre</label>
                            <input type="text" class="form-control" id="name" name="nombre" placeholder="Nombre del atributo">
                        </div>
                        <div class="form-group">
                            <label class="control-label" for="tipo">Tipo</label>
                                <div class="">
                                    <select class="form-control fw" id="tipo" name="tipo">
                                        <option   value="1" selected="selected">Texto</option>
                                        <option value="2">Fecha</option>
                                        <option value="3">Hora</option>
                                    </select>
                                </div>
                        </div>
                    </div>
                    
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-white" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-info">Guardar</button>
            </div>
            </form>
        </div>
    </div>
</div><!-- /.modal -->

<!-- modal estados -->
<div id="con-close-modal2" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="<?=base_url()?>cms/estados/nuevo">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title">Crear Estados</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name" class="control-label">Estado</label>
                            <input type="text" class="form-control" id="estado" name="nombre" placeholder="Nombre del estado">
                        </div>
                    </div>
                    
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-info">Guardar</button>
            </div>
            </form>
        </div>
    </div>
</div><!-- /.modal -->

<!-- modal parametro -->
<div id="mdl-lote" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="<?=base_url()?>cms/productos/agregarLote">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title">Agregar Lote</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name" class="control-label">Lote</label>
                            <input type="text" class="form-control" id="lote" name="lote" placeholder="Lote">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name" class="control-label">Cantidad</label>
                            <input type="text" class="form-control" id="cantidad" name="cantidad" placeholder="Cantidad">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="value" class="control-label">Fecha Vencimiento</label>
                        <div class="input-group">
                            <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" value="" id="vencimiento" name="vencimiento">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                        </div>
                    </div>
                    <input type="hidden" id="productos_id" name="productos_id" value="">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-white" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-info">Guardar</button>
            </div>
            </form>
        </div>
    </div>
</div><!-- /.modal -->

<!-- modal estante -->
<div id="mdl-estante" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="<?=base_url()?>cms/estantes/nuevo">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h4 class="modal-title">Crear estante</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name" class="control-label">Nombre</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre de la opción">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="col-md-2 control-label" for="iid">Deposito</label>
                            <select id="depositos_id" name="depositos_id" class="form-control fw">
                                <?php foreach($depositos as $d): ?>
                                    <option value="<?=$d->id?>"><?=$d->descripcion?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="filas" class="control-label">Filas</label>
                                <input type="text" class="form-control" id="filas" name="filas" placeholder="Nro. de filas en el estante">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="columnas" class="control-label">Columnas</label>
                                <input type="text" class="form-control" id="columnas" name="columnas" placeholder="Espacios por fila en el estante">
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-white" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-info">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div><!-- /.modal -->

<!-- modal contenedor -->
<div id="mdl-contenedor" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="<?=base_url()?>cms/estantes/editarContenedor">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h4 class="modal-title">Editar Contenedor</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="etiqueta" class="control-label">Etiqueta</label>
                                <input type="text" class="form-control" id="etiqueta" name="etiqueta" placeholder="Etiqueta del contenedor">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="Estante" class="control-label">Estante</label>
                                <input type="text" class="form-control" id="estante" name="estante" placeholder="Estante" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="x" class="control-label">Ubicación (Fila)</label>
                                <input type="text" class="form-control" id="x" name="x" placeholder="Nro de Fila" readonly>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="y" class="control-label">Ubicación (Box)</label>
                                <input type="text" class="form-control" id="y" name="y" placeholder="Box" readonly>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="limite" class="control-label">Capacidad</label>
                                <input type="text" class="form-control" id="limite" name="limite" placeholder="Max. Items">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="items" class="control-label">Items</label>
                                <input type="text" class="form-control" id="items" name="items" placeholder="Nro. Items" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="activo" class="control-label">Activo</label>
                                <div>
                                    <input type="checkbox" class="toggle form-control" data-offstyle="info" data-onstyle="primary" id="activo" name="activo" value="S" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="id" id="id" value="" />
                    <button type="button" class="btn btn-white" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-info">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div><!-- /.modal -->

<!-- modal contenedor -->
<div id="mdl-contenedores" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-dialog-wide">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title">Seleccionar contenedor</h4>
            </div>
            <div class="modal-body">
                <div class="elements">

                </div>
            </div>
            <div class="modal-footer">
                <input type="hidden" name="id" id="id" value="" />
                <button type="button" class="btn btn-white" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-info">Guardar</button>
            </div>

        </div>
    </div>
</div><!-- /.modal -->

<!-- modal nuevo contenedor -->
<div id="mdl-nuevo-contenedor" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="<?=base_url()?>cms/estantes/nuevoContenedor" enctype="multipart/form-data">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h4 class="modal-title">Nuevo contenedor</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="etiqueta" class="control-label">Etiqueta</label>
                                <input type="text" class="form-control" id="etiqueta" name="etiqueta" placeholder="Etiqueta del contenedor">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="limite" class="control-label">Capacidad</label>
                                <input type="text" class="form-control" id="limite" name="limite" placeholder="Max. Items">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="x" class="control-label">Fila</label>
                                <input type="text" class="form-control" id="x" name="x" placeholder="Nro de Fila">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="y" class="control-label">Box</label>
                                <input type="text" class="form-control" id="y" name="y" placeholder="Nro. de Box">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="activo" class="control-label">Activo</label>
                                <div>
                                    <input type="checkbox" class="toggle" data-offstyle="info" data-onstyle="primary" id="activo" name="activo" value="S" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="estantes_id" id="estantes_id" value="" />
                    <button type="button" class="btn btn-white" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-info">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div><!-- /.modal -->

<!-- modal decimales -->
<div id="mdl-precision" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title">Establecer cantidad de decimales</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="number" class="form-control" id="valor" name="valor" min="<?=DEFAULT_MIN_FLOAT?>" max="<?=DEFAULT_MAX_FLOAT?>" placeholder="Introduzca un valor">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <input type="hidden" name="ref" id="ref" value="" />
                <button type="button" class="btn btn-white" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-info">Guardar</button>
            </div>
        </div>
    </div>
</div><!-- /.modal -->

<?php
if(isset($modulo)):
    if($modulo === 'pedidos'): ?>

<!-- modal paciente -->
<div id="mdl-paciente" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <form method="post" id="frmMdlPaciente" name="frmMdlPaciente" class="form-horizontal" enctype="multipart/form-data" action="<?=base_url()?>cms/usuarios/addUsuario">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title">Cargar paciente</h4>
            </div>
            <div class="modal-body">
                <!-- nombre, apellido -->
                <div class="form-group">
                    <label class="col-md-3 control-label" for="nombre">Nombre</label>
                    <div class="col-md-1">
                        <input type="text" id="prefijo" name="prefijo" class="form-control" placeholder="Ej. RN">
                    </div>
                    <div class="col-md-4">
                        <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Nombre">
                    </div>
                    <div class="col-md-4">
                        <input type="text" id="apellido" name="apellido" class="form-control" placeholder="Apellido">
                    </div>
                </div>

                <!-- telefono, celular -->
                <div class="form-group">
                    <label class="col-md-3 control-label" for="telefono">Teléfono</label>
                    <div class="col-md-5">
                        <input type="text" id="telefono" name="telefono" class="form-control" placeholder="Teléfono 1">
                    </div>
                    <div class="col-md-4">
                        <input type="text" id="telefono_1" name="telefono_1" class="form-control" placeholder="Teléfono 2">
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label" for="telefono">Celulares</label>
                    <div class="col-md-5">
                        <input type="text" id="telefono_2" name="telefono_2" class="form-control" placeholder="Celular 1">
                    </div>
                    <div class="col-md-4">
                        <input type="text" id="movil" name="movil" class="form-control" placeholder="Celular 2">
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label" for="tipo_paciente">Tipo Paciente</label>
                    <div class="col-md-3">
                        <select name="tipo_persona" class="form-control fw select2" id="tipo_paciente">
                            <option value="1">Neonatal</option>
                            <option value="2">Adulto</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control" id="codigo_fnd" name="codigo_fnd" placeholder="Código de fundación">
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label" for="fecha_nacimiento">Fecha de Nacimiento</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" id="fecha_nacimiento" name="fecha_nacimiento">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                        </div>
                    </div>
                    <div class="col-md-4">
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
                    <div class="form-group atributos">
                        <?foreach ($atributos as $a) {?>

                            <label class="col-md-2 control-label" for="<?=$a['nombre']?>"><?=getAttrName($a['nombre'])?></label>
                            <div class="col-md-4 m-b-15">

                                <?switch ($a['tipo']) {
                                    case '1':?>
                                        <input type="text" id="<?=$a['nombre']?>" name="atributo[<?=$a['id']?>]" class="form-control" placeholder="<?=getAttrName($a['nombre'])?>" data-id="<?=$a['id']?>">
                                        <?    break;
                                    case '2':?>
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" id="<?=$a['nombre']?>" name="atributo[<?=$a['id']?>]" data-id="<?=$a['id']?>">
                                            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                                        </div>
                                        <?    break;
                                    case '3':?>
                                        <div class="input-group">
                                            <div class="bootstrap-timepicker "><input type="text" class="form-control timepicker" placeholder="hh:mm" id="from-when" name="atributo[<?=$a['id']?>]" id="<?=$a['nombre']?>" data-id="<?=$a['id']?>"></div>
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
            <div class="modal-footer">
                <div class="row">
                    <div class="col-sm-8 msg-alert">
                    </div>
                    <div class="col-sm-4">
                        <input type="hidden" id="tipos_usuarios_id" name="tipos_usuarios_id" value="<?=$tipo_paciente?>">
                        <button type="button" class="btn btn-white" data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-info submit">Guardar</button>
                    </div>
                </div>
                
            </div>
        </div>
        </form>
    </div>
</div><!-- /.modal -->

<!-- modal institucion -->
<div id="mdl-institucion" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <form method="post" id="frmMdlInstitucion" name="frmMdlInstitucion" class="form-horizontal" enctype="multipart/form-data" action="<?=base_url()?>cms/usuarios/addUsuario">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h4 class="modal-title">Cargar institución</h4>
                </div>
                <div class="modal-body">
                    <!-- nombre, email -->
                    <div class="form-group">
                        <label class="col-md-2 control-label" for="nombre">Denominación</label>
                        <div class="col-md-4">
                            <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Nombre de la empresa / proveedor">
                        </div>
                        <label class="col-md-2 control-label" for="email">Email</label>
                        <div class="col-md-4">
                            <input type="text" id="email" name="email" class="form-control" placeholder="Email">
                        </div>
                    </div>

                    <!-- ruc, ciudad -->
                    <div class="form-group">
                        <label class="col-md-2 control-label" for="ruc">RUC</label>
                        <div class="col-md-4">
                            <input type="text" id="ruc" name="ruc" class="form-control" placeholder="RUC">
                        </div>
                        <label class="col-md-2 control-label" for="ciudades_id">Ciudad</label>
                        <div class="col-md-4">
                            <select id="ciudades_id" name="ciudades_id" class="form-control fw select2">
                                <option value="">Seleccionar ciudad</option>
                                <?php foreach($ciudades as $d): ?>
                                    <option value="<?=$d->id?>"><?=$d->name?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- direccion -->
                    <div class="form-group">
                        <label class="col-md-2 control-label" for="direccion">Dirección</label>
                        <div class="col-md-10">
                            <input type="text" id="direccion" name="direccion" class="form-control" placeholder="Dirección del proveedor">
                        </div>
                    </div>

                    <!-- telefono, celular -->
                    <div class="form-group">
                        <label class="col-md-2 control-label" for="telefono">Teléfono</label>
                        <div class="col-md-4">
                            <input type="text" id="telefono" name="telefono" class="form-control" placeholder="Teléfono 1" />
                        </div>
                        <label class="col-md-2 control-label" for="movil">Celular</label>
                        <div class="col-md-4">
                            <input type="text" id="telefono_1" name="telefono_1" class="form-control" placeholder="Teléfono 2" />
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-2 control-label" for="telefono_2">Teléfono</label>
                        <div class="col-md-4">
                            <input type="text" id="telefono_2" name="telefono_2" class="form-control" placeholder="Teléfono 3" />
                        </div>
                        <label class="col-md-2 control-label" for="movil">Celular</label>
                        <div class="col-md-4">
                            <input type="text" id="movil" name="movil" class="form-control" placeholder="Celular" />
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-2 control-label">Archivos</label>
                        <div class="col-md-10 dropzone">
                            <input id="archivos" name="archivos[]" type="file" class="file-loading">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" id="tipos_usuarios_id" name="tipos_usuarios_id" value="<?=$tipo_institucion?>">
                    <button type="button" class="btn btn-white" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-info submit">Guardar</button>
                </div>
            </div>
        </form>
    </div>
</div><!-- /.modal -->

<!-- modal medico -->
<div id="mdl-medico" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <form method="post" id="frmMdlMedico" name="frmMdlMedico" class="form-horizontal" enctype="multipart/form-data" action="<?=base_url()?>cms/usuarios/addUsuario">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title">Cargar médico</h4>
            </div>
            <div class="modal-body">
                <!-- nombre, apellido -->
                <div class="form-group">
                    <label class="col-md-3 control-label" for="nombre">Nombre</label>
                    <div class="col-md-1">
                        <input type="text" id="prefijo" name="prefijo" class="form-control" placeholder="Ej. RN">
                    </div>
                    <div class="col-md-4">
                        <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Nombre">
                    </div>
                    <div class="col-md-4">
                        <input type="text" id="apellido" name="apellido" class="form-control" placeholder="Apellido">
                    </div>
                </div>

                <!-- telefono, celular -->
                <div class="form-group">
                    <label class="col-md-3 control-label" for="telefono">Teléfono</label>
                    <div class="col-md-5">
                        <div class="row">
                            <div class="col-sm-6"><input type="text" id="telefono" name="telefono" class="form-control" placeholder="Teléfono 1"></div>
                            <div class="col-sm-6"><input type="text" id="telefono_1" name="telefono_1" class="form-control" placeholder="Teléfono 2"></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="row">
                            <div class="col-sm-6"><input type="text" id="telefono_2" name="telefono_2" class="form-control" placeholder="Celular 1"></div>
                            <div class="col-sm-6"><input type="text" id="movil" name="movil" class="form-control" placeholder="Celular 2"></div>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label" for="registro_prof">Registro Profesional </label>
                    <div class="col-md-3">
                        <input type="text" id="registro_prof" name="registro_prof" class="form-control" placeholder="Registro Profesional" >
                    </div>
                    <label class="col-md-2 control-label" for="especialidad">Especialidad </label>
                    <div class="col-md-4 p-t-5">
                        <select class="select2 fw" name="especialidad" id="especialidad">
                            <option>Seleccionar la especialidad</option>
                            <?php
                            foreach($especialidades as $key => $val): ;
                                echo "<option value=\"$val\" >$val</option>";
                            endforeach;
                            ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label" for="fecha_nacimiento">Fecha de Nacimiento</label>
                    <div class="col-md-3">
                        <div class="input-group">
                            <input type="text" class="form-control datepicker" placeholder="dd/mm/yyyy" id="fecha_nacimiento" name="fecha_nacimiento">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                        </div>
                    </div>
                </div>
                
            </div>
            <div class="modal-footer">
                <div class="row">
                    <div class="col-sm-8 msg-alert">
                    </div>
                    <div class="col-sm-4">
                        <input type="hidden" id="tipos_usuarios_id" name="tipos_usuarios_id" value="<?=$tipo_medico?>">
                        <button type="button" class="btn btn-white" data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-info submit">Guardar</button>
                    </div>
                </div>
                
            </div>
        </div>
        </form>
    </div>
</div><!-- /.modal -->

<!-- modal copiar -->
<div id="mdl-copy" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
            <form method="post" id="frmCopiarPedidos" name="frmCopiarpedidos" class="form-horizontal" enctype="multipart/form-data" action="<?=base_url()?>cms/pedidos/copiar">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                        <h4 class="modal-title">Copiar Pedidos</h4>
                    </div>
                    <div class="modal-body">

                        <!-- produccion-adelantada? -->
                        <div class="form-group">
                            <label class="col-md-4 control-label">Producción adelantada</label>
                            <div class="col-sm-5">
                                <input type="checkbox" data-offstyle="info" data-onstyle="primary" id="cp_prod_adelantada" name="cp_prod_adelantada" value="S" />
                            </div>
                        </div>

                        <div class="form-group cp_fecha_pedido">
                            <label class="col-md-4 control-label">Fecha pedido</label>
                            <div class="col-md-4">
                                <input type="text" id="cp_fecha_pedido" name="cp_fecha_pedido" class="form-control datepicker" >
                            </div>
                        </div>

                        <div class="form-group cp_fecha adelantada_dias_off">
                            <label class="col-md-4 control-label">Fecha adelantada</label>
                            <div class="col-md-4">
                                <input type="text" id="cp_prod_adelantada_fecha" name="cp_prod_adelantada_fecha" class="form-control datepicker" >
                            </div>
                        </div>

                        <div class="form-group cp_dias adelantada_dias_off">
                            <label class="col-md-4 control-label">Día de producción</label>
                            <div class="col-md-8 p-t-10">
                                <label class="cr-styled">
                                    <input type="radio" name="cp_prod_adelantada_dias" value="DO">
                                    <i class="fa"></i> DO
                                </label>
                                <label class="cr-styled">
                                    <input type="radio" name="cp_prod_adelantada_dias" value="LU">
                                    <i class="fa"></i> LU
                                </label>
                                <label class="cr-styled">
                                    <input type="radio" name="cp_prod_adelantada_dias" value="MA">
                                    <i class="fa"></i> MA
                                </label>
                                <label class="cr-styled">
                                    <input type="radio" name="cp_prod_adelantada_dias" value="MI">
                                    <i class="fa"></i> MI
                                </label>
                                <label class="cr-styled">
                                    <input type="radio" name="cp_prod_adelantada_dias" value="JU">
                                    <i class="fa"></i> JU
                                </label>
                                <label class="cr-styled">
                                    <input type="radio" name="cp_prod_adelantada_dias" value="VI">
                                    <i class="fa"></i> VI
                                </label>
                                <label class="cr-styled">
                                    <input type="radio" name="cp_prod_adelantada_dias" value="SA">
                                    <i class="fa"></i> SA
                                </label>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <div class="row">
                            <div class="col-sm-8 msg-alert">
                            </div>
                            <div class="col-sm-4">
                                <input type="hidden" id="cp_pedidos" name="cp_pedidos" value="">
                                <button type="button" class="btn btn-white" data-dismiss="modal">Cancelar</button>
                                <button type="button" class="btn btn-info submit">Guardar</button>
                            </div>
                        </div>

                    </div>
                </div>
            </form>
        </div>
</div><!-- /.modal -->

<!-- modal seguimiento -->
<div id="mdl-seguimiento" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <form method="post" id="frmSeguimientosPedidos" name="frmSeguimientosPedidos" class="form-horizontal" enctype="multipart/form-data" action="<?=base_url()?>cms/pedidos/seguimiento">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h4 class="modal-title">Seguimiento de pedidos</h4>
                </div>
                <div class="modal-body">

                    <!-- estado -->
                    <div class="form-group m-0">
                        <label class="control-label m-b-10" for="sgm_estado">Estado</label>
                        <div>
                            <select id="sgm_estado" name="sgm_estado" class="form-control fw select2">
                                <option value="">Seleccione un estado</option>
                                <?php foreach($estados as $d): ?>
                                <option value="<?=$d->id?>"><?=$d->descripcion?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- observacion_seguimiento -->
                    <div class="form-group m-0">
                        <label class="control-label m-b-10">Observación</label>
                        <div>
                            <textarea class="summernote" id="sgm_texto_estado" name="sgm_texto_estado"></textarea>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col-sm-8 msg-alert">
                        </div>
                        <div class="col-sm-4">
                            <input type="hidden" id="sgm_pedidos" name="sgm_pedidos" value="">
                            <button type="button" class="btn btn-white" data-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-info submit">Guardar</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
</div><!-- /.modal -->

<?php
    endif;
endif;
?>