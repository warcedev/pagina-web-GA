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
                        <span class="hidden-xs">Formularios</span>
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

                                <!-- titulo -->
                                <div class="form-group">
                                    <label class="col-md-2 control-label" for="titulo">Titulo</label>
                                    <div class="col-md-10">
                                        <input type="text" id="titulo" name="titulo" class="form-control" placeholder="Titulo">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-md-11 pull-right">
                                        <div class="panel-heading">
                                            <h3 class="panel-title">Campos</h3>
                                        </div>
                                        <div class="panel-body">
                                            <div class="row">

                                                <div class="col-lg-12">
                                                    <div class="portlet"><!-- /primary heading -->
                                                        <div class="portlet-heading">
                                                            <h3 class="portlet-title text-dark text-uppercase">
                                                                Campo #1
                                                            </h3>
                                                            <div class="portlet-widgets">
                                                                <a href="javascript:;" data-toggle="reload"><i class="ion-refresh"></i></a>
                                                                <span class="divider"></span>
                                                                <a data-toggle="collapse" data-parent="#accordion1" href="#portlet1"><i class="ion-minus-round"></i></a>
                                                                <span class="divider"></span>
                                                                <a href="#" data-toggle="remove"><i class="ion-close-round"></i></a>
                                                            </div>
                                                            <div class="clearfix"></div>
                                                        </div>
                                                        <div id="portlet1" class="panel-collapse collapse in">
                                                            <div class="portlet-body">
                                                                <div class="row">
                                                                    <label class="col-md-2 control-label" for="nombrecampo[]">Nombre</label>
                                                                    <div class="col-md-2">
                                                                        <input type="text" id="nombrecampo[]" name="nombrecampo[]" class="form-control" placeholder="Titulo">
                                                                    </div>
                                                                    <label class="col-md-2 control-label" for="nombrecampo[]">Tipo</label>
                                                                    <div class="col-md-2">
                                                                        <select class="form-control" id="tipo" name="tipo[]">
                                                                            <option>1</option>
                                                                            <option>2</option>
                                                                            <option>3</option>
                                                                            <option>4</option>
                                                                            <option>5</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div> <!-- /Portlet -->
                                                    <div class="portlet"><!-- /primary heading -->
                                                        <div class="portlet-heading">
                                                            <h3 class="portlet-title text-dark text-uppercase">
                                                                Campo #2
                                                            </h3>
                                                            <div class="portlet-widgets">
                                                                <a href="javascript:;" data-toggle="reload"><i class="ion-refresh"></i></a>
                                                                <span class="divider"></span>
                                                                <a data-toggle="collapse" data-parent="#accordion1" href="#portlet1"><i class="ion-minus-round"></i></a>
                                                                <span class="divider"></span>
                                                                <a href="#" data-toggle="remove"><i class="ion-close-round"></i></a>
                                                            </div>
                                                            <div class="clearfix"></div>
                                                        </div>
                                                        <div id="portlet1" class="panel-collapse collapse in">
                                                            <div class="portlet-body">
                                                                
                                                            </div>
                                                        </div>
                                                    </div> <!-- /Portlet -->
                                                    <div class="portlet"><!-- /primary heading -->
                                                        <div class="portlet-heading">
                                                            <h3 class="portlet-title text-dark text-uppercase">
                                                                Campo #3
                                                            </h3>
                                                            <div class="portlet-widgets">
                                                                <a href="javascript:;" data-toggle="reload"><i class="ion-refresh"></i></a>
                                                                <span class="divider"></span>
                                                                <a data-toggle="collapse" data-parent="#accordion1" href="#portlet1"><i class="ion-minus-round"></i></a>
                                                                <span class="divider"></span>
                                                                <a href="#" data-toggle="remove"><i class="ion-close-round"></i></a>
                                                            </div>
                                                            <div class="clearfix"></div>
                                                        </div>
                                                        <div id="portlet1" class="panel-collapse collapse in">
                                                            <div class="portlet-body">
                                                                
                                                            </div>
                                                        </div>
                                                    </div> <!-- /Portlet -->

                                                </div>
                                            </div>
                                        </div>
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
