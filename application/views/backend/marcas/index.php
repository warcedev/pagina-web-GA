<div class="wraper container-fluid">
    <div class="page-title">
        <h3 class="title m-t-20"><?=ucfirst($modulo)?></h3>
    </div>

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#datos" data-toggle="tab" aria-expanded="true">
                        <span class="visible-xs"><i class="fa fa-table"></i></span>
                        <span class="hidden-xs"><?=$modulo?></span>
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
                             <form class="form-horizontal p-20" role="form" enctype="multipart/form-data" method="post" action="<?=base_url($base_modulo.'/nuevo')?>">

                                 <div class="form-group">
                                     <label class="col-md-2 control-label" for="nombre">Nombre</label>
                                     <div class="col-md-4">
                                         <input type="text" id="nombre" name="nombre" class="form-control"
                                                placeholder="Nombre">
                                     </div>
                                 </div>
                                 <div class="form-group">
                                     <label class="col-md-2 control-label" for="descripcion">Descripción</label>
                                     <div class="col-md-10">
                                         <input type="text" id="descripcion" name="descripcion" class="form-control"
                                                placeholder="Descripción de la marca">
                                     </div>
                                 </div>
                                 <div class="form-group">
                                     <label class="col-md-2 control-label">Archivos</label>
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