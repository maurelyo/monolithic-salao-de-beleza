<?php

namespace App\Console\Commands;

use App\Http\Services\EventoService;
use App\Http\Services\HistoricoSmsService;
use Illuminate\Console\Command;

abstract class AbstractSMS extends Command
{
    const DATE_FORMAT = 'Y-m-d\TH:i:sP';
    const HORA_ENVIO = 10;
    const MINUTO_ENVIO = 0;
    const STATUS_SUCESSO = 'OK';

    /**
     * @var EventoService
     */
    protected $eventoService;

    /**
     * @var HistoricoSmsService
     */
    protected $historicoSmsService;

    /**
     * Create a new command instance.
     *
     * @param EventoService $eventoService
     * @param HistoricoSmsService $historicoSmsService
     * @return void
     */
    public function __construct(EventoService $eventoService, HistoricoSmsService $historicoSmsService)
    {
        parent::__construct();
        $this->eventoService = $eventoService;
        $this->historicoSmsService = $historicoSmsService;
    }

    /**
     * Retorna variaveis para o template config(sms.idTemplateConfirmacaoAgenda)
     *
     * @param $objCliente
     * @return string
     */
    public function getVariaveis($objCliente): string
    {
        return 'APP_NAME="' . config('app.name') .
            '"|CLIENTE="' . $objCliente->cliente .
            '"|DIA="' . $objCliente->dia .
            '"|HORA="' . $objCliente->hora . '"';
    }

    /**
     * Convert XML para Array
     * @param $xml
     * @return array
     */
    public function tratarRetornoXML($xml): array
    {
        $xml_string = preg_replace('/xmlns="[^"]*"/i', 'xmlns="http://lience.com.br"', $xml);
        $xml = simplexml_load_string($xml_string);
        $json = json_encode($xml);
        return json_decode($json, TRUE);
    }
}
