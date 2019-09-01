<?php

namespace App\Console\Commands;

use App\Domain\HistoricoSmsEntity;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class SMSBuscarResposta extends AbstractSMS
{
    const PAGE = 1;
    const PAGE_SIZE = 1000;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:buscar-resposta';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Busca respostas dos clientes';

    /**
     * Array de SimpleXMLElement com mensagem de
     * resposta do Cliente vindo do consumo do WS
     *
     * @var array
     */
    protected $arrRespostas = array();

    /**
     * Execute the console command.
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    public function handle()
    {
        try {
            $intIdCampanha = $this->historicoSmsService->getIdUltimaCampanha();
            if (is_null($intIdCampanha)) {
                return;
            }
            $arrMembros = $this->listarMembros($intIdCampanha);
            if (is_null($arrMembros) || empty($arrMembros)) {
                return;
            }
            $this->listarRespostas();
            foreach ($arrMembros as $arrMembro) {
                $objHistorico = $this->historicoSmsService->recuperar($arrMembro[self::CHAVE_REFERENCIA]);

                $arrResposta = $this->getRespostaDoNumero(trim($objHistorico->nu_telefone));
                if (empty($arrResposta)) {
                    continue;
                }
                $this->atualizarHistorico($objHistorico, $arrResposta);
            }
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
        }
    }

    /**
     * Recupera a resposta e a data
     * dentro do objeto XML
     *
     * @param $strNuTelefone
     * @return array|null
     */
    private function getRespostaDoNumero($strNuTelefone): ?array
    {
        $arrResposta = [];
        foreach ($this->arrRespostas as $objXMLElement) {
            if (trim((string) $objXMLElement->celular) === $strNuTelefone) {
                $arrResposta['resposta_recebida'] = strtoupper($objXMLElement->mensagem);
                $arrResposta['dt_envio'] = $objXMLElement->datarec;
                $arrResposta['dt_confirmacao'] = $objXMLElement->dataenv;
                break;
            }
        }
        return $arrResposta;
    }

    /**
     * @param HistoricoSmsEntity $objHistorico
     * @param array $arrResponse
     * @return \App\Domain\HistoricoSmsEntity
     */
    private function atualizarHistorico(HistoricoSmsEntity $objHistorico, array $arrResponse = array())
    {
        return $this->historicoSmsService->atualizarReposta($objHistorico->id_historico_sms, $arrResponse);
    }

    /**
     * @param int $intIdCampanha
     * @return array|null
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    private function listarMembros(int $intIdCampanha): ?array
    {
        $xmlResponse = (new Client())->request('POST',
            config('sms.urlBaseChatbot') . config('sms.urlListarMembrosCampanha'),
            [   'form_params' => [
                    'NumUsu' => config('sms.username'),
                    'Senha' => config('sms.password'),
                    'IdCampanha' => $intIdCampanha,
                    'TotalRegistros' => self::PAGE_SIZE,
                    'Pagina' => self::PAGE,
                ]
            ])->getBody();
        $arrResponse = $this->tratarRetornoXML($xmlResponse);
        $arrMembros = null;
        if ($arrResponse['Status'] === self::STATUS_SUCESSO) {
            $arrMembros = $arrResponse['Result']['Membro'];
            if (isset($arrMembros[self::CHAVE_REFERENCIA]) && !empty($arrMembros[self::CHAVE_REFERENCIA])) {
                $arrMembros = [$arrMembros];
            }
        }
        return $arrMembros;
    }

    /**
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    private function listarRespostas(): void
    {
        $xmlResponse = (new Client())->request('POST',
            config('sms.urlBase') . config('sms.urlBuscaSMSResposta'),
            [   'form_params' => [
                    'NumUsu' => config('sms.username'),
                    'Senha' => config('sms.password'),
                ]
            ])->getBody();
        $this->arrRespostas = $this->tratarRetornoXMLSchema($xmlResponse);
    }
}
