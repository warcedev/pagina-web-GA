<!-- Page Content Start -->
<!-- ================== -->

<div class="wraper container-fluid">
    <div class="page-title"> <h3 class="title m-t-20"><?=ucfirst($modulo)?></h3> </div>

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <?php $galeria = array2Object($data); ?>
                    <h3 class="panel-title">Ver <?=$galeria->titulo?></h3>
                </div>
                <div class="panel-body">
                    <form>
                        <div class="form-group">
                            <?=renderGallery($archivos,"",$tipo,false)?>
                        </div>
                        <div class="form-group">
                            <a class="btn btn-inverse" href="<?=base_url().$base_modulo?>">volver</a>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>

</div>

<!-- Page Content Ends -->
<!-- ================== -->
