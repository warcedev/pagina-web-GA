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
            }
        },
        "initComplete": function (settings, json) {
            $('.editable').editable({
                url: '<?=base_url()?>cms/main/setOpcion',
                title: 'Enter username'
            });
        }
    });

    $(function () {

        var eid = <?=$id?>;

        <?php if($this->session->flashdata('tipo')){ ?>
        swal({
            title: "Atención!",
            html: '<?=trim($this->session->flashdata('msg'))?>',
            timer: 2000,
            type: '<?=($this->session->flashdata('tipo') == 1) ? "warning" : "success"?>',
            showConfirmButton: false
        }).catch(swal.noop);
        <?php } ?>

        $('.btnEdit').on('click', function (e) {
            var cid = $(this).data('id');
            var request = $.ajax({
                url: "<?=base_url() . $base_modulo?>/getContenedor",
                method: "POST",
                data: {cid: cid}
            });
            request.success(function(data){
                var obj = $.parseJSON(data);
                var mdl = $('#mdl-contenedor');
                if(obj.status){
                    mdl.find('#etiqueta').val(obj.data.etiqueta);
                    mdl.find('#items').val(obj.data.items);
                    mdl.find('#x').val(parseInt(obj.data.x)+1);
                    mdl.find('#y').val(parseInt(obj.data.y)+1);
                    mdl.find('#limite').val(obj.data.limite);
                    mdl.find('#id').val(obj.data.id);
                    mdl.find('#estante').val(obj.data.estante);
                    if(obj.data.activo === 'S'){
                        mdl.find('#activo').attr('checked','cheched');
                    }
                    mdl.find('#activo').bootstrapToggle({
                        on:'SI',
                        off:'NO'
                    });
                    mdl.modal('show');
                }else{
                    swal({
                        title: "Atención!",
                        html: '<p>No se pudieron obtener datos del contenedor</p>',
                        timer: 3000,
                        type: 'warning',
                        showConfirmButton: false
                    }).catch(swal.noop);
                }
            });
            request.fail(function (jqXHR, textStatus) {
                swal({
                    title: "Atención!",
                    html: '<p>'+textStatus+'</p>',
                    timer: 3000,
                    type: 'danger',
                    showConfirmButton: false
                }).catch(swal.noop);

            });
        });

        $('#btnAgregarContenedor').on('click',function(e){
            var mdl = $('#mdl-nuevo-contenedor');
            mdl.find('#estantes_id').val(eid);
            mdl.find('#activo').bootstrapToggle({
                on: 'SI',
                off: 'NO'
            });
            mdl.modal('show');
        });

    });

</script>
