<script language="javascript">

    var tiposAtributos  = $.parseJSON('<?=$tiposAtributos?>');
    var tiposUsuarios   = $.parseJSON('<?=$tiposUsuarios?>');
    console.log('<?=$tiposUsuarios?>');
    console.log('<?=$tiposAtributos?>');

    var fnCallback = function(settings,json){

        $('.editable').editable({
            url: '<?=base_url()?>cms/main/setAtributo',
            title: 'Enter username'
        });

        $('.select-editable').editable({
            url: '<?=base_url()?>cms/atributos/setAtributoTipo',
            Title: "Seleccionar tipo",
            source: tiposAtributos,
            display: function(value, sourceData) {
                var val = (value == null)?0:value;
                if (val != 0) {
                    var elem = $.grep(sourceData, function (o) {
                        return o.value == value;
                    });
                    if (elem.length) {
                        $(this).text(elem[0].text);
                    } else {
                        $(this).empty();
                    }
                }
            }
        });

        $('.select-visibility').editable({
            url: '<?=base_url()?>cms/atributos/setAtributoVisibilidad',
            Title: "Seleccionar tipo",
            source: tiposUsuarios,
            display: function (value, sourceData) {
                var val = (value == null) ? 0 : value;
                if (val != 0) {
                    var elem = $.grep(sourceData, function (o) {
                        return o.value == value;
                    });
                    if (elem.length) {
                        $(this).text(elem[0].text);
                    } else {
                        $(this).empty();
                    }
                }
            }
        });

    };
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
        "initComplete": fnCallback,
        "fnDrawCallback": fnCallback
    });

    $(function () {



        <?php if($this->session->flashdata('tipo')){ ?>
        swal({
            title: "Atención!",
            html: '<?=trim($this->session->flashdata('msg'))?>',
            timer: 2000,
            type: '<?=($this->session->flashdata('tipo') == 1) ? "warning" : "success"?>',
            showConfirmButton: false
        }).catch(swal.noop);
        <?php } ?>

    });

</script>
