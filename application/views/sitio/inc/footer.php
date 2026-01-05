        <footer class="container-fluid fixed-bottom">
          <div class="row">
             <div class="container-fluid copyright">
              <div class="container">
                  <div class="row">
                      <div class="col-xl-10 maps-footer" style="padding: 10px 0 10px 20px;">
                          <button type="button" data-toggle="modal" data-target=".bd-example-modal-lg">
                              <img src="<?=$tpl?>img/map-icon.svg" width="48">
                          </button>
                          &copy; Gómez Abente Construcciones. Todos los derechos reservados. Diseñado por DOSS Estudio.
                          Desarrollado por <a href="https://www.kanvaslab.com" target="_blank">KanvasLab</a>.
                      </div>
                      <div class="col-xl-2">
                          <a class="btn-social" href="https://www.facebook.com/gomezabente" target="_blank"><img src="<?=$tpl?>img/facebook.png" alt="Gomez Abente en Facebook" /></a>
                          <a class="btn-social" href="https://www.instagram.com/gomezabente.sa" target="_blank"><img src="<?=$tpl?>img/instagram.png" alt="Gomez Abente en Instagram" /></a>
                          <a class="btn-social" href="https://www.linkedin.com/company/g-mez-abente-s-a-" target="_blank"><img src="<?=$tpl?>img/linkedin.png" alt="Gomez Abente en Linkedin" /></a>
                      </div>
                  </div>
              </div>
             </div>
            </div>
        </footer>
    </div>

        <!-- jQuery first, then Popper.js, then Bootstrap JS -->
        <script src="<?=$tpl?>js/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"
                integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49"
                crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"
                integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy"
                crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/1.8.2/countUp.min.js"></script>
        <!--<script type="text/javascript" src="<?/*=$tpl*/?>js/ga.min.js"></script>-->
        <script type="text/javascript" src="<?=$tpl?>js/main.js"></script>
        <script type="text/javascript" src="<?=$tpl?>js/jquery.easing.min.js"></script>
        <script type="text/javascript" src="<?=$tpl?>js/jqBootstrapValidation.js"></script>
        <script type="text/javascript" src="https://kit.fontawesome.com/5ca342d459.js"></script>

        <script src="http://maps.google.com/maps/api/js?sensor=false&key=AIzaSyBvoxNVNChCmTJqmmLFKEu_QyakDi5wOds"></script>
        <!-- inject:js -->
        <script src="<?=$template?>assets/vendor/modernizr/modernizr.js"></script>
        <script src="<?=$template?>assets/vendor/breakpoint/breakpoint.js"></script>
        <script src="<?=$template?>assets/vendor/count-to/jquery.countTo.js"></script>
        <script src="<?=$template?>assets/vendor/countdown/jquery.countdown.js"></script>
        <script src="<?=$template?>assets/vendor/easing/jquery.easing.1.3.js"></script>
        <script src="<?=$template?>assets/vendor/easy-pie-chart/jquery.easypiechart.min.js"></script>
        <script src="<?=$template?>assets/vendor/elasic-slider/jquery.eislideshow.js"></script>
        <script src="<?=$template?>assets/vendor/flex-slider/jquery.flexslider-min.js"></script>
        <script src="<?=$template?>assets/vendor/gmap/jquery.gmap.min.js"></script>
        <script src="<?=$template?>assets/vendor/images-loaded/imagesloaded.js"></script>
        <script src="<?=$template?>assets/vendor/isotope/jquery.isotope.js"></script>
        <script src="<?=$template?>assets/vendor/magnific-popup/jquery.magnific-popup.min.js"></script>
        <script src="<?=$template?>assets/vendor/mailchimp/jquery.ajaxchimp.min.js"></script>
        <script src="<?=$template?>assets/vendor/menuzord/menuzord.js"></script>
        <script src="<?=$template?>assets/vendor/nav/jquery.nav.js"></script>
        <script src="<?=$template?>assets/vendor/owl-carousel/owl.carousel.min.js"></script>
        <script src="<?=$template?>assets/vendor/parallax-js/parallax.min.js"></script>
        <script src="<?=$template?>assets/vendor/smooth/smooth.js"></script>
        <script src="<?=$template?>assets/vendor/sticky/jquery.sticky.min.js"></script>
        <script src="<?=$template?>assets/vendor/touchspin/touchspin.js"></script>
        <script src="<?=$template?>assets/vendor/typist/typist.js"></script>
        <script src="<?=$template?>assets/vendor/visible/visible.js"></script>
        <script src="<?=$template?>assets/vendor/wow/wow.min.js"></script>
        <script src="<?=$template?>assets/js/scripts-mod.js"></script>


        <?=(isset($js))?$js:''?>

    </body>
</html>