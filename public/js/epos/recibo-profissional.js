$(document).ready(function() {
    $.ajax({
        url: '//127.0.0.1:8008',
        // port: '8008',
        type: "POST",
        data: {
            conteudo: 'Imprimir teste da aplicação'
        },
        success: function(result){
            console.log('Sucesso!');
        }
    });
});