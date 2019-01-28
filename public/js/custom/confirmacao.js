$(document).ready(function () {
    $( ".modal-confirmacao" ).each(function() {
        $(this).on("click", function(){
            var url = $(this).data('url');
            swal({
                title: "Tem certeza?",
                text: "Você está prestes a excluir definitivamente este registro!",
                type: "warning",
                showCancelButton: true,
                cancelButtonText: "Cancelar",
                confirmButtonText: "Excluir",
                confirmButtonColor: "#DD6B55",
                closeOnConfirm: false
            }, function () {
                window.location.replace(url);
            });
        });
    });
});
