$(document).ready(function () {
    $( ".btn-ver-recibo" ).each(function() {
        $(this).on("click", function(){
            $.ajax({
                url: $(this).data('url')
            }).done(function(retorno) {

                let divider = "<div class='col s12 no-m-b no-m-t'><div class='divider'></div></div>";
                let comandaResumoTitulo = "<div class='row no-m-b no-m-t align-baseline'><div class='col s2'><small>QTD</small></div><div class='col s6'><small>DESCRIÇÃO</small></div><div class='col s2'><small>VL UNIT (R$)</small></div><div class='col s2'><small>VL ITEM (R$)</small></div></div>";
                let text = '';
                text += comandaResumoTitulo;
                text += divider;

                $(retorno.comandaResumo).each(function (index, item) {
                    text +="<div class='row'><div class='col s2'>" + item.nu_quantidade + "</div><div class='col s6 left-align'>" + item.no_produto + "</div><div class='col s2 right-align'>" + item.vl_venda + "</div><div class='col s2 right-align'>" + item.nu_quantidade * item.vl_venda + "</div></div>";
                });
                text += divider;

                text += "<div class='no-m-t col s12 right-align'><div class='text-right'>" +
                    "<h6 class='no-m-t light-blue-text'><small>SUBTOTAL</small></h6>" +
                    "<h6 class=''>R$ " + retorno.valorSubtotal + "</h6>" +
                    "<div class='divider'></div>" +
                    "<h6 class='no-m-t light-blue-text'><small>TAXA CARTÃO</small></h6>" +
                    "<h6 class=''>R$ " + retorno.taxaCartao + "</h6>" +
                    "<div class='divider'></div>" +
                    "<h6 class='no-m-t light-blue-text'><small>TOTAL</small></h6>" +
                    "<h6 class=''>R$ " + retorno.valorTotal + "</h6>" +
                    "<div class='divider'></div>" +
                    "<h6 class='no-m-t text-success light-blue-text'><small>RECEBIDO</small></h6>" +
                    "<h6 class='text-success'>R$ " + retorno.valorPago + "</h6>" +
                    "<div class='divider'></div>" +
                    "<h6 class='no-m-t text-success light-blue-text'><small>TROCO</small></h6>" +
                    "<h6 class='text-success'>R$ " + retorno.valorTroco + "</h6>" +
                    "<div class='divider'></div>" +
                    "</div></div>";

                swal({
                    text,
                    title: "Recibo",
                    html: true
                });
            });
        });
    });
});