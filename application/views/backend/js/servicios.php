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
                {"sWidth": "30px"},
                {"sWidth": "auto"},
                {"sWidth": "auto"},
                {"sWidth": "auto"},
                {"sWidth": "50px"}
            ]
        }
    });
    oTable.fnSort([[0, 'desc']]);
    <? } ?>

    $(function () {
        
        mdlAtributos = $('#mdl-atributos');

        $('.summernote').summernote({
            height: 200,                 // set editor height
            minHeight: null,             // set minimum height of editor
            maxHeight: null,             // set maximum height of editor
            focus: true,                 // set focus to editable area after initializing summernote
            callbacks: {
                onChange: function (contents, $editable) {
                }
            }
        });

        // tags autocomplete
        var options = {
            url: function (phrase) {
                return "<?=base_url()?>cms/tags/getTags";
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
                data.phrase = $("#tags").val();
                return data;
            },
            list: {
                onSelectItemEvent: function () {
                    var id = $('#tags').getSelectedItemData().id;
                    var desc = $('#tags').getSelectedItemData().descripcion;
                    if (!$('#tag_' + id).length) {
                        var tag = $('<span class="tag" data-id="' + id + '">' +
                            '<span>' + desc + '</span><a href="javascript:;" class="close" title="Removing tag">x</a>' +
                            '<input type="hidden" name="tag[]" id="tag_' + id + '" value="' + id + '">' +
                            '</span>'
                        );
                        tag.bind('click', function (e) {
                            var tid = $(this).data('id');
                            $('#tag_' + tid).remove();
                            $(this).remove();
                        });
                        $('#selected-tags').append(tag);
                    }
                },
                onHideListEvent: function () {
                    $("#tags").val("").trigger("change");
                }
            },
            requestDelay: 400
        };

        $("#tags").easyAutocomplete(options);
        $("#selected-tags .tag").on('click', function (e) {
            var tid = $(this).data('id');
            $('#tag_' + tid).remove();
            $(this).remove();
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
            previewFileIcon: '<i class="fa fa-file"></i>',
            preferIconicPreview: true,
            previewFileIconSettings: previewFileIconSettings,
            previewFileExtSettings: previewFileExtSettings,
            initialPreviewAsData: false,
            showUpload: false,
            showClose: false
        });

        <? if($tipoCampo): ?>
        CodeMirror.fromTextArea(document.getElementById("codigo"), {
            mode: {name: "xml", alignCDATA: true},
            lineNumbers: true
        });
        <? endif; ?>

        $('#sendForm').on('click',function (e) {
            var fieldsData = [];
            $('#campos-formulario').find('.form-group').each(function (idx,elem) {
                var obj = {};
                obj.type = $(elem).data('field-type');
                obj.name = $(elem).data('name');
                obj.html = $.trim($(elem).html()).replace(/\n|\r/g, "");
                console.log(obj);
                fieldsData.push(obj);

            })
            console.log(fieldsData);
            $('#fields').val(JSON.stringify(fieldsData));
            console.log($("#fields").val());
            $(this).parent().parent().parent().submit();
        });

        mdlAtributos.on('show.bs.modal', function (e) {

        });
        mdlAtributos.on('hide.bs.modal', function (e) {
            $(this).find('.field').html('');
        });
        
        $('#btnSave').on('click',function(e){
            var lblValue = $('#fieldLabel').val();
            var nameValue = $('#fieldName').val();
            var idx = mdlAtributos.data('target');
            var field = $(".servicio-container #field-"+idx);
            var mdlField = {};
            var elem = {};
            var isSelect = mdlAtributos.find('.field').has('select');
            var isCheckbox = mdlAtributos.find('.field').has('input:checkbox');
            var isText = mdlAtributos.find('.field').has('input:text');
            var isTextarea = mdlAtributos.find('.field').has('textarea');
            mdlAtributos.find('.field .form-group').data('name',nameValue);
            mdlAtributos.find('.field .form-group label').text(lblValue);
            field.find("label").text(lblValue);
            field.data('name',nameValue);
            if($(isSelect).length){
                elem = field.find('select');
                mdlField = mdlAtributos.find('select');
                elem.html(mdlField.html());

            }else if($(isCheckbox).length){

            }

        });

        <?php if($view): ?>
        $('.timepicker').timepicker({showMeridian: false});
        <?php endif; ?>

    });

    var drake = dragula([$$('campos'), $$('campos-formulario')], {
        removeOnSpill: true,
        copy: function (el, source) {
            return source === $$('campos')
        },
        accepts: function (el, target) {
            return target !== $$('campos')
        }
    });

    drake.on('drop',function(el,target,source,sibling){
        updateFieldID(drake.containers[1]);
    });

    function $$(id) {
        return document.getElementById(id);
    }

    function updateFieldID(container){
        $(container).find('.form-group').each(function(idx,elem){
            console.log('----> '+idx);
            $(elem).data('index',idx);
            $(elem).prop('id','field-'+idx);
            $(elem).find('.show-atributos').on('click',eShowAtributos);
        });
    }

    function updateFieldSelect(container,field){
        console.log(field);
        $(field).html('');
        $(container).find('.item').each(function(idx,elem){
            var caption = $(elem).find('span');
            $(field).append('<option>'+$(caption).text()+'</option>');
        });
    }

    function eShowAtributos(e){
        var parent          = $(this).parent();
        var obj             = $(this).parent().clone();
        var fieldTarget     = {};
        var fieldContainer  = mdlAtributos.find('.field');
        var label           = mdlAtributos.find('#fieldLabel');
        var name            = mdlAtributos.find('#fieldName');

        mdlAtributos.data('target',parent.data('index'));
        fieldContainer.html('');
        fieldContainer.append(obj);
        label.val(obj.find('label').text());
        name.val(parent.data('name'));

        /**************************************
         * control y acción por tipo de campo
         **************************************/
        var isSelect = parent.has('select');
        var isText = parent.has('input:text');
        var isTextarea = parent.has('textarea');
        var drakeField = {};
        var fieldData = {};
        var field = {};
        if ( $(isSelect).length){
            field = $(mdlAtributos).find('select');
            console.log("es un select >>>");
            fieldContainer.append('<button class="addBtn btn btn-primary btn-sm m-b-5" type="button">Agregar elemento</button>')
            fieldContainer.append('<div id="field-data"></div>');
            fieldData = fieldContainer.find('#field-data');
            drakeField = dragula( [$$('field-data')],{ removeOnSpill: true });
            drakeField.on('remove',function(el,container,source){
                updateFieldSelect(drakeField.containers[0],field);
            });
            drakeField.on('drop',function(el,target,source,sibling){
                // do stuff when element is dropped
                updateFieldSelect(drakeField.containers[0],field);
            });
            fieldTarget = $(mdlAtributos).find('select');

            $(fieldTarget).find('option').each(function(idx,elem){
                fieldData.append('<div class="item"><span class="editable" data-mode="inline" data-type="text">'+$(elem).text()+'</span></div>');
            });
            updateEditables(fieldData,drakeField,field);
            $(fieldContainer).find('.addBtn').on('click',function(e){
                console.log('agregamos un nuevo elemento a la lista!');
                fieldData.append('<div class="item"><span class="editable" data-mode="inline" data-type="text"> ---- </span></div>');
                updateEditables(fieldData,drakeField,field);
            });

        } else if ( $(isText).length){
            console.log("es un text >>>");
        } else if ( $(isTextarea).length){
            console.log("es un textarea >>>");
        }

        mdlAtributos.modal('show');

    }

    function updateEditables(container,drakeObject,field){
        $(container).find('.editable').editable().on('save',function(e,params){
            console.log("nuevo valor: "+params.newValue);
            updateFieldSelect(drakeObject.containers[0],field);
        });
    }
    
    updateFieldID(drake.containers[1]);

</script>
