
<script language="javascript">

    numeral.language('es');
    (function($){

        var vtFloatPres = <?=DEFAULT_FLOAT?>;
        var gtFloatPres = <?=DEFAULT_FLOAT?>;
        var editRowOn = false;
        var ultPedFechas = <?=$ultimosPedidosColores?>;
        var medidasDefault = <?=$medidasDefault?>;

        $('.summernote').summernote({
            height: 200,                 // set editor height
            minHeight: null,             // set minimum height of editor
            maxHeight: null,             // set maximum height of editor
            focus: true,                 // set focus to editable area after initializing summernote
            callbacks: {
                onChange: function (contents, $editable) { }
            }
        });

        var oTable = $('#tbl-data').dataTable({
            "bJQueryUI": true,
            "sPaginationType": "full_numbers",
            "bProcessing": true,
            "sAjaxSource": "<?=$ajax_url?>",
            "language": {url: "<?=base_url()?>assets/backend/assets/datatables/spanish.json"},
            "pageLength": 50,
            "rowCallback": function( row, data, index ) {
                var key = data[2];
                $('td', row).css('background-color', ultPedFechas[key]);
            }
        });

        oTable.fnSort([[1, 'desc']]);

        <?php if($this->session->flashdata('tipo')){ ?>
        swal({
            title	: "Atención!",
            html	: '<?=trim($this->session->flashdata('msg'))?>',
            timer	: 5000,
            type	: '<?=($this->session->flashdata('tipo') ==1)?"warning":"success"?>',
            showConfirmButton: false
        }).catch(swal.noop);
        <?php } ?>

        $(".select2").select2({'width':'100%'});

        var pidPicker = $("#picker");

        var sPaciente = $("#pid");

        var sInstitucion = $("#iid");

        var sMedico = $("#indicado_por");

        var rango_fundacion = $.parseJSON('<?=$rango_fundacion?>');

        var rango_militar = $.parseJSON('<?=$rango_militar?>');

        var rango_militar_adulto = $.parseJSON('<?=$rango_militar_adulto?>');

        var options = {
            url: function (phrase) {
                return "<?=base_url()?>cms/productos/getProductos";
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
                data.phrase = $(pidPicker).val();
                return data;
            },
            list: {
                onSelectItemEvent: function () {

                    var data = $(pidPicker).getSelectedItemData();
                    var id = $(pidPicker).getSelectedItemData().id;
                    var precio = unFormatDecimal($(pidPicker).getSelectedItemData().precio);
                    var subtotal = precio*0;
                    var rowData = [];
                    var cantidad = 0;
                    var factorAjuste = $('#fc').val();
                    var ajuste = cantidad*factorAjuste;
                    var precioMl = (data.tipo > 1)?precio/data.medidas[0].factor:precio;

                    console.log(data);

                    rowData.push(id);                           /* ID */
                    rowData.push(data.descripcion);             /* DESCRIPCION */
                    rowData.push(setDecimalFormat(0));          /* MEDIDA DEFAULT */
                    rowData.push(setDecimalFormat(precio));     /* PRECIO */
                    rowData.push(setDecimalFormat(precioMl));   /* PRECIO-ML */
                    rowData.push(setDecimalFormat(cantidad));   /* CANTIDAD */
                    rowData.push(setDecimalFormat(ajuste));     /* AJUSTE */
                    rowData.push(setDecimalFormat(subtotal));   /* SUBTOTAL */
                    /***********************/
                    var alreadyAdded = EditableTable.rowSearch(id);
                    if(!alreadyAdded){
                        EditableTable.rowAdd(rowData);
                    }

                },
                onHideListEvent: function () {
                    $(pidPicker).val("").trigger("change");
                }
            },
            requestDelay: 400
        };

        var EditableTable = {

            options: {
                //addButton: '#addToTable',
                table: '#datatable-editable',
                total: '#subtotal',
                pTotal: '#total',
                vlTotal: '#volumen_total',
                vlTotalReal: '#volumen_total_real',
                descuento: '#descuento',
                vlCantidad: '#cantidad_total',
                dialog: {}
            },

            initialize: function () {
                this
                    .setVars()
                    .build()
                    .events();
            },

            setVars: function () {

                this.$table = $(this.options.table);
                this.$addButton = $(this.options.addButton);
                this.$total = $(this.options.total);
                this.$pTotal = $(this.options.pTotal);
                this.$vlTotal = $(this.options.vlTotal);
                this.$vlTotalReal = $(this.options.vlTotalReal);
                this.$descuento = $(this.options.descuento);
                this.$vlCantidad = $(this.options.vlCantidad);
                // dialog
                this.dialog = {};
                this.dialog.$wrapper = $(this.options.dialog.wrapper);
                this.dialog.$cancel = $(this.options.dialog.cancelButton);
                this.dialog.$confirm = $(this.options.dialog.confirmButton);

                return this;
            },

            build: function () {
                this.datatable = this.$table.DataTable({
                    aoColumns: [
                        { "bOrderable": false },
                        null,
                        null,
                        null,
                        null,
                        null,
                        null,
                        null,
                        { "bSortable": false }
                    ],
                    language: {url: "<?=base_url()?>assets/backend/assets/datatables/spanish.json"},
                    pageLength:50,
                    footerCallback: function (tfoot, data, start, end, display) {
                        var api = this.api(), data;
                        fnFooterCallback(api);
                    },
                    order: []
                });
                window.dt = this.datatable;
                return this;
            },

            events: function () {
                var _self = this;

                this.$table
                    .on('click', 'a.save-row', function (e) {
                        e.preventDefault();
                        _self.rowSave($(this).closest('tr'));
                    })
                    .on('click', 'a.cancel-row', function (e) {
                        e.preventDefault();
                        _self.rowCancel($(this).closest('tr'));
                    })
                    .on('click', 'a.edit-row', function (e) {
                        e.preventDefault();
                        _self.rowEdit($(this).closest('tr'));
                    })
                    .on('click', 'a.remove-row', function (e) {
                        e.preventDefault();
                        var $row = $(this).closest('tr');
                        swal({
                            title               : 'Está seguro?',
                            text                : "Desea eliminar la file indicada!",
                            type                : 'warning',
                            showCancelButton    : true,
                            confirmButtonText   : 'Confirmar'
                        }).then(function () {
                            _self.rowRemove($row);
                            swal({
                                title   :'Eliminado!',
                                text    :'Fila eliminada',
                                type    :'success',
                                timer   :3000
                            })
                        })

                    });

                this.$addButton.on('click', function (e) {
                    // console.log('agregar');
                    e.preventDefault();
                    _self.rowAdd();
                });

                return this;
            },

            // ==========================================================================================
            // ROW FUNCTIONS
            // ==========================================================================================
            rowAdd: function (paramData) {

                this.$addButton.attr({'disabled': 'disabled'});
                var actions,data,$row;
                actions = [
                    '<a href="#" class="hidden on-editing save-row"><i class="fa fa-save"></i></a>',
                    '<a href="#" class="hidden on-editing cancel-row"><i class="fa fa-times"></i></a>',
                    '<a href="#" class="on-default edit-row"><i class="fa fa-pencil"></i></a>',
                    '<a href="#" class="on-default remove-row"><i class="fa fa-trash-o"></i></a>'
                ].join(' ');
                var arrCell = [];
                $.each(paramData,function (index,value){
                    arrCell.push(value);
                });
                arrCell.push(actions);
                console.log(arrCell);
                data = this.datatable.row.add(arrCell);
                $row = this.datatable.row(data[0]).nodes().to$();
                $row.addClass('adding').find('td:last').addClass('actions');
                this.rowEdit($row);
                this.datatable.draw();

            },

            rowSearch: function(searchParam){
                var result = false;
                this.datatable.rows().every( function () {
                    var d = this.data();
                    if(d[0]==searchParam){
                        result = true;
                    }
                });
                return result;
            },

            rowCancel: function ($row) {
                var _self = this,$actions,i,data;

                if ($row.hasClass('adding')) {
                    this.rowRemove($row);
                } else {

                    data = this.datatable.row($row.get(0)).data();
                    this.datatable.row($row.get(0)).data(data);
                    $actions = $row.find('td.actions');
                    if ($actions.get(0)) {
                        this.rowSetActionsDefault($row);
                    }

                    this.datatable.draw();
                }
            },

            rowEdit: function ($row) {
                var _self = this,data;
                data = this.datatable.row($row.get(0)).data();
                $row.children('td').each(function (i) {
                    var $this = $(this);
                    var valueMedida = 0;
                    var vPriceMl = 0;
                    if ($this.hasClass('actions')) {
                        _self.rowSetActionsEditing($row);
                    } else {
                        switch(i){
                            case 2:
                                $this.addClass('sMedida');
                                valueMedida = ($this.attr('data-selected'))?$this.attr('data-selected'):0;
                                var sMedidas = $("<select class=\"selectItem sMedidas\" >");
                                var selected = "";
                                $.each(medidasDefault[data[0]], function (key, value) {
                                    selected = (key == valueMedida) ? 'selected="selected"' : '';
                                    sMedidas.append('<option value="'+value.id+'" '+ selected + ' data-factor="'+value.factor+'" data-valor="'+value.valor +'" >'+value.descripcion+'</option>');
                                });
                                sMedidas.append("</select>");
                                $this.html(sMedidas);
                                sMedidas.select2({'width': '100%'});
                                sMedidas.on('select2:select', function (e) {
                                    var element = $(e.target).find(':selected');
                                    var fPrice = $this.parent().find('td:eq(3) .price');
                                    var fPriceMl = $this.parent().find('td:eq(4) .price-ml');
                                    var dataFactor = $(element).data('factor');
                                    var vPriceMl = roundNumber(fPrice.val()/dataFactor,vtFloatPres);
                                    $(fPriceMl).val(vPriceMl);
                                });
                                if (valueMedida > 0) {
                                    console.log('medida asignada: '+valueMedida);
                                    sMedidas.val(valueMedida);
                                    sMedidas.trigger('change');
                                } else {
                                    console.log('seleccionar el primero');
                                    sMedidas.find('option:first').attr('selected', 'selected');
                                }
                                break;
                            case 3:
                                $this.html('<input type="number" class="form-control input-block price" value="' + unFormatDecimal(data[i]) + '"/>'); break;
                            case 4:
                                $this.html('<input type="number" class="form-control input-block price-ml" value="' + unFormatDecimal(data[i]) + '"/>'); break;
                            case 5:
                                $this.html('<input type="number" class="form-control input-block quantity" value="' + unFormatDecimal(data[i]) + '"/>'); break;
                            case 6:
                                $this.html('<input type="number" class="form-control input-block adjustment" value="' + unFormatDecimal(data[i]) + '"/>'); break;
                            case 7:
                                $this.html('<input type="number" class="form-control input-block subtotal" value="' + unFormatDecimal(data[i]) + '"/>'); break;
                            default:
                                $this.text(data[i]); break;
                        }
                    }
                });

                $row.find('.price').off('change').on('change',function(e){ fnPriceChange(e,$row); });
                $row.find('.adjustment').off('change').on('change',function(e){ fnAdjustmentChange(e,$row); });
                $row.find('.sMedidas').off('change').on('change',function(e){ fnPriceChange(e,$row); });
                $row.find('.quantity').off('change').on('change',function(e){ fnQuantityChange(e,$row); });
                $row.find('.sMedidas').trigger('select2:select');

                fnEnableRowEdit($row);

            },

            rowSave: function ($row) {
                var _self = this,$actions,values = [];
                if ($row.hasClass('adding')) {
                    this.$addButton.removeAttr('disabled');
                    $row.removeClass('adding');
                }
                values = $row.find('td').map(function () {
                    var $this = $(this);
                    var $field = null;
                    var valor = 0;
                    if ($this.hasClass('actions')) {
                        _self.rowSetActionsDefault($row);
                        return _self.datatable.cell(this).data();
                    } else {
                        if(($this.find('input').length > 0)){
                            $field = $this.find('input');
                            valor = new Decimal($field.val());
                            if ($field.is( "[type=text]" )) {
                                return $field.val();
                            }else{
                                if($field.hasClass('adjustment')){
                                    return setDecimalFormat($field.val());
                                }else{
                                    return setDecimalFormat($field.val());
                                }
                            }
                        } else if ($this.find('select').length > 0){
                            $field = $this.find('select');
                            $this.attr('data-selected',$field.val());
                            $this.attr('data-factor',$field.find('option:selected').attr('data-factor'));
                            $this.attr('data-valor',$field.find('option:selected').attr('data-valor'));
                            $this.addClass('sMedida');
                            return $.trim($field.find('option:selected').text());
                        } else {
                            return $.trim($this.text());
                        }
                    }
                });
                this.datatable.row($row.get(0)).data(values);
                $actions = $row.find('td.actions');
                if ($actions.get(0)) { this.rowSetActionsDefault($row); }
                this.updateTotal();
                this.datatable.draw();
                editRowOn = false;
            },

            rowRemove: function ($row) {
                if ($row.hasClass('adding')) {
                    this.$addButton.removeAttr('disabled');
                }
                this.datatable.row($row.get(0)).remove().draw();
                editRowOn = false;
            },

            rowSetActionsEditing: function ($row) {
                $row.find('.on-editing').removeClass('hidden');
                $row.find('.on-default').addClass('hidden');
            },

            rowSetActionsDefault: function ($row) {
                $row.find('.on-editing').addClass('hidden');
                $row.find('.on-default').removeClass('hidden');
            },

            serialize: function () {
                var result = [];
                this.datatable.rows().every( function () {
                    var nodeMeasure = $(this.cell(this.index(), 2).node());
                    var mid = ($(nodeMeasure).data('selected')) ? $(nodeMeasure).data('selected') : 0;
                    var eid = ($(nodeMeasure).attr('data-estante'))?$(nodeMeasure).attr('data-estante'):0;
                    var d = this.data();
                    var pid = d[0];
                    var measure = d[2];
                    var price = d[3];
                    var priceMl = d[4];
                    var quantity = d[5];
                    var mesQuantity = d[6];
                    var subtotal = d[7];
                    quantity = setDecimalFormat(unFormatDecimal(quantity));
                    result.push({
                        id: pid,
                        precio: unFormatDecimal(price),
                        precio_ml: unFormatDecimal(priceMl),
                        cantidad: unFormatDecimal(quantity),
                        cantidad_medida: unFormatDecimal(mesQuantity),
                        subtotal: unFormatDecimal(subtotal),
                        medida: measure,
                        mid: mid,
                        eid: eid
                    });
                });
                return result;
            },

            updateTotal: function () {
                var total = 0;
                var vlTotal = 0;
                var vl = 0;
                var cantidad = 0;
                var cantidadTotal = 0;
                var subtotal = 0;
                this.datatable.rows().every(function () {
                    var d = this.data();
                    var tipo = $(this.node()).data('tipo');
                    cantidad = unFormatDecimal(d[5]);               // numeral().unformat(d[5]);    // columna de cantidad
                    vl = unFormatDecimal(d[6]);                     // numeral().unformat(d[6]);    // columna de ajuste
                    subtotal = unFormatDecimal(d[7]);               //numeral().unformat(d[7]);     // columna subtotal
                    cantidadTotal+=cantidad;
                    if(parseInt(tipo)!==1){ vlTotal += vl; }
                    total += subtotal;
                });
                this.$total.val(setDecimalFormat(total));
                this.$vlTotal.val(setDecimalFormat(roundNumber(vlTotal,vtFloatPres)));
                this.$vlTotalReal.val(vlTotal);
                this.$vlCantidad.val(setDecimalFormat(cantidadTotal));
                this.$descuento.val(total);
                fnUpdateGoteo(this.$vlCantidad);
                fnUpdateTotalPedido();
                fnFooterCallback(this.datatable);
            }

        };

        EditableTable.initialize();

        var fnUpdateGoteo = function(vlTotal){
            var vlt = vlTotal.val();
            console.log("vlt:"+vlt);
            var vGoteo  = new Decimal(vlt/24);
            console.log("vGoteo: "+vGoteo);
            $("#goteo").val(setDecimalFormat(vGoteo));
            $("#goteo_real").val(vGoteo);
        };

        var fnUpdateTotalPedido = function(){

            var subtotal = unFormatDecimal($('#subtotal').val());
            var $tipoInstitucion = $('#tipo-institucion');
            var vCostoFijo = ($('#costo_fijo').val().length>0)?unFormatDecimal($('#costo_fijo').val()):0;
            var vDescuento = ($('#descuento').val().length>0)?unFormatDecimal($('#descuento').val()):0;
            var vGanancia = ($('#ganancia').val().length>0)?unFormatDecimal($('#ganancia').val()):0;
            var vPagoDoctor = ($('#pago_doctor').val().length>0)?unFormatDecimal($('#pago_doctor').val()):0;
            var totalSinImp = roundNumber(subtotal+vCostoFijo+vPagoDoctor,1);
            if($tipoInstitucion.val() === 'PRIVADA'){
                totalSinImp = totalSinImp - vDescuento;
            }
            var iva10 = roundNumber(totalSinImp*0.1,2);
            var iva5 = roundNumber(totalSinImp*0.05,2);
            var total = totalSinImp;
            var esIVA5 = ($('#aplica_iva5').prop('checked'))?true:false;
            var esIVA10 = ($('#aplica_iva10').prop('checked'))?true:false;
            if(esIVA5){
                total = totalSinImp+iva5;
            }else if(esIVA10){
                total = totalSinImp+iva10;
            }
            $('#costo_fijo').val(setDecimalFormat(vCostoFijo));
            $('#descuento').val(setDecimalFormat(vDescuento));
            $('#ganancia').val(setDecimalFormat(vGanancia));
            $('#pago_doctor').val(setDecimalFormat(vPagoDoctor));
            $('#iva_5').val(setDecimalFormat(iva5));
            $('#iva_10').val(setDecimalFormat(iva10));
            $('#total').val(setDecimalFormat(total));

            fnCheckRangoDescuento();

        };

        var fnCheckRangoDescuento = function(){

            var $tipoInstitucion = $('#tipo-institucion');
            var $descuento = $('#descuento');
            var $total = $('#total');
            var vlt = unFormatDecimal($('#volumen_total').val());
            var descuento = ($.isNumeric($descuento.val()))?$descuento.val():0;
            var total = unFormatDecimal($total.val());
            $descuento.prop('readonly',true);
            switch($tipoInstitucion.val()){
                case 'FUNDACION':
                    $descuento.val(setDecimalFormat(roundNumber(descuento,vtFloatPres)));
                    $(rango_fundacion).each(function (i,elem) {
                        if(vlt >= elem.min && vlt <= elem.max){
                            if(i == (rango_fundacion.length -1)){
                                descuento = roundNumber(0,2);
                                $descuento.val(setDecimalFormat(descuento));
                                $descuento.prop('readonly',false);
                            }else{
                                descuento = roundNumber((total - elem.limitePrecio),2);
                                $total.val(setDecimalFormat(elem.limitePrecio));
                                $descuento.val(setDecimalFormat(descuento));
                            }
                        }
                    });
                    break;
                case 'MILITAR':
                    $descuento.val(setDecimalFormat(descuento));
                    $(rango_militar).each(function (i,elem) {
                        if(vlt >= elem.min && vlt <= elem.max){
                            descuento = roundNumber(total-elem.limitePrecio,2);
                            $total.val(setDecimalFormat(elem.limitePrecio));
                            $descuento.val(setDecimalFormat(descuento));
                        }
                    });
                    break;
                case 'PRIVADA':
                    descuento = roundNumber(0,2);
                    $descuento.val(setDecimalFormat(descuento));
                    $descuento.prop('readonly',false);
                    break;
            }
        };

        var fnQuantityChange = function(e,$row){
            var tdMedida = $row.find('.sMedida');
            var measureSelect = $(tdMedida).find('.sMedidas');
            var measureFactor = $(measureSelect).find(':selected').attr('data-factor');
            var measureValor = $(measureSelect).find(':selected').attr('data-valor');
            var fcValue = 0;
            var quantity = $(e.target).val();
            var price = $row.find('.price').val();
            var priceMl = price;
            var subtotal = 0;
            if(editRowOn){
                if($('#fc').val().length > 0){                      /* CANTIDAD CALCULADA SEGUN EL VALOR DE AJUSTE */
                    fcValue=$('#fc').val()*quantity;
                    fcValue=setFloatValue(fcValue);
                }
                if($row.data('tipo') !== 1){                        /* PRECIO PARA ESPECIALIDAD FARMACEUTICA */
                    priceMl = priceMl/measureFactor;
                }else{                                              /* PRECIO PARA DISPOSITIVO MEDICO */
                    fcValue = quantity;
                }
                subtotal = (fcValue*measureValor)*priceMl;
                subtotal = setFloatValue(subtotal);
                console.log('adjustment value from quantityChange: '+fcValue);
                $row.find('.adjustment').val(fcValue);
                $row.find('.subtotal').val(subtotal);
            }

        };

        var fnAdjustmentChange = function(e,$row){
            var tdMedida = $row.find('.sMedida');
            var measureSelect = $(tdMedida).find('.sMedidas');
            var measureFactor = $(measureSelect).find(':selected').attr('data-factor');
            var measureValor = $(measureSelect).find(':selected').attr('data-valor');
            var fcValue = 0;
            var adjustment = $(e.target).val();
            var quantity = $row.find('.quantity').val();
            var price = $row.find('.price').val();
            var priceMl = price;
            var subtotal = 0;
            if($('#fc').val().length > 0){                      /* CANTIDAD CALCULADA SEGUN EL VALOR DE AJUSTE */
                fcValue=adjustment;
                fcValue=setFloatValue(fcValue);
            }
            if($row.data('tipo') !== 1){                        /* PRECIO PARA ESPECIALIDAD FARMACEUTICA */
                priceMl = priceMl/measureFactor;
            }else{                                              /* PRECIO PARA DISPOSITIVO MEDICO */
                fcValue = adjustment;
            }
            subtotal = (fcValue*measureValor)*priceMl;
            subtotal = setFloatValue(subtotal);
            $row.find('.subtotal').val(subtotal);
        };

        var fnPriceChange = function(e,$row){

            var tdMedida = $row.find('.sMedida');
            var measureSelect = $(tdMedida).find('.sMedidas');
            var measureFactor = $(measureSelect).find(':selected').attr('data-factor');
            var measureValor = $(measureSelect).find(':selected').attr('data-valor');
            var fcValue = 0;
            var price = $row.find('.price').val();
            var priceMl = price;
            var quantity = $row.find('.quantity').val();
            var subtotal = 0;
            if (editRowOn) {
                if ($('#fc').val().length > 0) {                      /* CANTIDAD CALCULADA SEGUN EL VALOR DE AJUSTE */
                    fcValue = $('#fc').val() * quantity;
                    fcValue = setFloatValue(fcValue);
                }
                if ($row.data('tipo') !== 1) {                        /* PRECIO PARA ESPECIALIDAD FARMACEUTICA */
                    priceMl = priceMl / measureFactor;
                } else {                                              /* PRECIO PARA DISPOSITIVO MEDICO */
                    fcValue = quantity;
                }
                subtotal = (fcValue * measureValor) * priceMl;
                subtotal = setFloatValue(subtotal);
                $row.find('.price-ml').val(roundNumber(priceMl,vtFloatPres));
                $row.find('.adjustment').val(fcValue);
                $row.find('.subtotal').val(subtotal);
            }
        };

        var fnFooterCallback = function (api) {

            var precioMl = 0;
            var cantidadTotal = 0;
            var ajusteTotal = 0;
            var subTotal = 0;
            api.rows().every(function () {
                var d = this.data();
                var tipo = $(this.node()).data('tipo');
                if (tipo !== 1) {
                    cantidadTotal += unFormatDecimal(d[5]);
                    ajusteTotal += unFormatDecimal(d[6]);
                }
                if(unFormatDecimal(d[4]) > 0){
                    precioMl += unFormatDecimal(d[4]);
                }
                subTotal += unFormatDecimal(d[7]);
            });

            var vlPrecio = roundNumber(precioMl,vtFloatPres);
            var vlCantidadTotal = roundNumber(cantidadTotal,vtFloatPres);
            var vlAjusteTotal = roundNumber(ajusteTotal,vtFloatPres);
            var vlSubTotal = subTotal;
            EditableTable.$vlCantidad.val(vlCantidadTotal);
            console.log("vlCantidad.val(): "+EditableTable.$vlCantidad.val());

            $(api.column(4).footer()).html(setDecimalFormat(vlPrecio));
            $(api.column(5).footer()).html(setDecimalFormat(vlCantidadTotal));
            $(api.column(6).footer()).html(setDecimalFormat(vlAjusteTotal));
            $(api.column(7).footer()).html(setDecimalFormat(vlSubTotal));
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
                                    text: item.nombre_completo,
                                    id: item.id,
                                    edad: item.edad,
                                    tipo: item.id,
                                    codigo: item.codigo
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
                    $(data.element).attr('data-codigo',data.codigo);
                    return data.text;
                },
                templateSelection: function (data,container) {
                    $(data.element).attr('data-edad',data.edad);
                    $(data.element).attr('data-tipo',data.tipo);
                    $(data.element).attr('data-codigo',data.codigo);
                    return data.text;
                },
                minimumInputLength: 1,
                width:'100%',
                language: "es",
            };
        };

        var fnSelectTextObject = function(url){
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
                                    text: item.nombre_completo,
                                    id: item.nombre_completo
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
                    $(data.element).attr('data-codigo',data.codigo);
                    return data.text;
                },
                templateSelection: function (data,container) {
                    $(data.element).attr('data-edad',data.edad);
                    $(data.element).attr('data-tipo',data.tipo);
                    $(data.element).attr('data-codigo',data.codigo);
                    return data.text;
                },
                minimumInputLength: 1,
                width:'100%',
                language: "es",
            };
        };

        var fnEnableRowEdit = function(row){
            row.find('.price').on('focus',function(e){ editRowOn = true; }).on('click',function(e){ editRowOn = true; });
            row.find('.sMedidas').on('focus',function(e){ editRowOn = true; }).on('click',function(e){ editRowOn = true; });
            row.find('.adjustment').on('focus',function(e){ editRowOn = true; }).on('click',function(e){ editRowOn = true; });
            row.find('.quantity').on('focus',function(e){ editRowOn = true; }).on('click',function(e){ editRowOn = true; });
        };

        var fnPickSelected = function(){
            var arrPID = [];
            $('input[type="checkbox"].pid').each(function(idx,item){
                if($(item).is(':checked')){
                    arrPID.push($(item).val());
                }
            });
            return arrPID;
        };

        var changeDate = function(){
            var a = ($('#aa').val().length > 0)?$('#aa').val():0;
            var m = ($('#mm').val().length > 0)?$('#mm').val():0;
            var d = ($('#dd').val().length > 0)?$('#dd').val():0;
            var fecha = deltaDate(new Date(),d,m,a);
            $('#fecha_nacimiento').val(fecha.toLocaleDateString());
        };

        pidPicker.easyAutocomplete(options);

        $("#frmPedido").submit(function (event) {
            $('<input>').attr({
                type    : 'hidden',
                id      : 'detalle',
                name    : 'detalle'
            }).appendTo(this);
            $('#detalle').val(JSON.stringify(EditableTable.serialize()));
            return true;
        });

        $("#btnCancel").on('click',function(e){
            console.log(JSON.stringify(EditableTable.serialize()));
            //$('#frmPedido').reset();
        });

        $("#btnPrint").on('click',function(e){
            var arrPID = fnPickSelected();
            if (arrPID.length > 0) {
                if ($('#tamaño').find(':selected').data('tipo') == 'CHICO') {
                    var win = window.open('<?=base_url(), $base_modulo?>/rotulo/' + arrPID.toString().replace(/,/g, '_'), '_blank');
                } else {
                    var win = window.open('<?=base_url(), $base_modulo?>/rotuloGrande/' + arrPID.toString().replace(/,/g, '_'), '_blank');
                }
                win.focus();
            } else {
                swal({
                    title: "Atención!",
                    html: 'Debe seleccionar al menos un pedido',
                    timer: 3000,
                    type: 'warning',
                    showConfirmButton: false
                }).catch(swal.noop);
            }
        });

        $("#tipo-institucion").change(function(){ EditableTable.updateTotal(); });

        $("#ganancia").on('change',function(e){
            var porcGanancia = 0;
            var total = unFormatDecimal($('#total').val());
            if($(this).val().length>0 && $.isNumeric($(this).val())){
                porcGanancia = unFormatDecimal($(this).val());
            }
            ganancia = roundNumber(total*(porcGanancia/100),vtFloatPres);
            $(this).val(setDecimalFormat(ganancia));
            fnUpdateTotalPedido();
        });

        $("#unitario_volumen_doctor").on('change',function(e){
            var uvd = 0;
            var vlt = unFormatDecimal($('#volumen_total').val());
            if($(this).val().length>0 && $.isNumeric($(this).val())){
                uvd = unFormatDecimal($(this).val());
            }
            $('#pago_doctor').val(setDecimalFormat(roundNumber((uvd*vlt),vtFloatPres)));
        });

        $("#costo_fijo").on('change',function(e){
            if($.isNumeric($(this).val())){
                $(this).val(setDecimalFormat($(this).val()));
            }else{
                $(this).val(0);
            }
            fnUpdateTotalPedido();
        });

        $("#pago_doctor").on('change',function(e){
            var valor = ($.isNumeric($(this).val()))?setDecimalFormat($(this).val()):0;
            $(this).val(valor);
            fnUpdateTotalPedido();
        });

        $(".toggle").bootstrapToggle({
            on:'SI',
            off:'NO'
        }).on('change',function(){
            $(this).val(($(this).prop('checked'))?'S':'N');
        });

        $("#prod_adelantada").bootstrapToggle({
            on  :'SI',
            off :'NO'
        }).on('change',function(){
            $(this).val(($(this).prop('checked'))?'S':'N');
            if($(this).prop('checked')){
                $('.fecha').removeClass('adelantada_dias_off').addClass('adelantada_dias_on');
                $('.dias').removeClass('adelantada_dias_off').addClass('adelantada_dias_on');
            }else{
                $('.fecha').removeClass('adelantada_dias_on').addClass('adelantada_dias_off');
                $('.dias').removeClass('adelantada_dias_on').addClass('adelantada_dias_off');
            }
        });

        $("#aplica_iva5").change(function(){
            if($('#aplica_iva10').prop('checked')){
                $('#aplica_iva10').bootstrapToggle('off');
            }
            fnUpdateTotalPedido();
        });

        $("#aplica_iva10").change(function(){
            if($('#aplica_iva5').prop('checked')){
                $('#aplica_iva5').bootstrapToggle('off');
            }
            fnUpdateTotalPedido();
        });

        sPaciente.on('select2:select',function(e){
            var data = e.params.data;
            $('#edad_paciente').val(data.edad);
            $('#codigo_fnd').val(data.codigo);
        });

        sPaciente.select2(fnSelectObject("<?=base_url()?>cms/usuarios/getPacientes"));

        sInstitucion.on('change',function(e){ EditableTable.updateTotal(); });

        sInstitucion.select2(fnSelectObject("<?=base_url()?>cms/usuarios/getInstituciones"));

        sMedico.on('change',function(e){ EditableTable.updateTotal(); });

        sMedico.select2(fnSelectTextObject("<?=base_url()?>cms/usuarios/getMedicos"));

        $( "#fc" ).on('change',function(e){
            if (isNaN($(this).val())) {
                $(this).val( $.trim( unFormatDecimal($(this).val()) ));
            }
        });

        $( "#descuento" ).on('change',function(e){ fnUpdateTotalPedido(); });

        $( "#selectAll" ).on('click',function(e){
            var arrPID = [];
            $('input[type="checkbox"].pid').each(function(idx,item){
                if($(item).is(':checked')){
                    arrPID.push($(item).val());
                }
            });
            if (arrPID.length > 0) {
                $('input[type="checkbox"].pid').prop('checked',false);
                $(this).removeClass('btn-primary').addClass('btn-default');
                $(this).find('i').removeClass('fa-check-square-o').addClass('fa-check-square');
            }else{
                $('input[type="checkbox"].pid').prop('checked',true);
                $(this).removeClass('btn-default').addClass('btn-primary');
                $(this).find('i').removeClass('fa-check-square').addClass('fa-check-square-o');
            }
        });

        $( ".datepicker" ).datepicker({ language: "es",setDate:"1",autoclose:true });

        $( "#fecha_pedido" ).change(function(e){
            e.preventDefault();
            $.ajax({
                method: "POST",
                url: "<?=base_url()?>cms/pedidos/get_lote_fecha",
                data: {
                    fecha_pedido: (hasValue($('#fecha_pedido')))?$('#fecha_pedido').val():""
                }
            }).done(function( data ) {
                //var obj = $.parseJSON(data);
                var obj = data;
                $('#lote').val(obj.data.valor);
                focusableCtrl[$(e.target).prop('tabindex')+1].trigger('focus');
                $(e.target).datepicker('close');
            });
        });

        $( "#btnPresVolumenTotal" ).on('click',function(e){
            var btnSave = $('#mdl-precision .btn-info');
            var vtField = $('#volumen_total');
            var vtRealField = $('#volumen_total_real');
            var vtValue = 0;
            console.log('pickup data value: '+vtFloatPres);
            $('#mdl-precision #ref').val($(this).prop('id'));
            $('#mdl-precision #valor').val(vtFloatPres);
            $('#mdl-precision').modal('show');
            btnSave.unbind('click');
            btnSave.on('click',function(e){
                var $btn = $("#btnPresVolumenTotal");
                $btn.data('float',$('#mdl-precision #valor').val());
                console.log('after set: '+$btn.data('float'));
                vtFloatPres = $btn.data('float');
                if(parseFloat(vtField.val())){
                    vtValue = (vtRealField.val());
                    console.log('antes vt real: '+vtValue);
                    console.log('luego vt real: '+roundNumber(vtValue,$btn.data('float')));
                    vtValue = roundNumber(vtValue,$btn.data('float'));
                    vtField.val(setDecimalFormat(vtValue))
                }
                $('#mdl-precision').modal('hide');
            });
            $('#mdl-precision #valor').on('input',evtInputModal);
        });

        $( "#btnPresGoteo" ).on('click',function(e){
            var btnSave = $('#mdl-precision .btn-info');
            var gtField = $('#goteo');
            var gtValue = 0;
            $('#mdl-precision #ref').val($(this).prop('id'));
            $('#mdl-precision #valor').val(gtFloatPres).focus();
            $('#mdl-precision').modal('show');
            btnSave.unbind('click');
            btnSave.on('click',function(e){
                var $btn = $("#btnPresGoteo");
                $btn.data('float',$('#mdl-precision #valor').val());
                gtFloatPres = $btn.data('float');
                if(parseFloat(gtField.val())){
                    fnUpdateGoteo(EditableTable.$vlCantidad);
                    gtValue = unFormatDecimal(gtField.val());
                    gtValue = roundNumber(gtValue,$btn.data('float'));
                    gtField.val(setDecimalFormat(gtValue))
                }
                $('#mdl-precision').modal('hide');
            });
            $('#mdl-precision #valor').on('input',evtInputModal);
        });

        $( "#mdl-precision" ).on('shown.bs.modal', function () {
            $('#mdl-precision #valor').trigger('focus');
        });

        $( "#btnAddPaciente" ).on('click',function(e){
            var $mdl = $("#mdl-paciente");
            $mdl.find("form")[0].reset();
            $mdl.find('.msg-alert').html('');
            $mdl.modal("show");
            $mdl.find("#aa").off('change').on('change',function(e){ changeDate(); });
            $mdl.find("#mm").off('change').on('change',function(e){ changeDate(); });
            $mdl.find("#dd").off('change').on('change',function(e){ changeDate(); });
            $mdl.find("button.submit").on('click',function(e){
                var atributos = {};
                $mdl.find('.atributos input').each(function () {
                    atributos[$(this).data('id')] = $(this).val()
                });
                $.ajax({
                    method: "POST",
                    url: "<?=base_url()?>cms/usuarios/addUsuario",
                    data: {
                        nombre: (hasValue($mdl.find("#nombre")))?$mdl.find("#nombre").val():"",
                        apellido: (hasValue($mdl.find("#apellido")))?$mdl.find("#apellido").val():"",
                        prefijo: (hasValue($mdl.find("#prefijo")))?$mdl.find("#prefijo").val():"",
                        telefono: (hasValue($mdl.find("#telefono")))?$mdl.find("#telefono").val():"",
                        telefono_1: (hasValue($mdl.find("#telefono_1")))?$mdl.find("#telefono_1").val():"",
                        telefono_2: (hasValue($mdl.find("#telefono_2")))?$mdl.find("#telefono_2").val():"",
                        movil: (hasValue($mdl.find("#movil")))?$mdl.find("#movil").val():"",
                        tipo_persona: (hasValue($mdl.find("#tipo_persona")))?$mdl.find("#tipo_persona").val():"",
                        codigo_fnd: (hasValue($mdl.find("#codigo_fnd")))?$mdl.find("#codigo_fnd").val():"",
                        fecha_nacimiento: (hasValue($mdl.find("#fecha_nacimiento")))?$mdl.find("#fecha_nacimiento").val():"",
                        tipos_usuarios_id: (hasValue($mdl.find("#tipos_usuarios_id")))?$mdl.find("#tipos_usuarios_id").val():"",
                        atributo:atributos
                    }
                }).done(function( data ) {
                    var obj = $.parseJSON(data);
                    $mdl.find('.msg-alert').html(generateInlineAlert((obj.tipo==2)?'success':'',obj.msg));
                    if(obj.tipo === 2){
                        window.setTimeout(function(){
                            $mdl.find("form")[0].reset();
                            $mdl.find('.msg-alert').html('');
                        },4000);
                    }
                });
            });
        });

        $( "#btnAddInstitucion" ).on('click',function(e){
            var $mdl = $("#mdl-institucion");
            $mdl.find("form")[0].reset();
            $mdl.find('.msg-alert').html('');
            $mdl.find('#archivos').fileinput({
                deleteUrl: "<?=base_url() . $base_modulo?>/eliminarArchivo",
                browseClass: "btn btn-default",
                browseLabel: "Seleccionar archivos",
                browseIcon: "<i class=\"glyphicon glyphicon-picture\"></i>",
                removeLabel: "Eliminar archivos",
                initialPreviewFileType: 'image',
                previewFileIcon: '<i class="fa fa-file"></i>',
                preferIconicPreview: false,
                previewFileIconSettings: previewFileIconSettings,
                previewFileExtSettings: previewFileExtSettings ,
                initialPreviewAsData: true,
                showUpload: false,
                showClose: false
            });
            $mdl.modal("show");
            $mdl.find("button.submit").on('click',function(e){
                $.ajax({
                    method: "POST",
                    url: "<?=base_url()?>cms/usuarios/addUsuario",
                    data: {
                        nombre: (hasValue($mdl.find("#nombre")))?$mdl.find("#nombre").val():"",
                        ruc: (hasValue($mdl.find("#ruc")))?$mdl.find("#ruc").val():"",
                        email: (hasValue($mdl.find("#email")))?$mdl.find("#email").val():"",
                        ciudades_id: (hasValue($mdl.find("#ciudades_id")))?$mdl.find("#ciudades_id").val():"",
                        telefono: (hasValue($mdl.find("#telefono")))?$mdl.find("#telefono").val():"",
                        telefono_1: (hasValue($mdl.find("#telefono_1")))?$mdl.find("#telefono_1").val():"",
                        telefono_2: (hasValue($mdl.find("#telefono_2")))?$mdl.find("#telefono_2").val():"",
                        movil: (hasValue($mdl.find("#movil")))?$mdl.find("#movil").val():"",
                        tipos_usuarios_id: (hasValue($mdl.find("#tipos_usuarios_id")))?$mdl.find("#tipos_usuarios_id").val():""
                    }
                }).done(function( data ) {
                    var obj = $.parseJSON(data);
                    $mdl.find('.msg-alert').html(generateInlineAlert((obj.tipo==2)?'success':'',obj.msg));
                    if(obj.tipo === 2){
                        window.setTimeout(function(){
                            $mdl.find("form")[0].reset();
                            $mdl.find('.msg-alert').html('');
                        },4000);
                    }
                });
            });
        });

        $( "#btnAddMedico" ).on('click',function(e){
            var $mdl = $("#mdl-medico");
            $mdl.find("form")[0].reset();
            $mdl.find('.msg-alert').html('');
            $mdl.modal("show");
            $mdl.find("button.submit").on('click',function(e){
                e.preventDefault();
                $(this).prop('disabled',true);
                $.ajax({
                    method: "POST",
                    url: "<?=base_url()?>cms/usuarios/addUsuario",
                    data: {
                        nombre: (hasValue($mdl.find("#nombre")))?$mdl.find("#nombre").val():"",
                        apellido: (hasValue($mdl.find("#apellido")))?$mdl.find("#apellido").val():"",
                        prefijo: (hasValue($mdl.find("#prefijo")))?$mdl.find("#prefijo").val():"",
                        telefono: (hasValue($mdl.find("#telefono")))?$mdl.find("#telefono").val():"",
                        movil: (hasValue($mdl.find("#movil")))?$mdl.find("#movil").val():"",
                        fecha_nacimiento: (hasValue($mdl.find("#fecha_nacimiento")))?$mdl.find("#fecha_nacimiento").val():"",
                        tipos_usuarios_id: (hasValue($mdl.find("#tipos_usuarios_id")))?$mdl.find("#tipos_usuarios_id").val():""
                    }
                }).done(function( data ) {
                    var obj = $.parseJSON(data);
                    $mdl.find("button.submit").prop('disabled',false);
                    $mdl.find('.msg-alert').html(generateInlineAlert((obj.tipo==2)?'success':'',obj.msg));
                    if(obj.tipo === 2){
                        window.setTimeout(function(){
                            $mdl.find("form")[0].reset();
                            $mdl.find('.msg-alert').html('');
                        },4000);
                    }
                });
            });
        });

        $( "#btnCopiar" ).on('click',function(e){
            var arrPedidos = fnPickSelected();
            if (arrPedidos.length > 0) {
                var $mdl = $("#mdl-copy");
                $mdl.find("#cp_pedidos").val(arrPedidos.toString());
                $mdl.find("form")[0].reset();
                $mdl.find('.msg-alert').html('');
                $mdl.find('#cp_prod_adelantada').bootstrapToggle({
                    on  :'SI',
                    off :'NO'
                }).on('change',function(){
                    $(this).val(($(this).prop('checked'))?'S':'N');
                    if($(this).prop('checked')){
                        $mdl.find('.cp_fecha').removeClass('adelantada_dias_off').addClass('adelantada_dias_on');
                        $mdl.find('.cp_dias').removeClass('adelantada_dias_off').addClass('adelantada_dias_on');
                    }else{
                        $mdl.find('.cp_fecha').removeClass('adelantada_dias_on').addClass('adelantada_dias_off');
                        $mdl.find('.cp_dias').removeClass('adelantada_dias_on').addClass('adelantada_dias_off');
                    }
                });
                $mdl.modal("show");
                $mdl.find("button.submit").on('click',function(e) {
                    $mdl.find("#frmCopiarPedidos").submit();
                });
            } else {
                swal({
                    title: "Atención!",
                    html: 'Debe seleccionar al menos un pedido',
                    timer: 3000,
                    type: 'warning',
                    showConfirmButton: false
                }).catch(swal.noop);
            }
        });

        $( "#btnSeguimiento" ).on('click',function(e){
            var arrPedidos = fnPickSelected();
            if (arrPedidos.length > 0) {
                var $mdl = $("#mdl-seguimiento");
                $mdl.find("#sgm_pedidos").val(arrPedidos.toString());
                $mdl.find("form")[0].reset();
                $mdl.find('.msg-alert').html('');
                $mdl.modal("show");
                $mdl.find("button.submit").on('click',function(e) {
                    $mdl.find("#frmSeguimientosPedidos").submit();
                });
            } else {
                swal({
                    title: "Atención!",
                    html: 'Debe seleccionar al menos un pedido',
                    timer: 3000,
                    type: 'warning',
                    showConfirmButton: false
                }).catch(swal.noop);
            }
        });

        shortcut.add("f2",function(){
            var table = window.dt;
            table.rows().every(function(idx,tblLoop,rowLoop){
                var d = $(this.node()).find('.edit-row');
                d.trigger('click');
                // console.log(d);
            });

        });

        shortcut.add("f10",function(){
            var table = window.dt;
            table.rows().every(function(){
                var d = $(this.node()).find('.save-row');
                d.trigger('click');
            });

        });

        shortcut.add("f3",function(){
            $('#btnPanelCabecera').trigger('click');
        });

        shortcut.add("f4",function(){
            $('#btnPanelDetalle').trigger('click');
        });

        <?php if($edit): ?>
        $('#pid').trigger('change');
        <?php endif; ?>

        var focusableCtrl = [
            $("#fecha_pedido"),
            $("#pid"),
            $("#iid"),
            $("#edad_paciente"),
            $("#sala"),
            $("#indicado_por"),
            $("#peso_paciente"),
            $("#diagnostico"),
            $("#kcal_np_gr_n"),
            $("#n"),
            $("#vct"),
            $("#kcal_np"),
            $("#tipo-institucion"),
            $("#codigo_fnd")
        ];

        $.each(focusableCtrl,function (idx,elem) {
            elem.prop('tabindex',idx);
            var nextIdx = ((idx+1)<focusableCtrl.length)?idx+1:0;
            if(elem.hasClass('select2') || elem.hasClass('select2-usuario')){ /* --- si es un selector --- */
                elem.on('select2:select',function(evt){
                    console.log('siguiente!!!');
                    focusableCtrl[nextIdx].trigger('focus');
                });
            }
        })

        $( 'a[data-toggle="tab"]' ).on( 'shown.bs.tab', function( evt ) {
            var anchor = $( evt.target ).attr( 'href' );
            if(anchor === "#nuevo"){
                //$("#fecha_pedido").focus();
            }
        });

    }).apply( this, [ jQuery ]);

</script>
