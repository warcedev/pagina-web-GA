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
                { "sWidth": "70px" }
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
            focus: true,                // set focus to editable area after initializing summernote
            callbacks: {
                onChange: function (contents, $editable) {
                    console.log('onChange:', contents, $editable);
                    //$('#texto').val(contents);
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

        <?php if($view): ?>
        $('#calendar').fullCalendar({
            header: {
                left: 'prev,next today',
                center: 'title',
                right: 'month,agendaWeek,agendaDay,listWeek'
            },
            defaultDate: '<?=date('Y-m-d')?>',
            locale: 'es',
            editable: true,
            navLinks: true, // can click day/week names to navigate views
            eventLimit: true, // allow "more" link when too many events
            events: {
                url: '<?=base_url()?>cms/main/getEventosCalendario/<?=$cid?>',
                error: function() {
                    $('#script-warning').show();
                }
            },
            loading: function(bool) {
                $('#loading').toggle(bool);
            }
        });
        <?php endif; ?>

    });

</script>
