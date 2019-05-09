$(document).ready(function() {
    $.ajax({
        url: '//177.205.117.249:8008',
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