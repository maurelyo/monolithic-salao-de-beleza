$(document).ready(function () {
    // $('.tabs').tabs();
    // console.log(clientes);
    $('select#id_cliente_cadastrado').select2({placeholder: 'Pesquisar cliente'});
    $('select#id_servico').select2({placeholder: 'Selecionar serviço'});
    $('select#id_profissional').select2({placeholder: 'Selecionar profissional'});
    $('select#id_produto').select2({placeholder: 'Selecionar produto'});
    $('#no_cliente').characterCounter();
    $('#dt_nascimento').inputmask({"mask": "99/99/9999", showMaskOnHover: false});  //static mask
    $('#nu_telefone').inputmask({"mask": "(99) 99999-9999", showMaskOnHover: false}); //specifying options
    $('#vl_pagamento').inputmask({
        // "mask": "[.999]9,99", showMaskOnHover: false, numericInput: true
        mask: "R$ 9.999,99",
        showMaskOnHover: false,
        removeMaskOnSubmit: true,
        positionCaretOnClick: "radixFocus",
        placeholder: '0',
        _radixDance: true,
        numericInput: true,
    });
    $('.counter').each(function () {
        $(this).prop('Counter',0).animate({
            Counter: $(this).text()
        }, {
            duration: 3500,
            easing: 'swing',
            step: function (now) {
                $(this).text(now.toFixed(2));
            }
        });
    });
});