<?php

namespace App\Console\Commands;

use App\Domain\HistoricoSmsEntity;
use DateInterval;
use DateTime;
use GuzzleHttp\Client;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
     * ID da campanha iniciada no servico de SMS
     *
     * @var string|integer idCampanha
     */
    private $strIdCampanha = null;

    /**
     * Execute the console command.
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    public function handle()
    {
        DB::beginTransaction();
        try {
            $clienteCollection = $this->listarClienteParaNotificar();
            if (is_null($clienteCollection) || empty($clienteCollection->count())) {
                return;
            }
            $this->cadastrarCampanha();
            if (!$this->hasCampanha()) {
                return;
            }
            $this->adicionarMembrosCampanha($clienteCollection);
            DB::commit();
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            DB::rollBack();
            $this->encerrarCampanha();
        }
    }

    /**
     * @return Collection
     * @throws \Exception
     */
    private function listarClienteParaNotificar(): ?Collection
    {
        $dtAgenda = new DateTime;
        switch (date("l")) {
            case 'Saturday':
                $dtAgenda->add(new DateInterval(self::DATE_INTERVAL_CONFIRMACAO_EVENTO_SABADO));
                break;
            case 'Sunday':
                return null;
            default:
                $dtAgenda->add(new DateInterval(self::DATE_INTERVAL_CONFIRMACAO_EVENTO));
                break;
        }

        return $this->eventoService->listarClienteParaNotificar($dtAgenda, $dtAgenda);
    }

    /**
     * @param Collection $clienteCollection
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    private function adicionarMembrosCampanha(Collection $clienteCollection): void
    {
        if ($this->hasCampanha()) {
            $client = new Client();
            $endpoint = config('sms.urlBaseChatbot') . config('sms.urlAddMembroCampanha');
            foreach ($clienteCollection as $objCliente) {
                // Primeiro cadastra o historico para ter o idReferencia
                $objHistoricoSms = $this->cadastrarHistorico($objCliente);

                $xmlResponse = $client->request('POST', $endpoint, [
                    'form_params' => [
                        'Numusu' => config('sms.username'),
                        'Senha' => config('sms.password'),
                        'IdCampanha' => $this->strIdCampanha,
                        'Referencia' => $objHistoricoSms->id_historico_sms,
                        'Celular' => $objCliente->telefone,
                        'Variaveis' => $this->getVariaveis($objCliente)
                    ]
                ])->getBody();

                $arrResponse = $this->tratarRetornoXML($xmlResponse);

                // EM seguida atualiza o historico com o retorno do WS
                $this->atualizarHistorico($objHistoricoSms->id_historico_sms, $arrResponse);
            }
        }
    }

    /**
     * Encerra imediatamente uma campanha
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    private function encerrarCampanha(): void
    {
        if ($this->hasCampanha()) {
            $client = new Client();
            $endpoint = config('sms.urlBaseChatbot') . config('sms.urlCampanhaEncerrar');
            $client->request('POST', $endpoint, [
                'form_params' => [
                    'NumUsu' => config('sms.username'),
                    'Senha' => config('sms.password'),
                    'IdCampanha' => $this->strIdCampanha,
                ]
            ]);
        }
    }

    /**
     * Cadastra na tabela de historico da lience SMS
     *
     * @param $objCliente
     * @return HistoricoSmsEntity|mixed
     */
    private function cadastrarHistorico($objCliente): HistoricoSmsEntity
    {
        return $this->historicoSmsService->cadastrar([
            'nu_telefone' => $objCliente->telefone,
            'id_campanha' => $this->strIdCampanha,
            'no_cliente' => $objCliente->cliente,
            'no_sistema' => config('app.name'),
            'dt_dia_agendamento' => $objCliente->dia,
            'dt_hora_agendamento' => $objCliente->hora,
        ]);
    }

    /**
     * @param $id
     * @param array $arrResponse
     * @return HistoricoSmsEntity
     */
    private function atualizarHistorico($id, array $arrResponse = array()): HistoricoSmsEntity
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
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    private function cadastrarCampanha(): void
    {
        $dtCampanhaInicial = new DateTime;
        $dtCampanhaInicial->setTime(self::HORA_ENVIO, self::MINUTO_ENVIO);
        $dtCampanhaFinal = clone $dtCampanhaInicial;
        $dtCampanhaFinal->add(new DateInterval(self::DATE_INTERVAL_DURACAO_CAMPANHA));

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
        $this->strIdCampanha = $arrResponse['Status'] === self::STATUS_SUCESSO ? $arrResponse['Result']['IdCampanha'] : null;
    }

    /**
     * Verifica se contem uma campanha instanciada
     *
     * @return bool
     */
    private function hasCampanha(): bool
    {
        return isset($this->strIdCampanha) && !empty($this->strIdCampanha);
    }
}
