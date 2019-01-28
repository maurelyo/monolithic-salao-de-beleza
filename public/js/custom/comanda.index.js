$(document).ready(function () {
    $( ".btn-ver-recibo" ).each(function() {
        $(this).on("click", function(){
            $.ajax({
                url: $(this).data('url')
            }).done(function(retorno) {
                console.log(retorno);

                let divider = "<div class='row'><div class='col s12'><div class='divider'></div></div></div>";
                let comandaResumoTitulo = "<div class='row'><div class='col s2'>QTD</div><div class='col s6'>DESCRIÇÃO</div><div class='col s2'><small>VL UNIT (R$)</small></div><div class='col s2'><small>VL ITEM (R$)</small></div></div>";

                let text = '';
                text += comandaResumoTitulo;
                text += divider;
                console.log(retorno.comandaResumo);
                $(retorno.comandaResumo).each(function (index, item) {
                    console.log(item);
                    text +="<div class='row'><div class='col s2'>" + item.nu_quantidade + "</div><div class='col s6 left-align'>" + item.no_produto + "</div><div class='col s2 right-align'>" + item.vl_venda + "</div><div class='col s2 right-align'>" + item.nu_quantidade * item.vl_venda + "</div></div>";
                });
                text += divider;

                swal({
                    text,
                    title: "Recibo",
                    html: true
                });
            });
        });
    });
});