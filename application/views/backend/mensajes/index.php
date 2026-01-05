<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid">

    <!--<div class="page-title"><h3 class="title m-t-20">Bandeja de entrada</h3></div>-->

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12 m-t-10">

            <div class="tab-content">
                <div class="tab-pane active" id="datos">
                    <!-- grilla-datos -->
                    <div class="panel panel-default">

                        <div class="panel-body">
                           <div class="col-md-12">
                                
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="btn-toolbar" role="toolbar">
                                            <div class="btn-group">
                                                <button type="button" id="btnDelete" class="btn btn-success"><i class="fa fa-trash-o"></i></button>
                                            </div>
                                            <div class="btn-group">
                                                <a href="<?=base_url()?>cms/mensajes/mensajenuevo"><button type="button" class="btn btn-success"><i class="fa fa-pencil"></i></button></a>
                                            </div>
                                            <div class="btn-group">
                                                <a href="<?=base_url()?>cms/grupos"><button type="button" class="btn btn-primary"><i class="fa fa-users"></i></button></a>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div> <!-- End row -->

                                <div class="panel panel-default m-t-20">
                                    <div class="panel-body">
                                        
                                        <form name="frmMensajes" id="frmMensajes" enctype="multipart/form-data" method="post" action="<?=base_url().$base_modulo?>/editarBandeja">
                                            
                                        <?=renderMessages($mensajes)?>
                                
                                        </form>
                                            
                                        <hr>
                                
                                        <div class="row">
                                            <div class="col-xs-7"> <!--Showing 1 - 20 of 289--> </div>
                                            <div class="col-xs-5">
                                                <div class="btn-group pull-right">
                                                  <button type="button" class="btn btn-default"><i class="fa fa-chevron-left"></i></button>
                                                  <button type="button" class="btn btn-default"><i class="fa fa-chevron-right"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                
                                    </div> <!-- panel body -->
                                </div> <!-- panel -->
                           </div>

                        </div>
                    </div>
                    <!-- /grilla-datos -->
                </div>

            </div>
        </div>

    </div>

</div>

<!-- Page Content Ends -->
<!-- ================== -->
