
<script language="javascript">
    numeral.language('es');
    (function($){

        var arrEstantes = [];
        var arrMedidas = [];
        var arrLotes = [];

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
                return "<?=base_url()?>cms/productos/getProductosRemision";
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
                    var medidas = $(pidPicker).getSelectedItemData().medidas;
                    var lotes = $(pidPicker).getSelectedItemData().lotes;
                    var rowData = [];
                    rowData.push(id);
                    rowData.push($(pidPicker).getSelectedItemData().descripcion);
                    rowData.push(0);                                    /* ---- CANTIDAD ---- */
                    rowData.push(medidas[0].id);                        /* ---- MEDIDA ---- */
                    rowData.push(lotes[0].id);                          /* ---- LOTE ---- */
                    rowData.push("");                                   /* ---- ORIGEN ---- */
                    rowData.push("");                                   /* ---- DESTINO ---- */
                    /***********************/
                    arrLotes[id] = lotes;
                    arrMedidas[id] = medidas;
                    EditableTable.rowAdd(rowData,medidas);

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
                    .on('click', 'a.locate-origen', function (e) {
                        e.preventDefault();
                        _self.rowLocateOrigen($(this).closest('tr'));
                    })
                    .on('click', 'a.locate-destino', function (e) {
                        e.preventDefault();
                        _self.rowLocateDestino($(this).closest('tr'));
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

            rowLocateOrigen: function ($row) {

                var _self = this,$actions,i,data;
                var did = $('#origen_depositos_id').val();
                var targetElement = $row.find('.data-origen');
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
                            fnShowModalEstantes(targetElement,$.parseJSON(data))
                        }else{
                            showAlert("Atención!","No se pudieron obtener datos del contenedor",3000,2);
                        }
                        $('.contenedor').on('click',function(e){
                            var elem = $(this);
                            var mdl = $('#mdl-contenedores');
                            targetElement.attr('data-estante',elem.data('cid'));
                            mdl.modal('hide');
                        });
                    });
                    request.fail(function (jqXHR, textStatus) {
                        showAlert("Atención!",textStatus,3000,3);
                    });

                }else{
                    fnShowModalEstantes(targetElement,arrEstantes[did]);
                    $('.contenedor').on('click',function(e){
                        var elem = $(this);
                        var mdl = $('#mdl-contenedores');
                        targetElement.attr('data-estante',elem.data('cid'));
                        mdl.modal('hide');
                    });
                }
            },

            rowLocateDestino: function ($row) {
                var _self = this,$actions,i,data;
                var did = $('#destino_depositos_id').val();
                var targetElement = $row.find('.data-destino');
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
                            fnShowModalEstantes(targetElement,$.parseJSON(data))
                        }else{
                            showAlert("Atención!","No se pudieron obtener datos del contenedor",3000,2);
                        }
                        $('.contenedor').on('click',function(e){
                            var elem = $(this);
                            var mdl = $('#mdl-contenedores');
                            targetElement.attr('data-estante',elem.data('cid'));
                            mdl.modal('hide');
                        });
                    });
                    request.fail(function (jqXHR, textStatus) {
                        showAlert("Atención!",textStatus,3000,3);
                    });

                }else{
                    fnShowModalEstantes(targetElement,arrEstantes[did]);
                    $('.contenedor').on('click',function(e){
                        var elem = $(this);
                        var mdl = $('#mdl-contenedores');
                        targetElement.attr('data-estante',elem.data('cid'));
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
                    var valueLote = 0;
                    var pid = data[0];
                    if ($this.hasClass('actions')) {
                        _self.rowSetActionsEditing($row);
                    } else {
                        switch(i){
                            case 2:
                                $this.html('<input type="number" class="form-control input-block quantity" value="' + unFormatDecimal(data[i]) + '"/>');
                                break;
                            case 3:
                                $this.addClass('sMedida');
                                valueMedida = ($this.attr('data-selected'))?$this.attr('data-selected'):0;
                                if(arrMedidas[pid] == undefined){
                                    $.ajax({
                                        url: "<?=base_url()?>cms/productos/getMedidasProducto/" + data[0],
                                        type: "POST",
                                        success: function (msg) {
                                            fnShowMedidas($.parseJSON(msg),valueMedida,$this,data[i]);
                                        }
                                    });

                                }else{
                                    fnShowMedidas(arrMedidas[pid],valueMedida,$this,data[i]);
                                }
                                break;
                            case 4:
                                // $this.html('<input type="text" class="form-control input-block lote" value="' + data[i] + '"/>');
                                valueLote = ($this.attr('data-selected'))?$this.attr('data-selected'):0;
                                fnShowLotes(arrLotes[pid],valueLote,$this,data[i]);
                                break;
                            case 5:
                                $this.addClass('data-origen');
                                $this.html('<a href="#" class="hidden on-editing locate-origen"><i class="ion-android-locate"></i> Origen</a>');
                                break;
                            case 6:
                                $this.addClass('data-destino');
                                $this.html('<a href="#" class="hidden on-editing locate-destino"><i class="ion-android-locate"></i> Destino</a>');
                                break;
                            default:
                                $this.text(data[i]);
                                break;
                        }
                    }
                });
                $row.find('.doc_qtty').on('change',function(e){ fnQuantityChange(e,$row); });
                $row.find('.price').on('change',function(e){ fnPriceChange(e,$row); });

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
                    var nodeMeasure = $(this.cell(this.index(),3).node());
                    var nodeOrigen = $(this.cell(this.index(),5).node());
                    var nodeDestino = $(this.cell(this.index(),6).node());
                    var mid = ($(nodeMeasure).attr('data-selected'))?$(nodeMeasure).attr('data-selected'):0;
                    var eidOrig = ($(nodeOrigen).attr('data-estante'))?$(nodeOrigen).attr('data-estante'):0;
                    var eidDest = ($(nodeDestino).attr('data-estante'))?$(nodeDestino).attr('data-estante'):0;
                    var d = this.data();
                    var pid = d[0];
                    var quantity = d[2];
                    var medida = d[3];
                    var lote = d[4];
                    var ubicacionOrigen = d[5];
                    var ubicacionDestino = d[6];
                    result.push({
                        id: pid,
                        cantidad: unFormatDecimal(quantity),
                        cantidad_declarada: unFormatDecimal(quantity),
                        lote: lote,
                        medida: medida,
                        origen: ubicacionOrigen,
                        destino: ubicacionDestino,
                        eid_origen: eidOrig,
                        eid_destino: eidDest,
                        mid: mid
                    });
                });
                return result;
            },

            updateTotal: function () {
                var total = 0;
                this.datatable.rows().every( function () {
                    var d = this.data();
                    var subtotal = unFormatDecimal(d[8]);
                    //var subtotal = d[8];
                    total+=subtotal;
                });
                fnFooterCallback(this.datatable);
            }

        };

        EditableTable.initialize();

        $("#picker").easyAutocomplete(options);

        $('#frmRemision').submit(function (event) {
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

        var fnShowMedidas = function(data,valueMedida,$this,nodeValue){
            var medidas = data;
            var sMedidas = $("<select class=\"selectItem sMedidas\" >");
            var selected = "";
            $.each(medidas, function (key, value) {
                selected = (value.id == valueMedida) ? 'selected="selected"' : '';
                sMedidas.append("<option value=\"" + value.id + "\" " + selected + " data-valor=\"" + value.valor + "\" data-factor=\"" + value.factor + "\" >" + value.descripcion + "</option>");
            });
            sMedidas.append("</select>");
            $this.html($(sMedidas).val(nodeValue));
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
        };

        var fnShowLotes = function(data,valueLote,$this,nodeValue){
            var lotes = data;
            var sLotes = $("<select class=\"selectItem sLotes\" >");
            var selected = "";
            $.each(lotes, function (key, value) {
                selected = (value.id == valueLote) ? 'selected="selected"' : '';
                sLotes.append("<option value=\"" + value.id + "\" " + selected + " data-valor=\"" + value.lote + "\" >" + value.lote + "</option>");
            });
            sLotes.append("</select>");
            $this.html($(sLotes).val(nodeValue));
            sLotes.select2({'width': '100%'});
            sLotes.on('select2:select', function (e) {
                $this.parent().find('td:eq(2) input').trigger('change');
                $this.parent().find('td:eq(6) input').trigger('focus');
            });
            if (valueLote> 0) {
                sLotes.val(valueLote).trigger('change');
            } else {
                sLotes.find('option:first').attr('selected', 'selected');
                sLotes.trigger('change');
            }
        };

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
                .column(2)
                .data()
                .reduce(function (a, b) {
                    return unFormatDecimal(a) + unFormatDecimal(b);
                }, 0);

            var vlCantidadTotal = unFormatDecimal(cantidadTotal);
            $(api.column(2).footer()).html(setDecimalFormat(vlCantidadTotal));
        };

        var fnShowModalEstantes = function(parentElement,jsonData){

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
                selectedEstante = parentElement.attr('data-estante');
                if(selectedEstante === elem.id){
                    selected=' bg-primary';
                };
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
