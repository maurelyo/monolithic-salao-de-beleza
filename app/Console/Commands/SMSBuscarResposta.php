<?php

namespace App\Console\Commands;

use DateInterval;
use DateTime;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;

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
     * Execute the console command.
     *
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    public function handle()
    {
        $arrMembros = $this->listarMembros();
        if (is_null($arrMembros) || empty($arrMembros)) {
            return;
        }
        $arrRespostas = $this->listarRespostas();


        foreach ($arrMembros as $arrMembro) {
            $objHistorico = $this->historicoSmsService->recuperar($arrMembro['Referenica']);
            var_dump($objHistorico);
            die;
        }
        die;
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
     * @return array|null
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    private function listarMembros(): ?array
    {
        $xmlResponse = (new Client())->request('POST',
            config('sms.urlBaseChatbot') . config('sms.urlListarMembrosCampanha'),
            [   'form_params' => [
                    'NumUsu' => config('sms.username'),
                    'Senha' => config('sms.password'),
                    'IdCampanha' => $this->historicoSmsService->getIdUltimaCampanha(),
                    'TotalRegistros' => self::PAGE_SIZE,
                    'Pagina' => self::PAGE,
                ]
            ])->getBody();
        $arrResponse = $this->tratarRetornoXML($xmlResponse);
        return $arrResponse['Status'] === self::STATUS_SUCESSO ? $arrResponse['Result'] : null;
    }

    /**
     * @return array|null
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    private function listarRespostas()
    {
        $xmlResponse = (new Client())->request('POST',
            config('sms.urlBase') . config('sms.urlBuscaSMSResposta'),
            [   'form_params' => [
                    'NumUsu' => config('sms.username'),
                    'Senha' => config('sms.password'),
                ]
            ])->getBody();
        $arrResponse = $this->tratarRetornoXMLSchema($xmlResponse);
        var_dump($arrResponse);
        die;
        return $arrResponse['Status'] === self::STATUS_SUCESSO ? $arrResponse['Result'] : null;
    }
}
