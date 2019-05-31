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
                    conteudoImpressao += ('COMPROVANTE DE REGISTRO DE ATENDIMENTO REALIZADO\n\n\n');
                    conteudoImpressao += ('NOME: ' + comprovanteProfissional.no_profissional + ' COMISSÃO: R$' + comprovanteProfissional.vl_total + '\n');
                    conteudoImpressao += ('COMANDA: #' + idComanda.substr(1, 5) + '   DATA: '
                        + getDecimalTratado(dataFinalizacao.getDate()) + '/'
                        + getDecimalTratado(dataFinalizacao.getMonth() + 1) + '/'
                        + getDecimalTratado(dataFinalizacao.getFullYear()) + '   HORA: '
                        + getDecimalTratado(dataFinalizacao.getHours()) + ':'
                        + getDecimalTratado(dataFinalizacao.getMinutes()) + '\n');
                    conteudoImpressao += ('SERVIÇO: ' + comprovanteProfissional.no_produto + ' QTDE:' + comprovanteProfissional.nu_quantidade + '\n');
                    conteudoImpressao += ('CLIENTE: ' + comprovanteProfissional.no_cliente + '\n');
                    conteudoImpressao += ('------------------------------------------------\n');
                    conteudoImpressao += ('NR.AUTENTIC ' + comprovanteProfissional.id_comanda_servico);
                    arrListaImpressao.push({
                        conteudoImpressao,
                        id: comprovanteProfissional.id_comanda_servico
                    });
                });
            }
        });
        swal({
            title: "Imprimir",
            text: "Pretende imprimir todos comprovantes da comanda selecionada?",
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
            arrListaImpressao.forEach((conteudo, index) => {
                arrImpressao.push(
                    new Promise(function (resolve, reject) {
                        setTimeout(function () {
                            $.ajax({
                                url: 'http://127.0.0.1:8008',
                                // url: 'http://192.168.0.199:8008',
                                type: "POST",
                                data: {
                                    id: conteudo.id,
                                    conteudo: conteudo.conteudoImpressao.toUpperCase()
                                },
                                success: function () {
                                    resolve()
                                },
                                error: function () {
                                    reject();
                                },
                            })
                        }, index * 1000)
                    })
                );
            });
            Promise.all(arrImpressao).then(() => {
                swal({
                    title: "Pronto!",
                    text: "Impressão realizada com sucesso.",
                    type: "success",
                    showConfirmButton: false,
                    timer: 1500,
                })
            }).catch(() => {
                swal("Falhou :(", "Houve um erro ao conectar com a impressora. Tente novamente em instantes.", "error")
            });
        });
    });

    function getDecimalTratado(strNumero)
    {
        return (parseInt(strNumero) < 10 ? '0' : '') + strNumero
    }
});
