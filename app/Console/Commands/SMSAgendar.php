<?php

namespace App\Console\Commands;

use DateInterval;
use DateTime;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;

class SMSAgendar extends AbstractSMS
{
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
            DB::connection()->beginTransaction();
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
                // Primeiro cadastra o historico para ter o idReferencia
                $objHistoricoSms = $this->cadastrarHistorico($objCliente, $strIdCampanha);

                $xmlResponse = $client->request('POST', $endpoint, [
                    'form_params' => [
                        'Numusu' => config('sms.username'),
                        'Senha' => config('sms.password'),
                        'IdCampanha' => $strIdCampanha,
                        'Referencia' => $objHistoricoSms->id_historico_sms,
                        'Celular' => $objCliente->telefone,
                        'Variaveis' => $this->getVariaveis($objCliente)
                    ]
                ])->getBody();

                $arrResponse = $this->tratarRetornoXML($xmlResponse);

                // EM seguida atualiza o historico com o retorno do WS
                $this->atualizarHistorico($objHistoricoSms->id_historico_sms, $arrResponse);
            }
            DB::connection()->commit();
        } catch (\Exception $exception) {
            DB::connection()->rollBack();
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
     * @param string $idCampanha
     * @return \App\Domain\HistoricoSmsEntity|mixed
     */
    private function cadastrarHistorico($objCliente, string $idCampanha)
    {
        return $this->historicoSmsService->cadastrar([
            'nu_telefone' => $objCliente->telefone,
            'id_campanha' => $idCampanha,
            'no_cliente' => $objCliente->cliente,
            'no_sistema' => config('app.name'),
            'dt_dia_agendamento' => $objCliente->dia,
            'dt_hora_agendamento' => $objCliente->hora,
        ]);
    }

    /**
     * @param $id
     * @param array $arrResponse
     * @return \App\Domain\HistoricoSmsEntity
     */
    private function atualizarHistorico($id, array $arrResponse = array())
    {
        $idMembro = $strObservacao = null;
        if ($arrResponse['Status'] === self::STATUS_SUCESSO) {
            $idMembro = $arrResponse['Result']['IdMembro'];
            $strObservacao = !empty($arrResponse['Result']['Msg']) ? $arrResponse['Result']['Msg'] : null;
        }

        return $this->historicoSmsService->atualizar($id, [
            'id_membro' => $idMembro,
            'ds_observacao' => $strObservacao,
        ]);
    }

    /**
     * @return string|null
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Exception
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
}
