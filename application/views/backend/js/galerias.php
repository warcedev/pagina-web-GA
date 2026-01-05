<script language="javascript">
    <? if(!$edit){ ?>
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
            }
        },
        "aoColumns": [
            { "sWidth": "30px" },
            { "sWidth": "100px" },
            { "sWidth": "auto" },
            { "sWidth": "40px" },
            { "sWidth": "140px" },
        ]
    });
    oTable.fnSort([[0, 'desc']]);
    <? } ?>

    $("#did").select2({'width': '100%'});
    $("#tipos_galerias_id").select2({'width': '100%'});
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
                //$('#texto').val(contents);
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

    // tags autocomplete
    var options = {
        url: function(phrase) {
            return "<?=base_url()?>cms/tags/getTags";
        },
        getValue: function(element) {
            return element.descripcion;
        },
        ajaxSettings: {
            dataType: "json",
            method: "POST",
            data: {
                dataType: "json"
            }
        },
        preparePostData: function(data) {
            data.phrase = $("#tags").val();
            return data;
        },
        list: {
            onSelectItemEvent: function() {
                var id = $('#tags').getSelectedItemData().id;
                var desc = $('#tags').getSelectedItemData().descripcion;
                if(!$('#tag_'+id).length){
                    var tag = $('<span class="tag" data-id="'+id+'">'+
                        '<span>'+desc+'</span><a href="javascript:;" class="close" title="Removing tag">x</a>'+
                        '<input type="hidden" name="tag[]" id="tag_'+id+'" value="'+id+'">'+
                        '</span>'
                    );
                    tag.bind('click',function(e){
                        var tid = $(this).data('id');
                        $('#tag_'+tid).remove();
                        $(this).remove();
                    });
                    $('#selected-tags').append(tag);
                }
            },
            onHideListEvent: function() {
                $("#tags").val("").trigger("change");
            }
        },
        requestDelay: 400
    };

    $("#tags").easyAutocomplete(options);
    $("#archivos").fileinput({
        showUpload: false,
        <? if($view): ?>
        showBrowse: false,
        showCaption: false,
        showRemove: false,
        showClose: false,
        <? else: ?>
        browseClass: "btn btn-default",
        browseLabel: "Seleccionar archivos",
        browseIcon: "<i class=\"glyphicon glyphicon-picture\"></i> ",
        removeLabel: "Eliminar archivos",
        <? endif; ?>
        <? if(isset($archivos)): ?>
        initialPreview: [
            <? foreach($archivos as $f): ?>
            '<?=$media.$tipo?>/<?=$f->src?>',
            <? endforeach; ?>
        ],
        initialPreviewConfig: [
            <? foreach($archivos as $f): $type = get_mime_by_extension($f->src); $fileType = (fileTypeByMime($type)); ?>
            {
                caption: "<?=$f->src?>",
                width: "120px",
                <?php if(!$view): ?>
                url: "<?=base_url() . $base_modulo?>/eliminarArchivo/<?=$tipo?>",
                <?php else: ?>
                url: "<?=$media.$tipo?>/<?=$f->src?>",
                <?php endif; ?>
                key:<?=$f->id?>,
                showZoom:<?=($fileType === 'image') ? 'true' : 'true'?>,
                showDelete:<?=(!$view) ? 'true' : 'false'?>
            },
            <? endforeach; ?>
        ],
        initialPreviewAsData: true,
        overwriteInitial: false,
        <? if(!$view): ?>
        previewFileIcon: '<i class="fa fa-file"></i>',
        preferIconicPreview: true,
        previewFileIconSettings: previewFileIconSettings,
        previewFileExtSettings: previewFileExtSettings
        <? endif; ?>

        <? endif; ?>
    });

    $("#selected-tags .tag").on('click',function(e){
        var tid = $(this).data('id');
        $('#tag_'+tid).remove();
        $(this).remove();
    });

</script>
