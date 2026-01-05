<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid">

    <!--<div class="page-title"><h3 class="title m-t-20"><?/*=ucfirst($modulo)*/?></h3></div>-->

    <!-- nuevo-mensaje -->
    <div class="row">

        <div class="col-md-12 m-t-10">
            <form class="form-horizontal" role="form" enctype="multipart/form-data" method="POST" action="<?=base_url()?>cms/mensajes/enviarmensaje">
            <div class="row m-0">
                <div class="col-lg-12 p-0">
                    <div class="btn-toolbar m-0" role="toolbar">
                        <div>
                            <button class="btn btn-success"> <span>Enviar</span> <i class="fa fa-send m-l-10"></i> </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="panel panel-default m-t-20">
                <div class="panel-body p-t-20">

                    <div class="form-group">
                        <label class="col-md-1 control-label">Para</label>
                        <div class="col-md-11">
                            <select id="to" name="to[]" multiple class="form-control "></select>
                        </div>
                    </div>
                    <div class="form-group">

                        <label class="col-md-1 control-label">CC</label>
                        <div class="col-md-5">
                            <select id="cc" name="cc[]" multiple placeholder="cc" class="form-control "></select>
                        </div>
                        <label class="col-md-1 control-label">BCC</label>
                        <div class="col-md-5">
                            <select id="bcc" name="bcc[]" multiple placeholder="bcc" class="form-control "></select>
                        </div>

                    </div>
                    <div class="form-group">
                        <label class="col-md-1 control-label">Asunto</label>
                        <div class="col-md-11">
                            <input type="text" name="asunto" class="form-control">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="col-md-12">
                            <textarea class="summernote m-b-0" id="text" name="text"></textarea>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-md-12 dropzone">
                            <input id="archivos" name="archivos[]" type="file" multiple class="file-loading">
                        </div>
                    </div>

                </div> <!-- panel -body -->
            </div> <!-- panel -->
            </form>
        </div>

    </div>

</div>

<!-- Page Content Ends -->
<!-- ================== -->
