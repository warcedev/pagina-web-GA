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
            },
            "aoColumns": [
                { "sWidth": "30px" },
                { "sWidth": "auto" },
                { "sWidth": "auto" },
                { "sWidth": "auto" },
                { "sWidth": "50px" }
            ]
        }
    });
    oTable.fnSort([[0, 'desc']]);
    <? } ?>

    $(function () {

        $('.summernote').summernote({
            height: 200,                 // set editor height
            minHeight: null,             // set minimum height of editor
            maxHeight: null,             // set maximum height of editor
            focus: true,                 // set focus to editable area after initializing summernote
            callbacks: {
                onChange: function (contents, $editable) { }
            }
        });

        /********************************************
         * AUTOCOMPLETE TAGS
         ********************************************/

        $("#tags").select2({
            ajax: {
                url: "<?=base_url("cms/tags/getTagsList")?>",
                dataType: 'json',
                method: 'post',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.  term, // search term
                    };
                },
                processResults: function (data, params) {
                    return {
                        results: $.map(data.items, function (item) {
                            return {
                                text: item.descripcion,
                                id: item.id
                            }
                        })

                    };
                },
                cache: true
            },
            escapeMarkup: function (markup) { return markup; }, // let our custom formatter work
            minimumInputLength: 1,
            width:'100%',
            language: "es",
            <?php if(isset($modulos_usuario) > 0): ?>
            tags:true
            <?php endif; ?>
        });

        $("#cid").select2({
            ajax: {
                url: "<?=base_url("cms/usuarios/getListaClientes")?>",
                dataType: 'json',
                method: 'post',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.  term, // search term
                    };
                },
                processResults: function (data, params) {
                    return {
                        results: $.map(data.items, function (item) {
                            return {
                                text: item.nombre,
                                id: item.id
                            }
                        })

                    };
                },
                cache: true
            },
            escapeMarkup: function (markup) { return markup; }, // let our custom formatter work
            minimumInputLength: 1,
            width:'100%',
            language: "es",
            <?php if(isset($modulos_usuario) > 0): ?>
            tags:true
            <?php endif; ?>
        });

        $( ".datepicker" ).datepicker({ language: "es",setDate:"1" });
        $( "#from-when" ).timepicker({showMeridian: false});
        $( "#to-when" ).timepicker({showMeridian: false});

        <?php if($this->session->flashdata('tipo')){ ?>
        swal({
            title: "Atención!",
            html: '<?=trim($this->session->flashdata('msg'))?>',
            timer: 2000,
            type: '<?=($this->session->flashdata('tipo') == 1) ? "warning" : "success"?>',
            showConfirmButton: false
        }).catch(swal.noop);
        <?php } ?>

        $("#archivos").fileinput({
            <? if($view): ?>
            showBrowse: false,
            showCaption: false,
            showRemove: false,
            <? else: ?>
            deleteUrl: "<?=base_url("$base_modulo/eliminarArchivo")?>",
            browseClass: "btn btn-default",
            browseLabel: "Seleccionar archivos",
            browseIcon: "<i class=\"glyphicon glyphicon-picture\"></i>",
            removeLabel: "Eliminar archivos",
            <? endif; ?>
            <? if(isset($archivos)): ?>
            initialPreview: [
                <? foreach($archivos as $f): ?>
                '<?=media()?>articulos/<?=$f->src?>',
                <? endforeach; ?>
            ],
            initialPreviewConfig: [
                <? foreach($archivos as $f): $type = get_mime_by_extension($f->src); $fileType = (fileTypeByMime($type)); ?>
                {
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
            //previewFileIcon: '<i class="fa fa-file"></i>',
            //preferIconicPreview: true,
            previewFileIconSettings: previewFileIconSettings,
            previewFileExtSettings: previewFileExtSettings ,
            initialPreviewAsData: true,
            showUpload: false,
            showClose: false
        });

    });

</script>
