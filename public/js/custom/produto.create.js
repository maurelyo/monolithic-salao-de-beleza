$( document ).ready(function() {
    $('#vl_custo,#vl_venda,#vl_venda_cartao').inputmask({
        // "mask": "[.999]9,99", showMaskOnHover: false, numericInput: true
        mask: "R$ 999,99",
        showMaskOnHover: false,
        removeMaskOnSubmit: true,
        positionCaretOnClick: "radixFocus",
        placeholder: '0',
        _radixDance: true,
        numericInput: true,
    });
});