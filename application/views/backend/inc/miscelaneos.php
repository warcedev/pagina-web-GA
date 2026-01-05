<script language="javascript">
    var checkDelete = function(event){
        swal({
            title: "Eliminar elemento?",
            text: "Ya no podrás revertir ésta acción!",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Eliminar",
            cancelButtonText: "Cancelar",
            closeOnConfirm: false
        }).then(
            function () { window.location = $(event).data('url'); },    // CONFIRM ACTION
            function (dismiss) {}                                       // CANCEL ACTION - NOTHING TO DO
        ).catch(swal.noop);
    };

    var checkCancel = function(event){
        swal({
            title: "Deseas cancelar la operación?",
            text: "Ya no podrás revertir ésta acción!",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Confirmar",
            cancelButtonText: "Cancelar",
            closeOnConfirm: false
        }).then(
            function () { window.location = $(event).data('url'); },    // CONFIRM ACTION
            function (dismiss) {}                                       // CANCEL ACTION - NOTHING TO DO
        ).catch(swal.noop);
    };

    var checkDrop = function(event){
        swal({
            title: "Deseas vaciar el contenedor?",
            text: "Ya no podrás revertir ésta acción!",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Confirmar",
            cancelButtonText: "Cancelar",
            closeOnConfirm: false
        }).then(
            function () { window.location = $(event).data('url'); },    // CONFIRM ACTION
            function (dismiss) {}                                       // CANCEL ACTION - NOTHING TO DO
        ).catch(swal.noop);
    };

    var checkDeleteContenedor = function(event){
        swal({
            title: "Deseas eliminar el contenedor?",
            text: "Ya no podrás revertir ésta acción!",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Confirmar",
            cancelButtonText: "Cancelar",
            closeOnConfirm: false
        }).then(
            function () { window.location = $(event).data('url'); },    // CONFIRM ACTION
            function (dismiss) {}                                       // CANCEL ACTION - NOTHING TO DO
        ).catch(swal.noop);
    };

</script> 