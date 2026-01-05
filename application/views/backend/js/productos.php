<script language="javascript">

    <? if(!$edit){ ?>
    oTable = $('#tbl-data').dataTable({
        bJQueryUI       : true,
        sPaginationType : "full_numbers",
        bProcessing     : true,
        sAjaxSource     : "<?=$ajax_url?>",
        oLanguage       : {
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
        columnDefs      : [
            { width: 40,targets:1 },
            { width: 105,targets:7 }
        ],
        order:[]
    });
    oTable.fnSort([[1, 'desc']]);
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

        // tags autocomplete
        var options = {
            url: function (phrase) {
                return "<?=base_url()?>cms/medidas/getMedidas";
            },
            getValue: function (element) {
                return element.descripcion;
            },
            ajaxSettings: {
                dataType: "json",
                method: "POST",
                data: {
                    dataType: "json"
                }
            },
            preparePostData: function (data) {
                data.phrase = $("#medidas").val();
                return data;
            },
            list: {
                onSelectItemEvent: function () {
                    var id = $('#medidas').getSelectedItemData().id;
                    var desc = $('#medidas').getSelectedItemData().descripcion;
                    if (!$('#medida_' + id).length) {
                        var tag = $('<span class="tag" data-id="' + id + '">' +
                            '<span>' + desc + '</span><a href="javascript:;" class="close" title="Removing tag">x</a>' +
                            '<input type="hidden" name="medida[]" id="medida_' + id + '" value="' + id + '">' +
                            '</span>'
                        );
                        tag.bind('click', function (e) {
                            var tid = $(this).data('id');
                            $('#medida_' + tid).remove();
                            $(this).remove();
                        });
                        $('#selected-medidas').append(tag);
                    }
                },
                onHideListEvent: function () {
                    $("#medidas").val("").trigger("change");
                }
            },
            requestDelay: 400
        };

        $("#medidas").easyAutocomplete(options);

        $(document).on("click", "#modal-call", function () {
             var myBookId = $(this).attr('pid');
             $(".modal-body #productos_id").val( myBookId );
             
        });

        $("#selected-medidas .tag").on('click', function (e) {
            var tid = $(this).data('id');
            $('#medida_' + tid).remove();
            $(this).remove();
        });

        $('.datepicker').datepicker({
            language: "es"
        });

        $( ".datepicker" ).datepicker( "setDate", "1" );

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
            <? if($view): ?>
            showBrowse: false,
            showCaption: false,
            showRemove: false,
            <? else: ?>
            deleteUrl: "<?=base_url() . $base_modulo?>/eliminarArchivo",
            browseClass: "btn btn-default",
            browseLabel: "Seleccionar archivos",
            browseIcon: "<i class=\"glyphicon glyphicon-picture\"></i>",
            removeLabel: "Eliminar archivos",
            <? endif; ?>
            <? if(isset($archivos)): ?>
            initialPreview: [
                <? foreach($archivos as $f): ?>
                '<?=media()?>productos/<?=$f->src?>',
                <? endforeach; ?>
            ],
            initialPreviewAsData: true,
            initialPreviewFileType: 'image',
            //initialPreviewDownloadUrl: '<?=media()?>productos/{filename}',
            initialPreviewConfig: [
                <? foreach($archivos as $f): $type = get_mime_by_extension($f->src); $fileType = (fileTypeByMime($type)); ?>
                {
                    caption: "<?=$f->src?>",
                    width: "120px",
                    url: "",
                    key:<?=$f->id?>,
                    showZoom:'true',
                    showDelete:<?=(!$view) ? 'true' : 'false'?>,
                    type:'<?=$fileType?>'
                },
                <? endforeach; ?>
            ],
            <?php endif; ?>
            purifyHtml: true,
            preferIconicPreview: true, // this will force thumbnails to display icons for following file extensions
            previewFileIconSettings: previewFileIconSettings,
            previewFileExtSettings: previewFileExtSettings
        }).on('filesorted', function(e, params) {
            console.log('File sorted params', params);
        }).on('fileuploaded', function(e, params) {
            console.log('File uploaded params', params);
        });

        $('.toggle-field').bootstrapToggle({
            on:'SI',
            off:'NO'
        });

        $('.toggle-field').on('change',function(){
            $(this).val(($(this).prop('checked'))?'S':'N');
        });

        $("#btnOrder").on("click",function(e){
            var vData = [];
            $.each($("#tbl-data input.orden"),function(idx,elem){
                console.log(idx+" - "+$(elem).prop('id')+" - "+$(elem).val());
                vData[idx] = {id:$(elem).prop('id'),value:$(elem).val()};
            });
            $.ajax({
                method: "POST",
                url: "<?=base_url()?>cms/productos/setOrder",
                data: { orden:vData }
            }).done(function( data ) {
                var obj = $.parseJSON(data);
                if(obj.tipo === 2){
                    var table = $('#tbl-data').DataTable();
                    table.ajax.reload();
                    swal({
                        title: "Atención!",
                        html: 'Orden guardado',
                        timer: 3000,
                        type: 'success',
                        showConfirmButton: false
                    }).catch(swal.noop);
                }
            });
        });

        shortcut.add("f9",function(){
            $('.form-horizontal :submit').trigger('click');
        });

    });

</script>
