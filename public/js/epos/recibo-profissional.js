$(document).ready(function() {
    // $.ajax({
    //     url: '//127.0.0.1:8008',
    //     // port: '8008',
    //     type: "POST",
    //     data: {
    //         conteudo: 'Imprimir teste da aplicação'
    //     },
    //     success: function(result){
    //         console.log('Sucesso!');
    //     }
    // });

    //Create an ePOS-Print Builder object
    var builder = new epson.ePOSBuilder();
    //Create a print document
    builder.addTextLang('en')
    builder.addTextSmooth(true);
    builder.addTextFont(builder.FONT_A);
    builder.addTextSize(3, 3);
    builder.addText('Hello,\tWorld!\n');
    builder.addCut(builder.CUT_FEED);
    //Acquire the print document
    var request = builder.toString();
    var address = 'http://127.0.0.1/cgi-bin/epos/service.cgi?devid=99&timeout=1000';
    //Create an ePOS-Print object
    var epos = new epson.ePOSPrint(address);
    epos.onreceive = function (res) {
        //When the printing is not successful, display a message
        if (!res.success) {
            alert('A print error occurred');
        }
    }
    //Send the print document
    epos.send(request);
});