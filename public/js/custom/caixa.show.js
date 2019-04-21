$(document).ready(function () {
    // CounterUp Plugin
    $('.counter').each(function () {
        $(this).prop('Counter', 0).animate({
            Counter: $(this).text()
        }, {
            duration: 3500,
            easing: 'swing',
            step: function (now) {
                $(this).text(now.toFixed(2).replace('.', ','));
            }
        });
    });

    var DrawSparkline = function () {

        var linePoints = [0, 1, 3, 2, 1, 1, 4, 1, 2, 0, 3, 1, 3, 4, 1, 0, 2, 3, 6, 3, 4, 2, 7, 5, 2, 4, 1, 2, 6, 13, 4, 2];
        $('#sparkline-line').sparkline(linePoints, {
            type: 'line',
            width: 'calc(100% + 4px)',
            height: '45',
            chartRangeMax: 13,
            lineColor: '#ffb74d',
            fillColor: 'rgba(255,183,77,0.3)',
            highlightLineColor: 'rgba(0,0,0,0)',
            highlightSpotColor: 'rgba(0,0,0,.2)',
            tooltip: false
        });

        var barParent = $('#sparkline-bar').closest('.card');
        var barPoints = [0, 1, 3, 2, 1, 1, 4, 1, 2, 0, 3, 1, 3, 4, 1, 0, 2, 3, 6, 3, 4, 2, 7, 5, 2, 4, 1, 2, 6, 13, 4, 2];
        var barWidth = 6;
        $('#sparkline-bar').sparkline(barPoints, {
            type: 'bar',
            height: $('#sparkline-bar').height() + 'px',
            width: '100%',
            barWidth: barWidth,
            barSpacing: (barParent.width() - (barPoints.length * barWidth)) / barPoints.length,
            barColor: 'rgba(0,0,0,.07)',
            tooltipFormat: ' <span style="color: #ccc">&#9679;</span> {{value}}</span>'
        });

    };

    DrawSparkline();

    $('#btn-fechar-caixa').on("click", function(){
        swal({
            title: "Tem certeza?",
            text: "Você não poderá mais alterar este caixa!",
            type: "input",
            showCancelButton: true,
            cancelButtonText: "Cancelar",
            confirmButtonText: "Fechar",
            confirmButtonColor: "#26a69a",
            closeOnConfirm: false,
            inputPlaceholder: "Alguma observação?"
        }, function (confirm) {
            if (confirm !== false) {
                $('#ds_observacao').val(confirm);
                $('#fechar-caixa-form').submit();
            }
        });
    });
});