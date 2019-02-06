$(document).ready(function () {
    $('select#id_cliente_cadastrado').select2({placeholder: 'Pesquisar cliente'});
    $('select#id_servico').select2({placeholder: 'Selecione o serviço'});
    $('select#id_profissional').select2({placeholder: 'Selecione o profissional'});
    $('select#id_produto').select2({placeholder: 'Selecione o produto'});
    $('#no_cliente').characterCounter();
    $('#dt_nascimento').inputmask({"mask": "99/99/9999", showMaskOnHover: false});  //static mask
    $('#nu_telefone').inputmask({"mask": "(99) 99999-9999", showMaskOnHover: false}); //specifying options
    $('.counter').each(function () {
        $(this).prop('Counter',0).animate({
            Counter: $(this).text()
        }, {
            duration: 2000,
            easing: 'swing',
            step: function (now) {
                $(this).text(now.toFixed(2).replace('.', ','));
            }
        });
    });
    $('#btn-fechar-comanda').on("click", function(){
        swal({
            title: "Tem certeza?",
            text: "Você não poderá mais alterar esta comanda!",
            type: "warning",
            showCancelButton: true,
            cancelButtonText: "Cancelar",
            confirmButtonText: "Finalizar",
            confirmButtonColor: "#26a69a",
            closeOnConfirm: false
        }, function (confirm) {
            if (confirm) {
                $('#fechar-comanda-form').submit();
            }
        });
    });
    $('#btn-limpar-cliente-select').on("click", function(){
        $('#id_cliente_cadastrado').val(null).trigger('change');
    });
});