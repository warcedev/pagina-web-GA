<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid">

    <!--<div class="page-title"><h3 class="title m-t-20"><?/*=ucfirst($modulo)*/?></h3></div>-->

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12 m-t-10">

            <!-- Article viewer -->
            <div class="panel panel-default">
                <div class="panel-body">
                <div class="col-sm-12">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="btn-toolbar" role="toolbar">
                                    <div class="btn-group">
                                        <a href="<?=base_url().$base_modulo?>" class="btn btn-success m-r-5"><i class="fa fa-fw fa-level-up fa-rotate-270"></i></a>
                                        <button type="button" class="btn btn-success"><i class="fa fa-trash-o"></i></button>
                                    </div>
                                    
                                    
                                </div> <!-- btn-toolbar -->
                            </div> <!-- end col -->
                        </div> <!-- end row -->
                        

                        <!-- Message -->
                        <div class="panel panel-default m-t-20">
                            <div class="panel-heading"> 
                                <h3 class="panel-title"><?=$mensaje->asunto?></h3> 
                            </div>
                            <div class="panel-body">

                                <div class="media m-b-30 ">
                                    <a href="#" class="pull-left">
                                        <img alt="" src="<?=$mensaje->de->avatar?>" class="media-object thumb-sm">
                                    </a>
                                    <div class="media-body">
                                        <span class="media-meta pull-right"><?=$mensaje->hora?></span>

                                        <h4 class="text-primary m-0"><?=$mensaje->de->nombre?></h4>
                                        <small class="text-muted"></small>
                                    </div>
                                </div> <!-- media -->

                                <?=$mensaje->texto?>
                                
                                <?=renderGallery($mensaje->adjuntos,"Archivos adjuntos",$modulo,false)?>
                            
                            </div> <!-- panel-body -->
                        </div> <!-- End panel -->
                        <!-- End message -->

                        <!-- Replay
                        <div class="panel panel-default">
                            <div class="panel-body">
                                <div class="media">
                                    <div class="media-body">
                                        <textarea class="wysihtml5 form-control" rows="10" placeholder="Responder mensaje"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Replay -->

                    </div> <!-- Col-->
                </div>
            </div> <!-- End panel -->
            <!-- End article viewer -->

        </div>

    </div>

</div>

<!-- Page Content Ends -->
<!-- ================== -->
