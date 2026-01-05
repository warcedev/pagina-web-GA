
<script language="javascript">
    numeral.language('es');
    (function($){

        var arrEstantes = [];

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
            "language": {url: "<?=base_url()?>assets/backend/assets/datatables/spanish.json"}
        });
        oTable.fnSort([[0, 'desc']]);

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

        $(".simple-select2").select2({'width':'100%'});

        $('.datepicker').datepicker({language:"es"});

        var pidPicker = $("#picker");

        var options = {
            url: function (phrase) {
                return "<?=base_url()?>cms/productos/getProductosProveedor/"+$("#proveedor_id").val();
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
                    var precio = unFormatDecimal($(pidPicker).getSelectedItemData().precio);
                    var subtotal = precio*0;
                    var medidas = $(pidPicker).getSelectedItemData().medidas;
                    var rowData = [];
                    var alreadyAdded = EditableTable.rowSearch(id);
                    rowData.push(id);                                               /* ---- PID ---- */
                    rowData.push($(pidPicker).getSelectedItemData().descripcion);   /* ---- PRODUCTO ---- */
                    rowData.push(precio);                                           /* ---- PRECIO ---- */
                    rowData.push(0);                                                /* ---- CANTIDAD ---- */
                    rowData.push(0);                                                /* ---- CANTIDAD-DECLARADA ---- */
                    rowData.push(medidas[0].id);                                    /* ---- MEDIDAS ---- */
                    rowData.push("");                                               /* ---- LOTE ---- */
                    rowData.push("");                                               /* ---- VENCIMIENTO ---- */
                    rowData.push(setDecimalFormat(subtotal,2));                     /* ---- SUBTOTAL ---- */
                    /***********************/
                    if(!alreadyAdded){
                        EditableTable.rowAdd(rowData,medidas);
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
                table: '#datatable-editable',
                total: '#total',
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
                    .on('click', 'a.locate-row', function (e) {
                        e.preventDefault();
                        _self.rowLocate($(this).closest('tr'));
                    })
                    .on('click', 'a.remove-row', function (e) {
                        e.preventDefault();
                        var $row = $(this).closest('tr');
                        swal({
                            title: 'Está seguro?',
                            text: "Desea eliminar la fila indicada!",
                            type: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Confirmar'
                        }).then(function () {
                            _self.rowRemove($row);
                            _self.updateTotal();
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
                this.rowEdit($row,medidas);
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

            rowLocate: function ($row) {
                var _self = this,$actions,i,data;
                var did = $('#depositos_id').val();
                var elemRowID = $row.find('.rowID');
                if(arrEstantes[did] === undefined){

                    var request = $.ajax({
                        url: "<?=base_url()?>cms/estantes/getContenedoresDeposito",
                        method: "POST",
                        data: {did: did}
                    });
                    request.success(function(data){
                        console.log('ya tenemos los estantes? '+(arrEstantes[did] != undefined));
                        if(arrEstantes[did] === undefined){
                            arrEstantes[did] = $.parseJSON(data);
                        }
                        var obj = $.parseJSON(data);
                        if(obj.status){
                            fnShowModalEstantes(elemRowID,$.parseJSON(data))
                        }else{
                            showAlert("Atención!","No se pudieron obtener datos del contenedor",3000,2);
                        }
                        $('.contenedor').on('click',function(e){
                            var elem = $(this);
                            var mdl = $('#mdl-contenedores');
                            elemRowID.attr('data-estante',elem.data('cid'));
                            mdl.modal('hide');
                        });
                    });
                    request.fail(function (jqXHR, textStatus) {
                        showAlert("Atención!",textStatus,3000,3);
                    });

                }else{
                    fnShowModalEstantes(elemRowID,arrEstantes[did]);
                    $('.contenedor').on('click',function(e){
                        var elem = $(this);
                        var mdl = $('#mdl-contenedores');
                        elemRowID.attr('data-estante',elem.data('cid'));
                        mdl.modal('hide');
                    });
                }
            },

            rowEdit: function ($row) {

                var _self = this,data;
                data = this.datatable.row($row.get(0)).data();
                $row.children('td').each(function (i) {
                    var $this = $(this);
                    var valueMedida = 0;
                    if ($this.hasClass('actions')) {
                        _self.rowSetActionsEditing($row);
                    } else {
                        switch(i){
                            case 2:
                                $this.html('<input type="number" class="form-control input-block price" value="' + numeral().unformat(data[i]) + '"/>');
                                break;
                            case 3:
                                $this.html('<input type="number" class="form-control input-block quantity" value="' + numeral().unformat(data[i]) + '"/>');
                                break;
                            case 4:
                                $this.html('<input type="number" class="form-control input-block doc_qtty" value="' + numeral().unformat(data[i]) + '"/>');
                                break;
                            case 5:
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
                                            sMedidas.append("<option value=\"" + value.id + "\" " + selected + " data-valor=\"" + value.valor + "\" data-factor=\"" + value.factor + "\" >" + value.descripcion + "</option>");
                                        });
                                        sMedidas.append("</select>");
                                        $this.html($(sMedidas).val(data[i]));
                                        sMedidas.select2({'width': '100%'});
                                        sMedidas.on('select2:select', function (e) {
                                            $this.parent().find('td:eq(2) input').trigger('change');
                                            $this.parent().find('td:eq(6) input').trigger('focus');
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
                            case 6:
                                $this.html('<input type="text" class="form-control input-block lote" value="' + data[i] + '"/>');
                                break;
                            case 7:
                                $this.html('<input type="text" class="form-control input-block vencimiento datepicker" value="' + (data[i]) + '"/>');
                                $this.find('.datepicker').datepicker({language:"es"});
                                break;
                            case 8:
                                $this.html('<input type="number" class="form-control input-block subtotal" value="' + numeral().unformat(data[i]) + '"/>');
                                break;
                            default:
                                $this.text(data[i]);
                                break;
                        }
                    }
                });
                $row.find('.doc_qtty').on('change',function(e){
                    fnQuantityChange(e,$row);
                });
                $row.find('.price').on('change',function(e){
                    fnPriceChange(e,$row);
                });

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
                                return $field.val();
                            }else{
                                return setDecimalFormat($field.val());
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
                    var nodeMeasure = $(this.cell(this.index(),5).node());
                    var nodeID = $(this.cell(this.index(),0).node());
                    var mid = ($(nodeMeasure).attr('data-selected'))?$(nodeMeasure).attr('data-selected'):0;
                    var eid = ($(nodeID).attr('data-estante'))?$(nodeID).attr('data-estante'):0;
                    var d = this.data();
                    var pid = d[0];
                    var price = d[2];
                    var quantity = d[3];
                    var doc_qtty = d[4];
                    var medida = d[5];
                    var lote = d[6];
                    var vencimiento = d[7];
                    var subtotal = d[8];
                    result.push({
                        id: pid,
                        precio: unFormatDecimal(price),
                        cantidad: unFormatDecimal(quantity),
                        cantidad_declarada: unFormatDecimal(doc_qtty),
                        lote: lote,
                        vencimiento: vencimiento,
                        subtotal: unFormatDecimal(subtotal),
                        medida: medida,
                        mid: mid,
                        eid: eid
                    });
                });
                return result;
            },

            updateTotal: function () {
                var total = 0;
                this.datatable.rows().every( function () {
                    var d = this.data();
                    var subtotal = unFormatDecimal(d[8]);
                    total+=subtotal;
                });
                this.$total.val(setDecimalFormat(total,2));
                fnFooterCallback(this.datatable);
            }

        };

        EditableTable.initialize();

        $("#picker").easyAutocomplete(options);

        $('#frmPedido').submit(function (event) {
            $('<input>').attr({
                type    : 'hidden',
                id      : 'detalle',
                name    : 'detalle'
            }).appendTo(this);
            $('#detalle').val(JSON.stringify(EditableTable.serialize()));
            return true;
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
                }
            });
            if(arrPID.length > 0){
                var win = window.open('<?=base_url(),$base_modulo?>/rotulo/'+arrPID.toString().replace(',','_'), '_blank');
                win.focus();
            }else{
                swal({
                    title	: "Atención!",
                    html	: 'Debe seleccionar al menos un pedido',
                    timer	: 3000,
                    type	: 'warning',
                    showConfirmButton: false
                }).catch(swal.noop);
            }
        });

        var fnQuantityChange = function (e,$row){
            var elem = $(e.target);
            var tdMedida = $row.find('.sMedida');
            var measureSelect = $(tdMedida).find('.sMedidas');
            var measureFactor = $(measureSelect).find(':selected').data('factor');
            var measureValor = $(measureSelect).find(':selected').data('valor');
            var quantity = elem.val();
            var price = $row.find('.price').val();
            var subtotal = (quantity*measureValor)*price;
            $row.find('.subtotal').val(subtotal);
        };

        var fnPriceChange = function (e,$row){
            var elem = $(e.target);
            var tdMedida = $row.find('.sMedida');
            var measureSelect = $(tdMedida).find('.sMedidas');
            var measureFactor = $(measureSelect).find(':selected').data('factor');
            var measureValor = $(measureSelect).find(':selected').data('valor');
            var price = elem.val();
            var quantity = $row.find('.doc_qtty').val();
            var subtotal = (quantity*measureValor)*price;
            $row.find('.subtotal').val(subtotal);
        }

        var fnFooterCallback = function (api) {
            var cantidadTotal = api
                .column(3)
                .data()
                .reduce(function (a, b) {
                    return unFormatDecimal(a) + unFormatDecimal(b);
                }, 0);

            var cantidadMedidaTotal = api
                .column(4)
                .data()
                .reduce(function (a, b) {
                    return unFormatDecimal(a) + unFormatDecimal(b);
                }, 0);

            var subTotal = api
                .column(8)
                .data()
                .reduce(function (a, b) {
                    return unFormatDecimal(a) + unFormatDecimal(b);
                }, 0);

            var vlCantidadTotal = unFormatDecimal(cantidadTotal);
            var vlCantidadMedidaTotal = unFormatDecimal(cantidadMedidaTotal);
            var vlSubTotal = unFormatDecimal(subTotal);

            $(api.column(3).footer()).html(setDecimalFormat(vlCantidadTotal));
            $(api.column(4).footer()).html(setDecimalFormat(vlCantidadMedidaTotal));
            $(api.column(8).footer()).html(setDecimalFormat(vlSubTotal));
        };

        var fnShowModalEstantes = function(elemRowID,jsonData){

            var obj = jsonData;
            var mdl = $('#mdl-contenedores');
            var mdlContent = mdl.find('.elements');
            var row = null;
            var selected = "";
            var selectedEstante = 0 ;
            mdlContent.html('');

            row = $('<div></div>');
            $.each(obj.data,function(idx,elem) {
                selected = '';
                selectedEstante = elemRowID.attr('data-estante');
                if(selectedEstante == elem.id){
                    selected=' bg-primary';
                };
                console.log(selectedEstante+' - '+elem.id +' - '+ (elemRowID.data('estante') == elem.id));
                row.append('<div class="col-sm-1 col-md-2 contenedor" data-cid="' + elem.id + '">' +
                    '<div class="panel ' + selected + '">' +
                    '<div class="panel-body">' +
                    '<div class="h2  m-t-10">' + elem.items + '</div>' +
                    '<p class=" text-muted m-b-10">' + elem.etiqueta + '</p>' +
                    '<span class="label label-default">' + elem.estante + '</span>' +
                    '</div>' +
                    '</div>' +
                    '</div>'
                );
            });
            mdlContent.append(row);
            mdlContent.append('<div class="clearfix"></div>');
            mdl.modal('show');

        }

    }).apply( this, [ jQuery ]);

</script>
