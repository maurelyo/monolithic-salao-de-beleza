<?php

namespace App\Console\Commands;

use App\Http\Services\EventoService;
use App\Http\Services\HistoricoSmsService;
use Illuminate\Console\Command;

abstract class AbstractSMS extends Command
{
    const DATE_FORMAT = 'Y-m-d\TH:i:sP';
    const HORA_ENVIO = 9;
    const MINUTO_ENVIO = 0;
    const STATUS_SUCESSO = 'OK';
    const ARQUIVO_CACHE_SCHEMA = 'BuscaSMSMO.xsd';
    const DATE_INTERVAL_DURACAO_CAMPANHA = 'PT23H30M';
    const DATE_INTERVAL_CONFIRMACAO_EVENTO = 'P2D';
    const DATE_INTERVAL_CONFIRMACAO_EVENTO_SABADO = 'P3D';
    const CHAVE_REFERENCIA = 'Referenica';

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
     *
     * @param $strXml
     * @param bool $booNSReplace
     * @return array
     */
    public function tratarRetornoXML($strXml, $booNSReplace = true): array
    {
        if ($booNSReplace) {
            $strXml = preg_replace('/xmlns="[^"]*"/i', 'xmlns="http://lience.com.br"', $strXml);
        }
        $xml = simplexml_load_string($strXml);
        $json = json_encode($xml);
        return json_decode($json, TRUE);
    }

    /**
     * @param $strXml
     * @param string $strNoSchema
     * @return \SimpleXMLElement[]
     */
    public function tratarRetornoXMLSchema($strXml, $strNoSchema = 'SMSMO')
    {
        $strFileNamePath = config('cache.stores.file.path') . '/' . self::ARQUIVO_CACHE_SCHEMA;
        $file = fopen($strFileNamePath, "wb");
        fwrite($file, $strXml);
        fclose($file);
        $xml = simplexml_load_file($strFileNamePath);
        return $xml->xpath('//' . $strNoSchema);
    }
}
