<?php

namespace App\Console\Commands;

use App\Domain\HistoricoSmsEntity;
use GuzzleHttp\Client;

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
            $objHistorico = $this->historicoSmsService->recuperar($arrMembro['Referenica']);

            $arrResposta = $this->getRespostaDoNumero(trim($objHistorico->nu_telefone));
            if (empty($arrResposta)) {
                continue;
            }
            $this->atualizarHistorico($objHistorico, $arrResposta);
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
        return $arrResponse['Status'] === self::STATUS_SUCESSO ? $arrResponse['Result']['Membro'] : null;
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
//        $this->arrRespostas = $this->tratarRetornoXMLSchema($this->getXmlExample());
    }

    public function getXmlExample()
    {
        return '<?xml version="1.0" encoding="utf-8"?>
<DataSet xmlns="https://www.twwwireless.com.br/reluzcap/wsreluzcap">
    <xs:schema id="OutDataSet" xmlns="" xmlns:xs="http://www.w3.org/2001/XMLSchema" xmlns:msdata="urn:schemas-microsoft-com:xml-msdata">
        <xs:element name="OutDataSet" msdata:IsDataSet="true" msdata:UseCurrentLocale="true">
            <xs:complexType>
                <xs:choice minOccurs="0" maxOccurs="unbounded">
                    <xs:element name="SMSMO">
                        <xs:complexType>
                            <xs:sequence>
                                <xs:element name="seunum" type="xs:string" minOccurs="0" />
                                <xs:element name="celular" type="xs:string" minOccurs="0" />
                                <xs:element name="mensagem" type="xs:string" minOccurs="0" />
                                <xs:element name="status" type="xs:string" minOccurs="0" />
                                <xs:element name="datarec" type="xs:dateTime" minOccurs="0" />
                                <xs:element name="dataenv" type="xs:dateTime" minOccurs="0" />
                                <xs:element name="datastatus" type="xs:dateTime" minOccurs="0" />
                                <xs:element name="op" type="xs:short" minOccurs="0" />
                            </xs:sequence>
                        </xs:complexType>
                    </xs:element>
                </xs:choice>
            </xs:complexType>
        </xs:element>
    </xs:schema>
    <diffgr:diffgram xmlns:msdata="urn:schemas-microsoft-com:xml-msdata" xmlns:diffgr="urn:schemas-microsoft-com:xml-diffgram-v1">
        <OutDataSet xmlns="">
            <SMSMO diffgr:id="SMSMO1" msdata:rowOrder="0">
                <seunum xml:space="preserve">                    </seunum>
                <celular>5561984940134       </celular>
                <mensagem>Nao</mensagem>
                <status>MO</status>
                <datarec>2019-05-27T20:41:46.18-03:00</datarec>
                <dataenv>2019-05-27T20:41:47.54-03:00</dataenv>
                <datastatus>2019-05-27T20:41:47.54-03:00</datastatus>
                <op>3</op>
            </SMSMO>
        </OutDataSet>
    </diffgr:diffgram>
</DataSet>';
    }
}
