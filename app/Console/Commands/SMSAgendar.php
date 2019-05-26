<?php

namespace App\Console\Commands;

use App\Http\Services\EventoService;
use App\Http\Services\HistoricoSmsService;
use DateInterval;
use DateTime;
use GuzzleHttp\Client;
use Illuminate\Console\Command;

class SMSAgendar extends Command
{
    const DATE_FORMAT = 'Y-m-d\TH:i:sP';
    const HORA_ENVIO = 10;
    const MINUTO_ENVIO = 0;
    const STATUS_SUCESSO = 'OK';

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:agendar';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Enviar SMS para clientes';

    /**
     * @var EventoService
     */
    private $eventoService;

    /**
     * @var HistoricoSmsService
     */
    private $historicoSmsService;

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
     * Execute the console command.
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    public function handle()
    {
        $strIdCampanha = $this->cadastrarCampanha();
        if (is_null($strIdCampanha)) {
            return;
        }
        $this->adicionarMembrosCampanha($strIdCampanha);
    }

    /**
     * @param $strIdCampanha
     * @return mixed|null
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    private function adicionarMembrosCampanha($strIdCampanha): void
    {
        try {
            $dtAgenda = new DateTime();
            $dtAgenda->add(new DateInterval('P2D'));

            $clienteCollection = $this->eventoService->listarClienteParaNotificar($dtAgenda, $dtAgenda);
            if (empty($clienteCollection->count())) {
                $this->encerrarCampanha($strIdCampanha);
                return;
            }

            $client = new Client();
            $endpoint = config('sms.urlBaseChatbot') . config('sms.urlAddMembroCampanha');
            foreach ($clienteCollection as $objCliente) {
                $xmlResponse = $client->request('POST', $endpoint, [
                    'form_params' => [
                        'Numusu' => config('sms.username'),
                        'Senha' => config('sms.password'),
                        'IdCampanha' => $strIdCampanha,
                        'Referencia' => '',
                        'Celular' => $objCliente->telefone,
                        'Variaveis' => $this->getVariaveis($objCliente)
                    ]
                ])->getBody();

                $arrResponse = $this->tratarRetornoXML($xmlResponse);
                $this->cadastrarHistorico($objCliente, $arrResponse, $strIdCampanha);
                sleep(1);
            }
        } catch (\Exception $exception) {
            $this->encerrarCampanha($strIdCampanha);
        }
    }

    /**
     * Encerra imediatamente uma campanha
     *
     * @param $strIdCampanha
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    private function encerrarCampanha($strIdCampanha): void
    {
        $client = new Client();
        $endpoint = config('sms.urlBaseChatbot') . config('sms.urlCampanhaEncerrar');
        $client->request('POST', $endpoint, [
            'form_params' => [
                'NumUsu' => config('sms.username'),
                'Senha' => config('sms.password'),
                'IdCampanha' => $strIdCampanha,
            ]
        ]);
    }

    /**
     * Cadastra na tabela de historico da lience SMS
     *
     * @param $objCliente
     * @param array $arrResponse
     * @param string|null $idCampanha
     */
    private function cadastrarHistorico($objCliente, array $arrResponse, string $idCampanha)
    {
        $idMembro = $strObservacao = null;
        if ($arrResponse['Status'] === self::STATUS_SUCESSO) {
            $idMembro = $arrResponse['Result']['IdMembro'];
            $strObservacao = !empty($arrResponse['Result']['Msg']) ? $arrResponse['Result']['Msg'] : null;
        }
        $this->historicoSmsService->cadastrar([
            'nu_telefone' => $objCliente->telefone,
            'id_campanha' => $idCampanha,
            'id_membro' => $idMembro,
            'no_cliente' => $objCliente->cliente,
            'no_sistema' => config('app.name'),
            'dt_dia_agendamento' => $objCliente->dia,
            'dt_hora_agendamento' => $objCliente->hora,
            'ds_observacao' => $strObservacao,
        ]);
    }

    /**
     * Retorna variaveis para o template config(sms.idTemplateConfirmacaoAgenda)
     * @param $objCliente
     * @return string
     */
    private function getVariaveis($objCliente): string
    {
        return 'APP_NAME="' . config('app.name') .
            '"|CLIENTE="' . $objCliente->cliente .
            '"|DIA="' . $objCliente->dia .
            '"|HORA="' . $objCliente->hora . '"';
    }

    /**
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    private function cadastrarCampanha(): ?string
    {
        $dtCampanhaInicial = new DateTime();
        $dtCampanhaInicial->setTime(self::HORA_ENVIO, self::MINUTO_ENVIO);
        $dtCampanhaFinal = clone $dtCampanhaInicial;
        $dtCampanhaFinal->add(new DateInterval('PT1H'));

        if ($dtCampanhaInicial < now()) {
            $dtCampanhaInicial->add(new DateInterval('P1D'));
            $dtCampanhaFinal->add(new DateInterval('P1D'));
        }

        $client = new Client();
        $endpoint = config('sms.urlBaseChatbot') . config('sms.urlCadastrarCampanha');
        $xmlResponse = $client->request('POST', $endpoint, [
            'form_params' => [
                'NumUsu' => config('sms.username'),
                'Senha' => config('sms.password'),
                'Template' => config('sms.idTemplateConfirmacaoAgenda'),
                'Referencia' => '',
                'DataInicio' => $dtCampanhaInicial->format(self::DATE_FORMAT),
                'DataTermino' => $dtCampanhaFinal->format(self::DATE_FORMAT),
            ]
        ])->getBody();
        $arrResponse = $this->tratarRetornoXML($xmlResponse);
        return $arrResponse['Status'] === self::STATUS_SUCESSO ? $arrResponse['Result']['IdCampanha'] : null;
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
