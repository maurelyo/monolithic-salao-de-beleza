$(document).ready(function () {
    $('.tabs').tabs();
    // console.log(clientes);
    $('select#id_cliente_cadastrado').select2({placeholder: 'Pesquisar cliente'});
    $('select#id_servico').select2({placeholder: 'Selecionar serviço'});
    $('select#id_profissional').select2({placeholder: 'Selecionar profissional'});
    $('select#id_produto').select2({placeholder: 'Selecionar profissional'});
    $('#no_cliente').characterCounter();
    $('#dt_nascimento').inputmask({"mask": "99/99/9999", showMaskOnHover: false});  //static mask
    $('#nu_telefone').inputmask({"mask": "(99) 99999-9999", showMaskOnHover: false}); //specifying options
});