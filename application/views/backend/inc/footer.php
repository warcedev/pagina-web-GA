<!-- Footer Start -->
<footer class="footer">
    <?=COPYRIGHT?>
</footer>
<!-- Footer Ends -->


</section>

<?=isset($modals)?$modals:'';?>

<!-- Main Content Ends -->
<script type="text/javascript">
    var base_url = '<?=base_url()?>';
    var uid = '<?=md5($this->session->userdata('uid'))?>';
</script>

<!-- js placed at the end of the document so the pages load faster -->
<script src="<?=backend_assets()?>js/jquery.js"></script>
<script src="<?=backend_assets()?>js/bootstrap.min.js"></script>
<script src="<?=backend_assets()?>js/pace.min.js"></script>
<script src="<?=backend_assets()?>js/wow.min.js"></script>
<script src="<?=backend_assets()?>js/jquery.nicescroll.js" type="text/javascript"></script>
<script src="<?=backend_assets()?>easy-autocomplete/jquery.easy-autocomplete.js"></script>
<script src="<?=backend_assets()?>assets/timepicker/bootstrap-timepicker.min.js"></script>
<script src="<?=backend_assets()?>assets/timepicker/bootstrap-datepicker.js"></script>
<script src="<?=backend_assets()?>assets/timepicker/bootstrap-datepicker.es.js"></script>
<script src="<?=backend_assets()?>assets/summernote/summernote.min.js"></script>
<script src="<?=backend_assets()?>assets/sweet-alert-2/sweetalert2.min.js"></script>
<script src="<?=backend_assets()?>assets/bootstrap-file-input/js/fileinput.js"></script>
<script src="<?=backend_assets()?>assets/select2/js/select2.full.min.js"></script>
<script src="<?=backend_assets()?>assets/select2/js/i18n/es.js"></script>
<script src="<?=backend_assets()?>assets/fullcalendar/moment.min.js"></script>
<script src="<?=backend_assets()?>assets/fullcalendar/fullcalendar.min.js"></script>
<script src="<?=backend_assets()?>assets/fullcalendar/locale/es.js"></script>
<script src="<?=backend_assets()?>assets/owl-carousel/owl.carousel.js"></script>
<script src="<?=backend_assets()?>assets/web-notifications/WebNotifications.js"></script>
<script src="<?=backend_assets()?>assets/fancybox-3/dist/jquery.fancybox.min.js"></script>
<script src="<?=backend_assets()?>assets/bootstrap3-editable/moment.min.js"></script>
<script src="<?=backend_assets()?>assets/bootstrap3-editable/bootstrap-editable.js"></script>
<script src="<?=backend_assets()?>assets/codemirror/codemirror.js"></script>
<script src="<?=backend_assets()?>assets/codemirror/formatting.js"></script>
<script src="<?=backend_assets()?>assets/codemirror/xml.js"></script>
<script src="<?=backend_assets()?>assets/codemirror/javascript.js"></script>
<script src="<?=backend_assets()?>assets/dragula/dragula.min.js"></script>
<script src="<?=backend_assets()?>assets/toggles/toggles.min.js"></script>
<script src="<?=backend_assets()?>assets/bootstrap-toggle/js/bootstrap-toggle.min.js"></script>
<script src="<?=backend_assets()?>assets/magnific-popup/magnific-popup.js"></script>
<script src="<?=backend_assets()?>assets/numeral/numeral.min.js"></script>
<script src="<?=backend_assets()?>assets/numeral/languages/es-ES.min.js"></script>
<script src="<?=backend_assets()?>assets/shortcut/shortcut.js"></script>
<script src="<?=backend_assets()?>assets/decimal/decimal.min.js"></script>

<script src="<?=backend_assets()?>js/jquery.app.js"></script>

<!-- Datatables-->
<script src="<?=backend_assets()?>assets/datatables/jquery.dataTables.min.js"></script>
<script src="<?=backend_assets()?>assets/datatables/dataTables.bootstrap.js"></script>
<script src="<?=backend_assets()?>assets/datatables/dataTables.buttons.min.js"></script>
<script src="<?=backend_assets()?>assets/datatables/buttons.bootstrap.min.js"></script>
<script src="<?=backend_assets()?>assets/datatables/jszip.min.js"></script>
<script src="<?=backend_assets()?>assets/datatables/pdfmake.min.js"></script>
<script src="<?=backend_assets()?>assets/datatables/vfs_fonts.js"></script>
<script src="<?=backend_assets()?>assets/datatables/buttons.html5.min.js"></script>
<script src="<?=backend_assets()?>assets/datatables/buttons.print.min.js"></script>
<script src="<?=backend_assets()?>assets/datatables/dataTables.fixedHeader.min.js"></script>
<script src="<?=backend_assets()?>assets/datatables/dataTables.keyTable.min.js"></script>
<script src="<?=backend_assets()?>assets/datatables/dataTables.responsive.min.js"></script>
<script src="<?=backend_assets()?>assets/datatables/responsive.bootstrap.min.js"></script>
<script src="<?=backend_assets()?>assets/datatables/dataTables.scroller.min.js"></script>


<!-- Datatable init js -->
<script src="<?=backend_assets()?>js/datatables.init.js"></script>

<?=isset($js)?$js:''?>

<?=isset($misc)?$misc:'';?>

</body>
</html>
