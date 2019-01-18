$(document).ready(function () {
    var element = $('input.autocomplete');
    element.autocomplete({
        onAutocomplete: function (a, b) {
            alert(a);
            alert(b);
            alert(6);
        },
        data: {
            "Apple": { id: 1 },
            "Microsoft a": { id: 2 },
            "Google a": { id: 3 }
        },

    }, {
        'onAutocomplete': function () {
            alert(5);
        }
    });
    element.autocomplete('onAutocomplete', function() {
        alert(4);
    });
    alert(123);
    $('.tabs').tabs();
});