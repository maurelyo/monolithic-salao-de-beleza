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
    let datePickerPtBr = {
        selectMonths: true,
        selectYears: 1,
        labelMonthNext: 'Próximo mês',
        labelMonthPrev: 'Último mês',
        labelMonthSelect: 'Selecione o mês',
        labelYearSelect: 'Selecione o ano',
        monthsFull: ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'],
        monthsShort: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
        weekdaysFull: ['Domingo', 'Segunda-feira', 'Terça-feira', 'Quarta-feira', 'Quinta-feira', 'Sexta-feira', 'Sábado'],
        weekdaysShort: ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sab'],
        weekdaysLetter: ['D', 'S', 'T', 'Q', 'Q', 'S', 'S'],
        today: 'Hoje',
        clear: 'Limpar',
        close: 'Fechar',
        format: 'dd/mm/yyyy',
        onSet: function () {
            if (this.get()) {
                this.close();
            }
        }
    };
    $('.datepicker').pickadate(datePickerPtBr);
});
