<script language="javascript">

    $("#archivos").fileinput({
        showUpload: false,
        <? if($view): ?>
        showBrowse: false,
        showCaption: false,
        showRemove: false,
        showClose: false,
        <? else: ?>
        deleteUrl: "<?=base_url() . $base_modulo?>/eliminarArchivo",
        browseClass: "btn btn-default",
        browseLabel: "Seleccionar archivos",
        browseIcon: "<i class=\"fa fa-file\"></i>",
        removeLabel: "Eliminar archivos",
        <? endif; ?>
        <? if(isset($archivos)): ?>
        initialPreviewAsData: true,
        initialPreview: [
            <? foreach($archivos as $f): ?>
            '<?=media()?>mensajes/<?=$f->src?>',
            <? endforeach; ?>
        ],
        initialPreviewConfig: [
            <? foreach($archivos as $f): $type = get_mime_by_extension($f->src); $fileType = (fileTypeByMime($type)); ?>
            {
                <? if(strlen($fileType)>0): ?>
                type:'<?=$fileType?>',
                <? endif; ?>
                caption: "<?=$f->src?>",
                width: "120px",
                url: "<?=media()?>mensajes/<?=$f->src?>",
                key:<?=$f->id?>,
                showZoom:'true',
                showDelete:<?=(!$view) ? 'true' : 'false'?>
            },
            <? endforeach; ?>
        ],
        initialPreviewFileType: 'image',
        previewFileIcon: '<i class="fa fa-file"></i>',
        preferIconicPreview: false,
        previewFileIconSettings: previewFileIconSettings,
        previewFileExtSettings: previewFileExtSettings ,
        overwriteInitial: true
        <? endif; ?>
    });
    
</script>
