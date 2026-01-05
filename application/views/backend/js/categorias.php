<script language="javascript">

oTable = $('#tbl-data').dataTable({
    "bJQueryUI":true,
    "sPaginationType":"full_numbers",
	"bProcessing":true,
	"sAjaxSource":"<?=$ajax_url?>",
    "oLanguage":{
        "sProcessing":   "Procesando...",
        "sLengthMenu":   "Mostrar _MENU_ registros",
        "sZeroRecords":  "No se encontraron resultados",
        "sInfo":         "Mostrando desde _START_ hasta _END_ de _TOTAL_ registros",
        "sInfoEmpty":    "Mostrando desde 0 hasta 0 de 0 registros",
        "sInfoFiltered": "(filtrado de _MAX_ registros en total)",
        "sInfoPostFix":  "",
        "sSearch":       "Buscar:",
        "sUrl":          "",
        "oPaginate": {
        "sFirst":    "Primero",
        "sPrevious": "Anterior",
        "sNext":     "Siguiente",
        "sLast":     "Último"
        }
    }
});
<?php if($this->session->flashdata('tipo')){ ?>
swal({
    title: "Atención!",
    html: '<?=trim($this->session->flashdata('msg'))?>',
    timer: 2000,
    type: '<?=($this->session->flashdata('tipo') == 1) ? "warning" : "success"?>',
    showConfirmButton: false
}).catch(swal.noop);
<?php } ?>
$(function(){

    /***********************************************
     * STP: Picker de archivos para la categoria
     ***********************************************/
    $("#archivos").fileinput({
        showUpload: false,
        browseClass: "btn btn-default",
        browseLabel: "Seleccionar avatar",
        browseIcon: "<i class=\"glyphicon glyphicon-picture\"></i> ",
        removeLabel: "Eliminar archivo",
        <? if(isset($archivos)): ?>
        initialPreviewAsData: true,
        initialPreview: [
            <? foreach($archivos as $f): ?>
            '<?=media()?>usuarios/<?=$f->src?>',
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

    /***********************************************
     * EVT: Trigger de acciones por cambio de
     *      categoria padre
     ***********************************************/
    $('#parent').change(function () {
        console.log($(this).val());
        get_subcategorias($(this).val());
    });// --> marcas_id onchange

    /***********************************************
     * MTD: Metodo encargado de cargar selects
     *      con datos dinámicos
     ***********************************************/
    function populateSelect(obj, data) {
        //obj.find('option').remove();
        var selected = "";
        obj.append('<option value="0">Seleccionar categoría hija</option>');
        $.each(data, function (idx, val) {
            selected = (jQuery.inArray(parseInt(val.id),scats) >= 0 )?'selected="selected"':'';
            console.log(jQuery.inArray(parseInt(val.id),scats));
            console.log(scats);
            console.log(val.id);
            obj.append('<option value="' + val.id + '" '+selected+' >' + val.desc + '</option>');
        });
        obj.trigger('change');
    }
    /***********************************************
     * MTD: Metodo GETTER de subcategorias (JSON)
     ***********************************************/
    function get_subcategorias(id) {
        $.ajax({
            type: "POST",
            url: '<?=base_url()?>cms/categorias/get_subcategorias',
            data: {parent: id},
            success: function (data) {
                $('#scats').find('option').remove();
                var obj = $.parseJSON(data);
                switch (obj.status) {
                    case 0:
                        break;
                    case 1:
                        populateSelect($('#scats'), obj.data);
                        break;
                    case 2:
                        console.log('Respuesta: ' + obj.msg);
                        break;
                }
            }
        });
    }

    <?php if(count($parents) == 2){ ?>
    var cats = [<?=$parents[1]?>];
    var scats = [<?=$parents[0]?>];
    $('#parent option[value="'+cats[0]+'"]').attr('selected','selected');
    $('#parent').trigger('change');
    <?php }elseif(count($parents) == 1){ ?>
    var cats = [<?=$parents[0]?>];
    var scats = [];
    $('#parent option[value="'+cats[0]+'"]').attr('selected','selected');
    $('#parent').trigger('change');
    <?php }else{ ?>
    var cats = [];
    var scats = [];
    <?php } ?>

});

</script>
