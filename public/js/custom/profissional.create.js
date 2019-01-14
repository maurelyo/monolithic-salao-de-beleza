$( document ).ready(function() {
    $('#co_cnpj').inputmask({"mask": "99.999.999/9999-99", showMaskOnHover: false});  //static mask
    $('#name').characterCounter();
    $('#dt_nascimento').inputmask({"mask": "99/99/9999", showMaskOnHover: false});  //static mask
    $('#nu_telefone').inputmask({"mask": "(99) 99999-9999", showMaskOnHover: false}); //specifying options
});