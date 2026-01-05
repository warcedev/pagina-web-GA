<div class="container-fluid">
  <div class="row">
    <div class="container d-none d-sm-none d-md-none d-lg-block">
      <a class="logo scroll d-none" href="<?=$tpl?>">
        <img src="<?=$tpl?>img/logo.png" width="140" class="img-fluid">
      </a>
    </div>
    <div class="container-fluid top-bar-adress">
      <div class="container">
        <div class="mg-top-bar text-right">
            Tel.: +595 21 604 960 - Prof. Emiliano Gómez Ríos 1255 casi Narciso Colmán
        </div>
      </div>
    </div>
      <nav class="navbar navbar-expand-lg navbar-light fixed-top goTop inner" id="mainNav">
        <div class="container">
          <a href="<?=base_url()?>" class="navbar-brand scroll show">
            <img src="<?=$tpl?>img/logo.png" width="90">
          </a>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon">   
                <i class="fas fa-bars"></i>
            </span>
          </button>

          <div class="mg-menu collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
              <li class="nav-item">
                <a class="nav-link scroll" href="<?=base_url()?>">Inicio <span class="sr-only">(current)</span></a>
              </li>
              <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle scroll" href="#" data-bs-toggle="dropdown">Nosotros</a>
                  <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                      <a class="dropdown-item" href="<?=base_url('empresa')?>">Empresa</a>
                      <a class="dropdown-item" href="#">Quiénes somos</a>
                      <a class="dropdown-item" href="<?=base_url('calidad')?>">Capacidad</a>
                      <a class="dropdown-item" href="<?=base_url('oficinas')?>">Oficinas</a>
                  </div>
              </li>
              <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle scroll" href="#" data-bs-toggle="dropdown">Servicios</a>
                  <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                      <a class="dropdown-item" href="#">Construcciones industriales</a>
                      <a class="dropdown-item" href="#">Construcciones civiles</a>
                      <a class="dropdown-item" href="#">Gerenciamiento de obras</a>
                      <a class="dropdown-item" href="#">Otros servicios</a>
                  </div>
              </li>
              <li class="nav-item">
                <a class="nav-link scroll" href="<?=base_url('proyectos')?>">Obras</a>
              </li>
              <li class="nav-item">
                <a class="nav-link scroll" href="<?=base_url()?>#contacto">Contacto</a>
              </li>
            </ul>
          </div>
        </div>
      </nav>
      
  </div>
</div>