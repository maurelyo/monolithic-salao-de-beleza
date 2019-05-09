$(document).ready(function() {
    let conteudo = 'Imprimir teste da aplicação';
    conteudo += '\nSegunda linha';
    $('.btn-comprovante-profissional').click(function () {
        $.ajax({
            url: '//127.0.0.1:8008',
            // port: '8008',
            type: "POST",
            data: {
                conteudo: conteudo.toUpperCase()
            },
            success: function(result){
                console.log('Sucesso!');
            }
        });
    });

});