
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
    $('.timepicker').timepicker({showMeridian: false});
    $('.datepicker').datepicker({language:"es"});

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
        <?php if($view): ?>
        showBrowse: false,
        showCaption: false,
        showRemove: false,
        <?php else: ?>
        deleteUrl: "<?=base_url() . $base_modulo?>/eliminarArchivo",
        browseClass: "btn btn-default",
        browseLabel: "Seleccionar archivos",
        browseIcon: "<i class=\"glyphicon glyphicon-picture\"></i>",
        removeLabel: "Eliminar archivos",
        <?php endif; ?>
        <?php if(isset($archivos)): ?>
        initialPreview: [
            <?php foreach($archivos as $f): ?>
            '<?=media().$modulo?>/<?=$f->src?>',
            <?php endforeach; ?>
        ],
        initialPreviewConfig: [
            <?php foreach($archivos as $f): $type = get_mime_by_extension($f->src); $fileType = (fileTypeByMime($type)); ?>
            {
                type: "<?=$fileType?>",
                caption: "<?=$f->src?>",
                width: "120px",
                url: "",
                key:<?=$f->id?>,
                showZoom:<?=($fileType === 'image') ? 'true' : 'false'?>,
                showDelete:<?=(!$view) ? 'true' : 'false'?>
            },
            <?php endforeach; ?>
        ],
        overwriteInitial: true,
        <?php endif; ?>
        initialPreviewFileType: 'image',
        previewFileIcon: '<i class="fa fa-file"></i>',
        preferIconicPreview: false,
        previewFileIconSettings: previewFileIconSettings,
        previewFileExtSettings: previewFileExtSettings ,
        initialPreviewAsData: true,
        showUpload: false,
        showClose: false
    });

    $("#modulos").select2({
        ajax: {
            url: "<?=base_url('cms/modulos/getModulos')?>",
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

    $(".simple-select2").select2({'width':'100%'});
    
    $('.toggle').bootstrapToggle({
        on:'SI',
        off:'NO'
    }).on('change',function(){
        $(this).val(($(this).prop('checked'))?'S':'N');
    });

    let changeDate = function(){
        let a = ($('#aa').val().length > 0) ? $('#aa').val() : 0;
        let m = ($('#mm').val().length > 0) ? $('#mm').val() : 0;
        let d = ($('#dd').val().length > 0) ? $('#dd').val() : 0;
        let fecha = deltaDate(new Date(), d, m, a);
        $('#fecha_nacimiento').val(fecha.toLocaleDateString());
    };
    $('#aa').on('change',function(e){
        changeDate();
    });

    $('#mm').on('change',function(e){
        changeDate();
    });

    $('#dd').on('change',function(e){
        changeDate();
    });

</script>
