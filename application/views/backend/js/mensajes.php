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
        }
    });
    oTable.fnSort([[0, 'desc']]);
    <? } ?>

    $(function () {

        $('.summernote').summernote({
            height: 200,                 // set editor height
            minHeight: null,             // set minimum height of editor
            maxHeight: null,             // set maximum height of editor
            focus: true,                // set focus to editable area after initializing summernote
        });

        $("#to").select2({
            ajax: {
                url: "<?=base_url()?>cms/main/getContacts",
                dataType: 'json',
                method: 'post',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term, // search term
                    };
                },
                processResults: function (data, params) {
                    return {
                        results: $.map(data.items, function (item) {
                            var id = item.id;
                            if (item.dpto) {
                                id = item.dpto
                            }
                            ;
                            return {
                                text: item.nombre,
                                id: id
                            }
                        })

                    };
                },
                cache: true
            },
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 1,
            width: '100%',
            language: "es",
            <?php if(isset($modulos_usuario) > 0): ?>
            tags: true
            <?php endif; ?>
        });

        $("#integrantes").select2({
            ajax: {
                url: "<?=base_url()?>cms/main/getIntegrantes",
                dataType: 'json',
                method: 'post',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term, // search term
                    };
                },
                processResults: function (data, params) {
                    return {
                        results: $.map(data.items, function (item) {
                            var id = item.id;
                            if (item.dpto) {
                                id = item.dpto
                            }
                            ;
                            return {
                                text: item.nombre,
                                id: id
                            }
                        })

                    };
                },
                cache: true
            },
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 1,
            width: '100%',
            language: "es",
            <?php if(isset($modulos_usuario) > 0): ?>
            tags: true
            <?php endif; ?>
        });
        $("#cc").select2({
            ajax: {
                url: "<?=base_url()?>cms/main/getContacts",
                dataType: 'json',
                method: 'post',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term, // search term
                    };
                },
                processResults: function (data, params) {
                    return {
                        results: $.map(data.items, function (item) {
                            var id = item.id;
                            if (item.dpto) {
                                id = item.dpto
                            }
                            ;
                            return {
                                text: item.nombre,

                                id: id
                            }
                        })

                    };
                },
                cache: true
            },
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 1,
            width: '100%',
            language: "es",
            <?php if(isset($modulos_usuario) > 0): ?>
            tags: true
            <?php endif; ?>
        });
        $("#bcc").select2({
            ajax: {
                url: "<?=base_url()?>cms/main/getContacts",
                dataType: 'json',
                method: 'post',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term, // search term
                    };
                },
                processResults: function (data, params) {
                    return {
                        results: $.map(data.items, function (item) {
                            var id = item.id;
                            if (item.dpto) {
                                id = item.dpto
                            }
                            ;
                            return {
                                text: item.nombre,
                                id: id
                            }
                        })

                    };
                },
                cache: true
            },
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 1,
            width: '100%',
            language: "es",
            <?php if(isset($modulos_usuario) > 0): ?>
            tags: true
            <?php endif; ?>
        });

        $('.datepicker').datepicker({language: "es"});
        $('#from-when').timepicker({showMeridian: false});
        $('#to-when').timepicker({showMeridian: false});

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
                    caption: "<?=$f->src?>",
                    width: "120px",
                    url: "",
                    key:<?=$f->id?>,
                    showZoom: 'true',
                    showDelete:<?=(!$view) ? 'true' : 'false'?>
                },
                <? endforeach; ?>
            ],
            initialPreviewFileType: 'image',
            previewFileIcon: '<i class="fa fa-file"></i>',
            preferIconicPreview: true,
            previewFileIconSettings: previewFileIconSettings,
            previewFileExtSettings: previewFileExtSettings,
            overwriteInitial: true
            <? endif; ?>
        });

        $('#btnDelete').on('click', function (e) {
            var selected = $.map($('input[name="mid[]"]:checked'), function (elem) {
                return {id: $(elem).val()};
            });
            if (selected.length > 0) {
                $('#frmMensajes').submit();
            } else {
                swal({text: 'Seleccione los mensajes a eliminar!', type: "warning", timer: 3000}).catch(swal.noop);
            }
        });

    });

</script>
