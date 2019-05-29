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

    'urlBase' => env('SMS_URL', 'https://webservices2.twwwireless.com.br'),

    /*
    |--------------------------------------------------------------------------
    | __TWW_URL__ - (Optional parameter) Webservice URL
    |--------------------------------------------------------------------------
    */

    'urlBaseChatbot' => 'https://wssim2.tww.com.br',

    /*
    |--------------------------------------------------------------------------
    | Rota para envio de sms
    |--------------------------------------------------------------------------
    */

    'urlEnviaSMS' => '/reluzcap/wsreluzcap.asmx/EnviaSMS',

    /*
    |--------------------------------------------------------------------------
    | Rota para buscar respostas de sms
    |--------------------------------------------------------------------------
    */

    'urlBuscaSMSResposta' => '/reluzcap/wsreluzcap.asmx/BuscaSMSMONaoLido',

    /*
    |--------------------------------------------------------------------------
    | Rota para nova companha
    |--------------------------------------------------------------------------
    */

    'urlCadastrarCampanha' => '/wssim/simservices.asmx/CampanhaNova',

    /*
    |--------------------------------------------------------------------------
    | Rota para encerrar companha
    |--------------------------------------------------------------------------
    */

    'urlCampanhaEncerrar' => '/wssim/simservices.asmx/CampanhaEncerrar',

    /*
    |--------------------------------------------------------------------------
    | Rota para Adicionar Membro na campanha
    |--------------------------------------------------------------------------
    */

    'urlAddMembroCampanha' => '/wssim/simservices.asmx/CampanhaAdicionarMembro',

    /*
    |--------------------------------------------------------------------------
    | Rota para Adicionar uma lista de Membros na campanha
    |--------------------------------------------------------------------------
    */

    'urlAddMembrosCampanha' => '/wssim/simservices.asmx/CampanhaAdicionarMembros',

    /*
    |--------------------------------------------------------------------------
    | Rota para Listar Membros de uma campanha
    |--------------------------------------------------------------------------
    */

    'urlListarMembrosCampanha' => '/wssim/simservices.asmx/CampanhaListarMembros',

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