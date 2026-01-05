<script language="javascript">
    <? if(!$edit){ ?>

      $('#calendar').fullCalendar({
  			header: {
  				left: 'prev,next today',
  				center: 'title',
  				right: 'month,agendaWeek,agendaDay,listWeek'
  			},
  			defaultDate: '<?=date('Y-m-d')?>',
            locale: 'es',
  			editable: false,
  			navLinks: true, // can click day/week names to navigate views
  			eventLimit: true, // allow "more" link when too many events
  			events: {
  				url: '<?=base_url()?>cms/eventos/getEventos',
  				error: function() {
  					$('#script-warning').show();
  				}
  			},
            eventClick:function(calEvent,jsEvent,view){
                if(calEvent.url.length == 0){
                    window.location.href="<?=base_url()?>cms/eventos/editar/"+calEvent.id;
                }
            },
  			loading: function(bool) {
  				$('#loading').toggle(bool);
  			}

  		});

    <? } ?>

    $('.datepicker').datepicker({language: "es"});
    $('#from-when').timepicker({showMeridian: false});
    $('#to-when').timepicker({showMeridian: false});

    $('.summernote').summernote({
        height: 200,                 // set editor height
        minHeight: null,             // set minimum height of editor
        maxHeight: null,             // set maximum height of editor
        focus: true,                 // set focus to editable area after initializing summernote
        callbacks: {
            onChange: function (contents, $editable) {
                console.log('onChange:', contents, $editable);
                $('#body').val(contents);
            },
            onInit: function() {
                console.log('Summernote is launched');
            }
        }
    });

    <?php if($edit): ?>
    $('.summernote').trigger('change');
    <?php endif; ?>

    <?php if($this->session->flashdata('tipo')){ ?>
    swal({
        title	: "Atención!",
        html	: '<?=trim($this->session->flashdata('msg'))?>',
        timer	: 5000,
        type	: '<?=($this->session->flashdata('tipo') ==1)?"warning":"success"?>',
        showConfirmButton: false
    }).catch(swal.noop);
    <?php } ?>

    $("#archivos").fileinput({
        showUpload: false,
        browseClass: "btn btn-default",
        browseLabel: "Seleccionar imagenes",
        browseIcon: "<i class=\"glyphicon glyphicon-picture\"></i> ",
        removeLabel: "Eliminar archivos",
        <? if(isset($archivos)): ?>
        initialPreviewAsData: true,
        initialPreview: [
            <? foreach($archivos as $f): ?>
            '<?=$media.$modulo?>/<?=$f->src?>',
            <? endforeach; ?>
        ],
        initialPreviewConfig: [
            <? foreach($archivos as $f): ?>
            {caption: "<?=$f->src?>", width: "120px", url:"", key:<?=$f->id?>},
            <? endforeach; ?>
        ],
        deleteUrl: "<?=base_url().$base_modulo?>/eliminarArchivo",
        overwriteInitial: true
        <? endif; ?>
    });

</script>
