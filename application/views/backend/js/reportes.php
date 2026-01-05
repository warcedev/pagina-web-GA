<script language="javascript">

    $(function () {

        var tipoReporte = $('#tipo').val();

        <?php if($this->session->flashdata('tipo')){ ?>
        swal({
            title: "Atención!",
            html: '<?=trim($this->session->flashdata('msg'))?>',
            timer: 2000,
            type: '<?=($this->session->flashdata('tipo') == 1) ? "warning" : "success"?>',
            showConfirmButton: false
        }).catch(swal.noop);
        <?php } ?>

        $('.datepicker').datepicker({
            language: "es"
        });

        $(".select2").select2({'width':'100%'});

        $('#frmExportar').submit(function (event) {
            if($('#tipo').val() ==0){
                swal({
                    title: "Atención!",
                    html: 'Seleccione el tipo de reporte por favor',
                    timer: 3000,
                    type: "warning",
                    showConfirmButton: false
                }).catch(swal.noop);
                return false;
            }else{
                return true;
            }
        });

        $('#tipo_institucion').on('change',function(e){
            console.log(tipoReporte);
            if(tipoReporte == 'seguimiento'){
                switch($(this).val()){
                    case 'PRIVADA':
                        mostrarFiltrosSeguimientoPrivado(true);
                        break;
                    case 'PACIENTE':
                        mostrarFiltrosSeguimientoPaciente(true);
                        break;
                    default:
                        mostrarFiltrosSeguimientoPrivado(false);
                        break;
                }
            }else{
                switch($(this).val()){
                    case 'PRIVADA':
                        mostrarFiltrosPrivado(true);
                        break;
                    default:
                        mostrarFiltrosPrivado(false);
                        break;
                }
            }

        });

        console.log($('#tipo_trazabilidad').length);

        $('#tipo_trazabilidad').on('change',function(e){
            console.log($(this).val());
            switch($(this).val()){
                case 'CLIENTE':
                    $('#uid').select2('destroy');
                    $('#uid').select2(fnSelectObject("<?=base_url()?>cms/usuarios/getClientes"));
                    break;
                case 'PACIENTE':
                    $('#uid').select2('destroy');
                    $('#uid').select2(fnSelectObject("<?=base_url()?>cms/usuarios/getPacientes"));
                    break;
            }
        });

        var mostrarFiltrosPrivado = function(show){
            var $contenedor = $('#filtros-dinamicos');
            var $pid = $('#pid');
            var $iid = $('#iid');
            $contenedor.html('');
            if(show){
                if( !$pid.length > 0 && !$iid.length > 0) {
                    $contenedor.append('<div class="form-group">' +
                        '<label class="col-md-2 control-label" for="iid">Institución</label>' +
                        '<div class="col-md-4">' +
                        '<select id="iid" name="iid" class="select2-usuario fw"></select>' +
                        '</div>' +
                        '</div>' +
                        '<div class="form-group">' +
                        '<label class="col-md-2 control-label" for="pid">Paciente</label>' +
                        '<div class="col-md-4">' +
                        '<select id="pid" name="pid" class="select2-usuario fw"></select>' +
                        '</div>' +
                    '</div>');
                    $('#pid').select2(fnSelectObject("<?=base_url()?>cms/usuarios/getPacientes"));
                    $('#iid').select2(fnSelectObject("<?=base_url()?>cms/usuarios/getInstituciones"));
                }
            }else{
                if($pid.length > 0 && $iid.length > 0){
                    $pid.select2('destroy');
                    $pid.remove();
                    $iid.select2('destroy');
                    $iid.remove();
                    $contenedor.html('');
                }
            }
        };

        var mostrarFiltrosSeguimientoPrivado = function(show){
            var $contenedor = $('#filtros-dinamicos');
            var $iid = $('#iid');
            $contenedor.html('');
            if(show){
                if( !$iid.length > 0) {
                    $contenedor.append('<div class="form-group">' +
                        '<label class="col-md-2 control-label" for="iid">Institución</label>' +
                        '<div class="col-md-4">' +
                        '<select id="iid" name="iid" class="select2 fw"></select>' +
                        '</div>' +
                        '</div>');
                    $('#iid').select2(fnSelectObject("<?=base_url()?>cms/usuarios/getInstituciones"));
                }
            }else{
                if($iid.length > 0){
                    $iid.select2('destroy');
                    $iid.remove();
                    $contenedor.html('');
                }
            }
        };

        var mostrarFiltrosSeguimientoPaciente = function(show){
            var $contenedor = $('#filtros-dinamicos');
            var $pid = $('#pid');
            $contenedor.html('');
            if(show){
                if( !$pid.length > 0) {
                    $contenedor.html('');
                    $contenedor.append('<div class="form-group">' +
                        '<label class="col-md-2 control-label" for="pid">Paciente</label>' +
                        '<div class="col-md-4">' +
                        '<select id="pid" name="pid" class="select2 fw"></select>' +
                        '</getPacientes>' +
                        '</div>');
                    $('#pid').select2(fnSelectObject("<?=base_url()?>cms/usuarios/getPacientes"));
                }
            }else{
                if($pid.length > 0){
                    $pid.select2('destroy');
                    $pid.remove();
                    $contenedor.html('');
                }
            }
        };

        var fnSelectObject = function(url){
            return {
                ajax: {
                    url: url,
                    dataType: 'json',
                    method: 'post',
                    delay: 250,
                    data: function (params) {
                        return { q: params.term };
                    },
                    processResults: function (data, params) {
                        return {
                            results: $.map(data.items, function (item) {
                                return {
                                    text: item.nombre,
                                    id: item.id,
                                    edad: item.edad,
                                    tipo: item.id
                                }
                            })

                        };
                    },
                    cache: true
                },
                escapeMarkup: function (markup) { return markup; },
                templateResult: function (data) {
                    $(data.element).attr('data-edad',data.edad);
                    $(data.element).attr('data-tipo',data.tipo);
                    return data.text;
                },
                templateSelection: function (data,container) {
                    $(data.element).attr('data-edad',data.edad);
                    $(data.element).attr('data-tipo',data.tipo);
                    return data.text;
                },
                minimumInputLength: 1,
                width:'100%',
                language: "es",
            };
        };

    });

</script>
