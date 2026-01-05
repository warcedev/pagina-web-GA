<div class="wraper container-fluid">

  <div class="panel panel-default p-0 m-t-20">
    <div class="panel-body p-0">
        <ul class="nav nav-tabs profile-tabs">

            <li class="active"><a data-toggle="tab" href="#dashboard"><span id="tab-portada"><?=$tabPortada->value?></span></a></li>

        </ul>
        <?//var_dump($this->session->userdata())?>
        <div class="tab-content m-0">

            <div id="dashboard" class="tab-pane active">
              <!-- Slider/ Eventos y Cumpleaños -->
              <div class="row">

                  <div class="col-md-6"></div>
                  <div class="col-md-6"></div>

                  <div class="col-md-6">

                      <!-- agenda -->
                      <div id="calendar"></div>
                      <!-- /agenda -->
                      <button class="btn btn-info btn-sm" style="display:none;" id="foto">Click me</button>
                  </div>
                  <div class="col-md-6">

                      <form class="form-horizontal" id="frmMensaje" role="form" enctype="multipart/form-data" method="POST" action="<?=base_url()?>cms/mensajes/enviarmensaje">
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
                                      <label class="col-md-2 control-label text-left">Asunto</label>
                                      <div class="col-md-10">
                                          <input type="text" name="asunto" class="form-control">
                                      </div>
                                  </div>

                                  <div class="form-group m-b-0">
                                      <div class="col-md-12">
                                          <textarea class="summernote m-b-0" id="text" name="text"></textarea>
                                      </div>
                                  </div>



                              </div> <!-- panel -body -->
                          </div> <!-- panel -->
                      </form>

                  </div>

              </div>  <!-- End row -->
            </div>
            <div id="institucional" class="tab-pane">
              <div class="profile-desk">

                  <!-- carousel -->
                  <div id="slider-institucional" class="owl-carousel">
                      <?php foreach($galInstitucional as $item): ?>
                          <div class="item">
                              <img class="img-responsive" src="<?=$media?>galerias/<?=$item->src?>">
                          </div>
                      <?php endforeach; ?>
                  </div>
                  <!-- /carousel -->

                  <div class="tabs-vertical-env">
                      <ul class="nav tabs-vertical">
                          <?php $activo = false; ?>
                          <?php foreach($about as $item):?>
                              <?php $classActive=''; ?>
                              <?php if(!$activo){ $classActive='active'; $activo=true; } ?>
                              <li class="<?=$classActive?>">
                                  <a href="#tab-<?=$item->id?>" data-toggle="tab" aria-expanded="true">
                                      <i class="fa fa-chevron-right" aria-hidden="true"></i>
                                      <?=$item->titulo?>
                                  </a>
                              </li>
                          <?php endforeach; ?>

                      </ul>
                      <div class="tab-content">
                          <?php $activo = false; ?>
                          <?php foreach($about as $item):?>
                              <?php $classActive=''; ?>
                              <?php if(!$activo){ $classActive='active'; $activo=true; } ?>
                              <div class="tab-pane <?=$classActive?>" id="tab-<?=$item->id?>">
                                  <div><?=$item->texto?></div>
                              </div>
                          <?php endforeach; ?>
                      </div>
                  </div>
              </div>

            </div>
        </div>
    </div>
  </div>


</div>

<!-- Page Content Ends -->
<!-- ================== -->
