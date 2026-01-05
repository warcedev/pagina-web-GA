<script language="javascript">
<? if(!$edit){ ?>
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
oTable.fnSort( [[0,'desc']] );
<? } ?>
$(function(){
    $('.summernote').summernote({
        height: 200,                 // set editor height
        minHeight: null,             // set minimum height of editor
        maxHeight: null,             // set maximum height of editor
        focus: true ,                // set focus to editable area after initializing summernote
        callbacks: {
            onChange: function(contents, $editable) {
                console.log('onChange:', contents, $editable);
                $('#descripcion').val(contents);
            }
        }
    });
    $("#archivos").fileinput({
        showUpload: false,
        browseClass: "btn btn-default",
        browseLabel: "Seleccionar imagen",
        browseIcon: "<i class=\"glyphicon glyphicon-picture\"></i> ",
        removeLabel: "Eliminar archivo",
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
});
</script>
