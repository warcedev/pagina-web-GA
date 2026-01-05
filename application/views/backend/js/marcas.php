
<script language="javascript">

    oTable = $('#tbl-data').dataTable({
        "bJQueryUI": true,
        "sPaginationType": "full_numbers",
        "bProcessing": true,
        "sAjaxSource": "<?=$ajax_url?>",
        "oLanguage": {
            "sProcessing": "Procesando...",
            "sLengthMenu": "Mostrar _MENU_ registros",
            "sZeroRecords": "No se encontraron resultados",
            "sInfo": "Mostrando desde _START_ hasta _END_ de _TOTAL_ registros",
            "sInfoEmpty": "Mostrando desde 0 hasta 0 de 0 registros",
            "sInfoFiltered": "(filtrado de _MAX_ registros en total)",
            "sInfoPostFix": "",
            "sSearch": "Buscar:",
            "sUrl": "",
            "oPaginate": {
                "sFirst": "Primero",
                "sPrevious": "Anterior",
                "sNext": "Siguiente",
                "sLast": "Último"
            },
            "aoColumns": [
                { "sWidth": "30px" },
                { "sWidth": "100px" },
                { "sWidth": "auto" },
                { "sWidth": "auto" },
                { "sWidth": "auto" },
                { "sWidth": "auto" },
                { "sWidth": "100px" }
            ]
        }
    });
    oTable.fnSort([[0, 'desc']]);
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
        <? if($view): ?>
        showBrowse: false,
        showCaption: false,
        showRemove: false,
        <? else: ?>
        deleteUrl: "<?=base_url($base_modulo.'/eliminarArchivo')?>",
        browseClass: "btn btn-default",
        browseLabel: "Seleccionar archivos",
        browseIcon: "<i class=\"glyphicon glyphicon-picture\"></i>",
        removeLabel: "Eliminar archivos",
        <? endif; ?>
        <? if(isset($archivos)): ?>
        initialPreview: [
            <? foreach($archivos as $f): ?>
            '<?=media().$modulo?>/<?=$f->src?>',
            <? endforeach; ?>
        ],
        initialPreviewConfig: [
            <? foreach($archivos as $f): $type = get_mime_by_extension($f->src); $fileType = (fileTypeByMime($type)); ?>
            {
                type: "<?=$fileType?>",
                caption: "<?=$f->src?>",
                width: "120px",
                url: "",
                key:<?=$f->id?>,
                showZoom:<?=($fileType === 'image') ? 'true' : 'false'?>,
                showDelete:<?=(!$view) ? 'true' : 'false'?>
            },
            <? endforeach; ?>
        ],
        overwriteInitial: true,
        <? endif; ?>
        initialPreviewFileType: 'image',
        previewFileIcon: '<i class="fa fa-file"></i>',
        preferIconicPreview: false,
        previewFileIconSettings: previewFileIconSettings,
        previewFileExtSettings: previewFileExtSettings ,
        initialPreviewAsData: true,
        showUpload: false,
        showClose: false
    });
    $(".select2").select2({width:'100%',placeholder:'Seleccionar opción'});
    
</script>
