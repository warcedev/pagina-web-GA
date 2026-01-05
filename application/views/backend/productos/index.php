<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid">

    <!--<div class="page-title"> <h3 class="title m-t-20"><?/*=ucfirst($modulo)*/?></h3> </div>-->

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12 m-t-10">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#datos" data-toggle="tab" aria-expanded="true">
                        <span class="visible-xs"><i class="fa fa-table"></i></span>
                        <span class="hidden-xs">Productos</span>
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
                            <div class="row">
                                <div class="col-xs-4 col-sm-2">
                                    <a class="btn btn-primary fw m-b-10" id="btnOrder" href="javascript:;"><i class="fa fa-sort"></i> Ordenar</a>
                                </div>
                            </div>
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

                                <!-- nombre,codigo -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="nombre">Nombre</label>
                                    <div class="col-md-4">
                                        <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Nombre" value="">
                                    </div>
                                    <label class="col-md-2 control-label" for="codigo">Código</label>
                                    <div class="col-md-4">
                                        <input type="text" id="codigo" name="codigo" class="form-control" placeholder="Código" value="">
                                    </div>
                                </div>

                                <!-- precio,moneda -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="precio">Precio(Costo)</label>
                                    <div class="col-md-4">
                                        <input type="text" id="precio" name="precio" class="form-control" placeholder="Precio" value="">
                                    </div>
                                    <label class="col-md-2 control-label" for="monedas_id">Moneda</label>
                                    <div class="col-md-4">
                                        <select id="monedas_id" name="monedas_id" class="form-control fw">
                                            <?php foreach($monedas as $d): ?>
                                                <option value="<?=$d->id?>"><?=$d->simbolo," - ",$d->desc?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- proveedor,unidad de medida -->
                                <div class="form-group">
                                    <!-- proveedor -->
                                    <label class="col-md-2 control-label" for="proveedor_id">Proveedor</label>
                                    <div class="col-md-4">
                                        <select id="proveedor_id" name="proveedor_id" class="form-control fw">
                                            <?php foreach($proveedores as $d): ?>
                                                <option value="<?=$d->id?>"><?=$d->nombre?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <!-- unidades_medidas_id -->
                                    <label class="col-md-2 control-label" for="unidades_medidas_id">Unidad de Medida</label>
                                    <div class="col-md-4">
                                        <select id="unidades_medidas_id" name="unidades_medidas_id" class="form-control fw">
                                            <?php foreach($uMedidas as $d): ?>
                                                <option value="<?=$d->id?>"><?=$d->descripcion?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- precargar -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label p-t-0" for="precargar">Precargar en pedido</label>
                                    <div class="col-md-2">
                                        <input type="checkbox" class="toggle-field" data-offstyle="info" data-onstyle="primary" name="precargar" id="precargar" value="S" />
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" id="orden" name="orden" class="form-control" placeholder="Peso / Orden" value="">
                                    </div>
                                    <label class="col-md-2 control-label" for="tipo">Tipo</label>
                                    <div class="col-md-4">
                                        <select id="tipo" name="tipo" class="form-control fw">
                                            <?php  foreach($tiposProd as $key => $t): ?>
                                                <option value="<?=$key?>"><?=$t?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>


                                <!-- buscar-tag -->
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
                                        
                                         </div>
                                    </div>
                                </div>


                                <!-- descripcion -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label">Descripción</label>
                                    <div class="col-md-10">
                                        <textarea class="summernote" id="descripcion" name="descripcion"></textarea>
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
