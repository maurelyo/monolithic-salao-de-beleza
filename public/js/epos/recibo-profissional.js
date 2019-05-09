$(document).ready(function() {
    $('.btn-comprovante-profissional').click(function () {
        let idComanda = $(this).data('comanda');
        let arrListaImpressao = [];
        $.ajax({
            url: '/comanda-servico/' + idComanda,
            type: "GET",
            success: function(response){
                response.forEach((comprovanteProfissional) => {
                    let conteudoImpressao = '';
                    let dataFinalizacao = new Date(comprovanteProfissional.updated_at);
                    conteudoImpressao += ('COMPROVANTE DO PROFISSIONAL ' + comprovanteProfissional.no_profissional + '\n');
                    conteudoImpressao += ('COMANDA: #' + comprovanteProfissional.id_comanda_servico.substr(0, 5) +
                        ' DATA: ' + dataFinalizacao.getDate() + '/'  + dataFinalizacao.getMonth() + '/'  + dataFinalizacao.getFullYear() + ' ÀS '  + dataFinalizacao.getHours() + ':'  + dataFinalizacao.getMinutes() + '\n');
                    conteudoImpressao += ('SERVIÇO REALIZADO: ' + comprovanteProfissional.no_produto + '\n');
                    conteudoImpressao += ('CLIENTE: ' + comprovanteProfissional.no_cliente + '\n');
                    conteudoImpressao += ('QTD: ' + comprovanteProfissional.nu_quantidade + ' COMISSÃO: R$' + comprovanteProfissional.vl_total + '\n');
                    arrListaImpressao.push(conteudoImpressao);
                });
            }
        });
        swal({
            title: "Imprimir?",
            text: "Comprovantes de todos profissionais desta comanda?",
            type: "info",
            showCancelButton: true,
            cancelButtonText: "Cancelar",
            confirmButtonText: "Confirmar",
            confirmButtonColor: "#26a69a",
            closeOnConfirm: false,
            html: true,
        }, function () {
            $('.confirm').attr("disabled", true);
            let arrImpressao = [];
            arrListaImpressao.forEach((conteudoImpressao) => {
                arrImpressao.push(
                    $.ajax({
                        url: '//127.0.0.1:8008',
                        type: "POST",
                        data: {
                            conteudo: conteudoImpressao.toUpperCase()
                        }
                    })
                );
            });
            Promise.all(arrImpressao).then(() => {
                swal("Pronto!", "Impressão realizada com sucesso.", "success")
            }).catch(() => {

                swal("Falhou.", "Houve um erro ao conectar com a impressora.", "error")
            });
        });
    });

});