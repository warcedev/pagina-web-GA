<?php include 'header.php'; ?>
  <body>
    <?php include 'tpl/menu.php'; ?>
    <div class="container-fluid" id="clientes">
      <div class="container">
        <div class="col-xl-8 col-lg-8 col-md-12 offset-xl-3 offset-lg-3 offset-md-0">
      <div class="legends-internas text-center">
        <h1>Ofrecemos<span> herramientas de vanguardia y los recursos necesarios para que cada proyecto supere toda expectativa de calidad.</span></h1>
      </div>
      </div>
      </div>
    </div> 
    <section id="internas" class="container-fluid">
      <div class="container on">
        <h1 class="titulos text-center">Obras</h1>
        <div class="row obras">
          <div class="col-12 d-xl-none d-lg-block d-md-block d-sm-block" style="margin-bottom: 30px;">
          <ul class="nav nav-pills nav-justified" id="pills-tab" role="tablist">
            <li class="nav-item">
              <a class="nav-link active" id="edificios-tab" data-toggle="pill" href="#edificios" role="tab" aria-controls="edificios" aria-selected="true">Edificios en altura</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" id="obrasCom-tab" data-toggle="pill" href="#obrasCom" role="tab" aria-controls="obrasCom" aria-selected="false">Obras comerciales</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" id="residencias-tab" data-toggle="pill" href="#residencias" role="tab" aria-controls="residencias" aria-selected="false">Residencias y otros</a>
            </li>
          </ul>
          </div>
          <div class="col-xl-3 d-none d-xl-block">
            <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
              <a class="nav-link active" id="edificios-tab" data-toggle="pill" href="#edificios" role="tab" aria-controls="edificios" aria-selected="true">Edificios en altura</a>
              <a class="nav-link" id="obrasInd-tab" data-toggle="pill" href="#obrasInd" role="tab" aria-controls="obrasInd" aria-selected="false">Obras industriales</a>
              <a class="nav-link" id="obrasCom-tab" data-toggle="pill" href="#obrasCom" role="tab" aria-controls="obrasCom" aria-selected="false">Obras comerciales</a>
              <a class="nav-link" id="residencias-tab" data-toggle="pill" href="#residencias" role="tab" aria-controls="residencias" aria-selected="false">Residencias y otros</a>
            </div>
          </div>
          <div class="col-xl-9 col-md-12 col-sm-12">
            <div class="tab-content" id="v-pills-tabContent">
              <div class="tab-pane fade show active" id="edificios" role="tabpanel" aria-labelledby="edificios-tab">
                <div class="media">
                  <img src="img/favicon.jpg" class="align-self-start mr-3 img-fluid" alt="...">
                  <div class="media-body">
                    <h5 class="mt-0">Top-aligned media</h5>
                    <p>Cras sit amet nibh libero, in gravida nulla. Nulla vel metus scelerisque ante sollicitudin. Cras purus odio, vestibulum in vulputate at, tempus viverra turpis. Fusce condimentum nunc ac nisi vulputate fringilla. Donec lacinia congue felis in faucibus.</p>
                    <p>Donec sed odio dui. Nullam quis risus eget urna mollis ornare vel eu leo. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus.</p>
                  </div>
                </div>
                <div class="media">
                  <img src="img/favicon.jpg" class="align-self-start mr-3 img-fluid" alt="...">
                  <div class="media-body">
                    <h5 class="mt-0">Top-aligned media</h5>
                    <p>Cras sit amet nibh libero, in gravida nulla. Nulla vel metus scelerisque ante sollicitudin. Cras purus odio, vestibulum in vulputate at, tempus viverra turpis. Fusce condimentum nunc ac nisi vulputate fringilla. Donec lacinia congue felis in faucibus.</p>
                    <p>Donec sed odio dui. Nullam quis risus eget urna mollis ornare vel eu leo. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus.</p>
                  </div>
                </div>
                <div class="media">
                  <img src="img/favicon.jpg" class="align-self-start mr-3 img-fluid" alt="...">
                  <div class="media-body">
                    <h5 class="mt-0">Top-aligned media</h5>
                    <p>Cras sit amet nibh libero, in gravida nulla. Nulla vel metus scelerisque ante sollicitudin. Cras purus odio, vestibulum in vulputate at, tempus viverra turpis. Fusce condimentum nunc ac nisi vulputate fringilla. Donec lacinia congue felis in faucibus.</p>
                    <p>Donec sed odio dui. Nullam quis risus eget urna mollis ornare vel eu leo. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus.</p>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade" id="obrasInd" role="tabpanel" aria-labelledby="obrasInd-tab">...</div>
              <div class="tab-pane fade" id="obrasCom" role="tabpanel" aria-labelledby="obrasCom-tab">...</div>
              <div class="tab-pane fade" id="residencias" role="tabpanel" aria-labelledby="residencias-tab">...</div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <?php include 'footer.php'; ?>