
<script language="javascript">
    numeral.language('es');
    (function($){

        var dataSerie = null;

        $('.summernote').summernote({
            height: 200,                 // set editor height
            minHeight: null,             // set minimum height of editor
            maxHeight: null,             // set maximum height of editor
            focus: true,                 // set focus to editable area after initializing summernote
            callbacks: {
                onChange: function (contents, $editable) { }
            }
        });

        if($('#tbl-data').length > 0){
            var oTable = $('#tbl-data').dataTable({
                "bJQueryUI": true,
                "sPaginationType": "full_numbers",
                "bProcessing": true,
                "sAjaxSource": "<?=$ajax_url?>",
                "language": {url: "<?=base_url()?>assets/backend/assets/datatables/spanish.json"},
                "pageLength":50
            });

            oTable.fnSort([[0, 'desc']]);
        }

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

        if(pidPicker.length > 0) {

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

                        var id = $(pidPicker).getSelectedItemData().id;
                        var precio = numeral().unformat($(pidPicker).getSelectedItemData().precio);
                        var iva5 = 0;
                        var iva10 = 0;
                        var subtotal = precio*0;
                        var medidas = $(pidPicker).getSelectedItemData().medidas;
                        var rowData = [];
                        rowData.push(id);
                        rowData.push($(pidPicker).getSelectedItemData().descripcion);
                        rowData.push(precio);
                        rowData.push(medidas[0].id);
                        rowData.push(0);
                        rowData.push(numeral(iva5).format('0,0.00'));
                        rowData.push(numeral(iva10).format('0,0.00'));
                        rowData.push("IVA-10");
                        rowData.push(numeral(subtotal).format('0,0.00'));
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

            $("#picker").easyAutocomplete(options);
        }

        var cidPicker = $("#clientPicker");

        var optionsCliente = {
            url: function (phrase) {
                return "<?=base_url()?>cms/usuarios/getClientes";
            },
            getValue: function (element) {
                return element.nombre;
            },
            ajaxSettings: {
                dataType: "json",
                method: "POST",
                data: {
                    dataType: "json"
                }
            },
            preparePostData: function (data) {
                data.phrase = $(cidPicker).val();
                return data;
            },
            list: {
                onSelectItemEvent: function () {
                    var data = $(cidPicker).getSelectedItemData();
                    $('#cid').val(data.id);

                },
                onHideListEvent: function () {
                    $(cidPicker).val("").trigger("change");
                }
            },
            requestDelay: 400
        };

        var EditableTable = {

            options: {
                //addButton: '#addToTable',
                table: '#datatable-editable',
                total: '#subtotal',
                descuento: '#descuento',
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
                this.$descuento = $(this.options.descuento);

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
                        { "searchable": true },
                        null,
                        null,
                        null,
                        null,
                        null,
                        null,
                        null,
                        null,
                        {"bSortable": false}
                    ],
                    language: {url: "<?=base_url()?>assets/backend/assets/datatables/spanish.json"},
                    pageLength:50,
                    footerCallback: function (tfoot, data, start, end, display) {
                        var api = this.api(), data;
                        fnFooterCallback(api);
                    }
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
                            title: 'Está seguro?',
                            text: "Desea eliminar la file indicada!",
                            type: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Confirmar'
                        }).then(function () {
                            _self.rowRemove($row);
                            swal({
                                title:'Eliminado!',
                                text:'Fila eliminada',
                                type:'success',
                                timer:3000
                            })
                        })

                    });

                this.$addButton.on('click', function (e) {
                    console.log('agregar');
                    e.preventDefault();
                    _self.rowAdd();
                });

                return this;
            },

            // ==========================================================================================
            // ROW FUNCTIONS
            // ==========================================================================================
            rowAdd: function (paramData,medidas) {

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
                data = this.datatable.row.add(arrCell);
                $row = this.datatable.row(data[0]).nodes().to$();
                $row.addClass('adding').find('td:last').addClass('actions');
                this.rowEdit($row);
                this.datatable.order([0, 'asc']).draw();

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
                    var valueMedida,valueTipoImp = 0;
                    if ($this.hasClass('actions')) {
                        _self.rowSetActionsEditing($row);
                    } else {
                        switch(i){
                            case 2:
                                $this.html('<input type="number" class="form-control input-block price" value="' + numeral().unformat(data[i]) + '"/>');
                                break;
                            case 3:
                                $this.addClass('sMedida');
                                valueMedida = ($this.attr('data-selected'))?$this.attr('data-selected'):0;
                                $.ajax({
                                    url: "<?=base_url()?>cms/productos/getMedidasProducto/" + data[0],
                                    type: "POST",
                                    success: function (msg) {
                                        var medidas = $.parseJSON(msg);
                                        var sMedidas = $("<select class=\"selectItem sMedidas\" >");
                                        var selected = "";
                                        $.each(medidas, function (key, value) {
                                            selected = (value.id == valueMedida) ? 'selected="selected"' : '';
                                            sMedidas.append("<option value=\"" + value.id + "\" " + selected + " data-factor=\"" + value.factor + "\" >" + value.descripcion + "</option>");
                                        });
                                        sMedidas.append("</select>");
                                        $this.html($(sMedidas).val(data[i]));
                                        sMedidas.select2({'width': '100%'});
                                        sMedidas.on('select2:select', function (e) {
                                            $this.parent().find('td:eq(2) input').trigger('change');
                                            $this.parent().find('td:eq(4) input').trigger('focus');
                                        });
                                        if (valueMedida > 0) {
                                            sMedidas.val(valueMedida).trigger('change');
                                        } else {
                                            sMedidas.find('option:first').attr('selected', 'selected');
                                            sMedidas.trigger('change');
                                        }
                                    }
                                });
                                break;
                            case 4:
                                $this.html('<input type="text" class="form-control input-block quantity" value="' + unFormatDecimal(data[i]) + '"/>');
                                break;
                            case 5:
                                $this.html('<input type="text" readonly class="form-control input-block iva5" value="' + unFormatDecimal(data[i]) + '"/>');
                                break;
                            case 6:
                                $this.html('<input type="number" readonly class="form-control input-block iva10" value="' + unFormatDecimal(data[i]) + '"/>');
                                break;
                            case 7:
                                valueTipoImp = ($this.attr('data-selected'))?$this.attr('data-selected'):0;
                                var sTipoImp = $("<select class=\"tipoImp form-control\" >");
                                sTipoImp.append("<option value=\"IVA-5\" >IVA 5</option>");
                                sTipoImp.append("<option value=\"IVA-10\" >IVA 10</option>");
                                sTipoImp.append("</select>");
                                $this.html($(sTipoImp).val(data[i]));
                                console.log(valueTipoImp);
                                if (valueTipoImp !== 0) {
                                    sTipoImp.find('option[value='+valueTipoImp+']').attr('selected','selected');
                                    sTipoImp.trigger('change');
                                } else {
                                    sTipoImp.find('option:first').attr('selected', 'selected');
                                    sTipoImp.trigger('change');
                                }
                                break;
                            case 8:
                                $this.html('<input type="numbeer" readonly class="form-control input-block subtotal" value="' + numeral().unformat(data[i]) + '"/>');
                                break;
                            default:
                                $this.text(data[i]);
                                break;
                        }
                    }
                });
                $row.find('.quantity').on('change',function(e){ fnUpdateRowValues(e,$row); }).on('blur',function(e){ fnUpdateRowValues(e,$row); });
                $row.find('.price').on('change',function(e){ fnUpdateRowValues(e,$row); }).on('blur',function(e){ fnUpdateRowValues(e,$row); });
                $row.find('.tipoImp').on('change',function(e){ fnUpdateRowValues(e,$row); }).on('blur',function(e){ fnUpdateRowValues(e,$row); });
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
                    if ($this.hasClass('actions')) {
                        _self.rowSetActionsDefault($row);
                        return _self.datatable.cell(this).data();
                    } else {
                        if(($this.find('input').length > 0)){
                            $field = $this.find('input');
                            if ($field.is( "[type=text]" )) {
                                if(isNaN($field.val())){
                                    return $field.val();
                                }else{
                                    return $.trim(setDecimalFormat($field.val()))
                                }
                            }else{
                                return $.trim(setDecimalFormat($field.val()))
                            }
                        } else if ($this.find('select').length > 0){
                            $field = $this.find('select');
                            if($field.hasClass('sMedidas')){ /* --- SELECT MEDIDAS --- */
                                $this.attr('data-selected',$field.val());
                                $this.attr('data-factor',$field.find('option:selected').attr('data-factor'));
                                $this.addClass('sMedida');
                                return $.trim($field.find('option:selected').text());
                            }else{ /* --- SELECT TIPO IMPUESTO --- */
                                $this.attr('data-selected',$field.val());
                                $this.addClass('sTipoImp');
                                return $.trim($field.find('option:selected').text());
                            }
                        } else {
                            return $.trim($this.text());
                        }
                    }
                });

                this.datatable.row($row.get(0)).data(values);

                $actions = $row.find('td.actions');
                if ($actions.get(0)) {
                    this.rowSetActionsDefault($row);
                }
                this.updateTotal();
                this.datatable.draw();
            },

            rowRemove: function ($row) {
                if ($row.hasClass('adding')) {
                    this.$addButton.removeAttr('disabled');
                }
                this.datatable.row($row.get(0)).remove().draw();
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
                    var nodeMeasure = $(this.cell(this.index(),3).node());
                    var mid = ($(nodeMeasure).attr('data-selected'))?$(nodeMeasure).attr('data-selected'):0;
                    var measureFactor = ($(nodeMeasure).attr('data-selected'))?$(nodeMeasure).attr('data-factor'):1;
                    var d = this.data();
                    var pid = d[0];
                    var price = d[2];
                    var medida = d[3];
                    var quantity = d[4];
                    var iva5 = d[5];
                    var iva10 = d[6];
                    var subtotal = d[8];
                    console.log(measureFactor);
                    console.log(quantity * measureFactor);
                    result.push({
                        id: pid,
                        cantidad: unFormatDecimal(quantity),
                        cantidad_medida: (quantity*measureFactor),
                        subtotal: unFormatDecimal(subtotal),
                        precio: unFormatDecimal(price),
                        iva5: unFormatDecimal(iva5),
                        iva10: unFormatDecimal(iva10),
                        medida:medida,
                        mid:mid
                    });
                });
                return result;
            },

            updateTotal: function () {
                console.log("paso por el updateTotal!");
                var total = 0;
                this.datatable.rows().every( function () {
                    var d = this.data();
                    var subtotal = unFormatDecimal(d[8]);    // columna subtotal
                    total+=subtotal;
                });
                this.$total.val(roundNumber(total));
                fnUpdateTotalPedido(this.datatable.rows());
                fnFooterCallback(this.datatable);
            }

        };

        EditableTable.initialize();

        $('.toggle').bootstrapToggle({
            on:'SI',
            off:'NO'
        });

        $('.toggle').on('change',function(){
            console.log('checked: '+$(this).is(':checked'));
            $(this).val(($(this).prop('checked'))?'S':'N');
            console.log($(this).val());
        });

        $("#clientPicker").easyAutocomplete(optionsCliente);

        $('#frmVenta').submit(function (event) {
            if($()){

            }
            $('<input>').attr({
                type    : 'hidden',
                id      : 'detalle',
                name    : 'detalle'
            }).appendTo(this);
            $('#detalle').val(JSON.stringify(EditableTable.serialize()));
            return true;
        });

        $('#tipo_comprobante').on('change',function(e){
            getSerieTipoComprobante($(this).val(),dataSerie);
        });

        $('#btnCancel').on('click',function(e){
            console.log(JSON.stringify(EditableTable.serialize()));
            //$('#frmPedido').reset();
        });

        $('#btnPrint').on('click',function(e){
            var arrPID = [];
            $('input[type="checkbox"].pid').each(function(idx,item){
                if($(item).is(':checked')){
                    arrPID.push($(item).val());
                    console.log(arrPID);
                }
            });
            if(arrPID.length > 0){
                console.log(arrPID.toString().replace(/,/g,'_'));
                var win = window.open('<?=base_url(),$base_modulo?>/factura/'+arrPID.toString().replace(/,/g,'_'), '_blank');
                win.focus();
            }else{
                swal({
                    title	: "Atención!",
                    html	: 'Debe seleccionar al menos una venta',
                    timer	: 3000,
                    type	: 'warning',
                    showConfirmButton: false
                }).catch(swal.noop);
            }
        });

        var fnUpdateTotalPedido = function(rows){
            var subtotal = unFormatDecimal($('#subtotal').val());
            var tIva5   = 0;
            var tIva10  = 0;
            var total   = 0;
            // variables
            var d = {};
            var pid,quantity,subtotal,price,iva5,iva10 = 0;
            rows.every(function () {
                d = this.data();
                pid = d[0];
                price = d[2];
                quantity = d[4];
                iva5 = unFormatDecimal(d[5]);
                iva10 = unFormatDecimal(d[6]);
                subtotal = unFormatDecimal(d[8]);
                // totales
                tIva5+=iva5;
                tIva10+=iva10;
                total+=subtotal;
            });
            $('#iva_5').val(setDecimalFormat(tIva5));
            $('#iva_10').val(setDecimalFormat(tIva10));
            $('#total').val(setDecimalFormat(total));
        }

        var fnUpdateRowValues = function(e,$row){
            var tdMedida = $row.find('.sMedida');
            var measureSelect = $(tdMedida).find('.sMedidas');
            var measureFactor = $(measureSelect).find(':selected').attr('data-factor');
            var tipoImp = $row.find('.tipoImp').val();
            var precio = unFormatDecimal($row.find('.price').val());
            var cantidad = $row.find('.quantity').val();
            if (isNaN(cantidad)) {
                cantidad = unFormatDecimal(cantidad);
            }
            $row.find('.quantity').val(cantidad);
            var iva5 = 0;
            var iva10 = 0;
            console.log("tipo-impuesto: "+tipoImp);
            if(tipoImp === 'IVA-5'){
                iva5 = (precio/measureFactor)*(cantidad*measureFactor)/22;
            }else{
                iva10 = (precio/measureFactor)*(cantidad*measureFactor)/11;
            }
            var subtotal = (precio/measureFactor)*(cantidad*measureFactor);
            $row.find('.iva5').val(setFloatValue(iva5));
            $row.find('.iva10').val(setFloatValue(iva10));
            $row.find('.subtotal').val(setFloatValue(subtotal));
        }

        var fnFooterCallback = function (api) {
            var cantidadTotal = api
                .column(4)
                .data()
                .reduce(function (a, b) {
                    return numeral().unformat(a) + numeral().unformat(b);
                }, 0);

            var iva5Total = api
                .column(5)
                .data()
                .reduce(function (a, b) {
                    return numeral().unformat(a) + numeral().unformat(b);
                }, 0);

            var iva10Total = api
                .column(6)
                .data()
                .reduce(function (a, b) {
                    return numeral().unformat(a) + numeral().unformat(b);
                }, 0);

            var subTotal = api
                .column(8)
                .data()
                .reduce(function (a, b) {
                    return numeral().unformat(a) + numeral().unformat(b);
                }, 0);

            var vlCantidadTotal = numeral().unformat(cantidadTotal);
            var vlIva10Total = numeral().unformat(iva10Total);
            var vlIva5Total = numeral().unformat(iva5Total);
            var vlSubTotal = numeral().unformat(subTotal);

            $(api.column(4).footer()).html(numeral(vlCantidadTotal).format('0.0,'));
            $(api.column(5).footer()).html(numeral(vlIva5Total).format('0.0,'));
            $(api.column(6).footer()).html(numeral(vlIva10Total).format('0.0,'));
            $(api.column(8).footer()).html(numeral(vlSubTotal).format('0.0,'));
        };

        /***********************************************
         * MTD: Metodo GETTER de series de
         *      comprobantes por tipo (JSON)
         ***********************************************/
        function getSerieTipoComprobante(tipo,value) {
            $.ajax({
                type: "GET",
                url: '<?=base_url()?>cms/ventas/get_serie_tipo/'+tipo,
                success: function (data) {
                    $('#serie_comprobante').find('option').remove();
                    var resp = $.parseJSON(data);
                    populateSelect($('#serie_comprobante'), resp, value);
                }
            });
        }

        <?php if($edit): ?>
        dataSerie = '<?=$tipo_comprobante?>';
        $('#tipo_comprobante').val('<?=$tipo_comprobante?>');
        $('#tipo_comprobante').trigger('change');
        <?php endif; ?>

    }).apply( this, [ jQuery ]);
    
</script>
