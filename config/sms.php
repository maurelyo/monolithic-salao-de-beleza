<?php

return [

    /*
    |--------------------------------------------------------------------------
    | __TWW_NUMUSU__ - Login ( ID ), 10 alphanumeric characters long
    |--------------------------------------------------------------------------
    */

    'username' => env('SMS_USERNAME'),

    /*
    |--------------------------------------------------------------------------
    | __TWW_SENHA__ - ( Password ) – 18 alphanumeric characters long
    |--------------------------------------------------------------------------
    */

    'password' => env('SMS_PASSWORD'),

    /*
    |--------------------------------------------------------------------------
    | __TWW_SENHA__ - ( Password ) – 18 alphanumeric characters long
    |--------------------------------------------------------------------------
    */

    'seuNum' => env('SMS_SEU_NUM'),

    /*
    |--------------------------------------------------------------------------
    | __TWW_URL__ - (Optional parameter) Webservice URL
    |--------------------------------------------------------------------------
    */

    'urlBase' => env('SMS_URL', 'https://webservices2.twwwireless.com.br/reluzcap/wsreluzcap.asmx/'),

    /*
    |--------------------------------------------------------------------------
    | __TWW_URL__ - (Optional parameter) Webservice URL
    |--------------------------------------------------------------------------
    */

    'urlBaseChatbot' => env('SMS_CHATBOT_URL', 'https://wssim2.tww.com.br/wssim/simservices.asmx/'),

    /*
    |--------------------------------------------------------------------------
    | Rota para envio de sms
    |--------------------------------------------------------------------------
    */

    'urlEnviaSMS' => 'EnviaSMS',

    /*
    |--------------------------------------------------------------------------
    | Rota para nova companha
    |--------------------------------------------------------------------------
    */

    'urlCriarCampanha' => 'CampanhaNova',

    /*
    |--------------------------------------------------------------------------
    | Rota para Adicionar Membro na campanha
    |--------------------------------------------------------------------------
    */

    'urlAddTelefoneCampanha' => 'CampanhaAdicionarMembro',

    /*
    |--------------------------------------------------------------------------
    | Modelo geral para agendamento.
    |--------------------------------------------------------------------------
    |
    | APP_NAME - Nome da Empresa | CLIENTE - Primeiro nome do cliente | DIA - Data da entrevista | HORA - Horário
    |
    */

    'idTemplateConfirmacaoAgenda' => 987,

];