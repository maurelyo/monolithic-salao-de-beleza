$(document).ready(function() {
    $.ajax({
        url: '//192.168.86.29:8008',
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