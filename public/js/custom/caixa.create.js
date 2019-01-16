$( document ).ready(function() {
    $('#vl_inicial').inputmask({
        // "mask": "[.999]9,99", showMaskOnHover: false, numericInput: true
        mask: "R$ 999.999,99",
        showMaskOnHover: false,
        showMaskOnFocus: false,
        removeMaskOnSubmit: true,
        positionCaretOnClick: "radixFocus",
        placeholder: '0',
        _radixDance: true,
        numericInput: true,
    });  //static mask
    $('textarea#ds_observacao').characterCounter();
});