$(document).ready(function () {
    $('select#id_cliente_cadastrado').select2({placeholder: 'Pesquisar cliente'});
    $('select#id_servico').select2({placeholder: 'Selecione o serviço'});
    $('select#id_profissional').select2({placeholder: 'Selecione o profissional'});
    $('#dt_nascimento').inputmask({"mask": "99/99/9999", showMaskOnHover: false});  //static mask
    $('#btn-limpar-cliente-select').on("click", function(){
        $('#id_cliente_cadastrado').val(null).trigger('change');
    });
});