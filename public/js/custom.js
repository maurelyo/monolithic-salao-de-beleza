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
    message.forEach(message => {
        if (message.text && message.class) {
            Materialize.toast(message.text, 5000, message.class);
        }
    });
    var arrCores = ['red accent-4', 'pink darken-1', 'purple darken-2', 'deep-purple darken-4', 'indigo darken-1',
        'blue accent-4', 'light-blue lighten-2 blue-grey-text text-darken-4', 'cyan lighten-1 blue-grey-text text-darken-4', 'teal accent-3 blue-grey-text text-darken-4', 'green darken-3',
        'light-green lighten-2 blue-grey-text text-darken-4', 'lime lighten-1 blue-grey-text text-darken-4',
        'yellow accent-2 blue-grey-text text-darken-4', 'amber lighten-1 blue-grey-text text-darken-4', 'orange darken-1 blue-grey-text text-darken-4',
        'deep-orange accent-3 blue-grey-text text-darken-4', 'brown', 'grey darken-2', 'blue-grey darken-2'];
    $( ".search-circle" ).each(function(index, element) {
        var rand = arrCores[Math.floor(Math.random() * arrCores.length)];
        $(element).addClass(rand);
    });
});
