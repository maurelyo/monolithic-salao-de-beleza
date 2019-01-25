$(document).ready(function () {
    $('.money-mask').inputmask('currency', {
        showMaskOnHover: false,
        removeMaskOnSubmit: true,
        positionCaretOnClick: "radixFocus",
        _radixDance: true,
        numericInput: true,
        radixPoint: ',',
        prefix: 'R$ '
    });
    if (message && message.text && message.class) {
        Materialize.toast(message.text, 5000, message.class);
    }
});
