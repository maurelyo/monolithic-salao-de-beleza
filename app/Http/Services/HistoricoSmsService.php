<?php

namespace App\Http\Services;

use App\Domain\HistoricoSmsEntity;

/**
 * Class HistoricoSmsService
 * @package App\Http\Services
 */
class HistoricoSmsService
{
    /**
     * @return mixed
     */
    public function cadastrar(array $arrParams = array())
    {
        $objHistoricoSms = new HistoricoSmsEntity();
        $this->popular($objHistoricoSms, $arrParams);
        return $objHistoricoSms->save();
    }

    private function popular(HistoricoSmsEntity $objHistoricoSms, array $arrParams = array()): void
    {
        $objHistoricoSms->nu_telefone = $arrParams['nu_telefone'];
        $objHistoricoSms->id_campanha = (int) $arrParams['id_campanha'];
        $objHistoricoSms->id_membro = (int) $arrParams['id_membro'];
        $objHistoricoSms->no_cliente = $arrParams['no_cliente'];
        $objHistoricoSms->no_sistema = $arrParams['no_sistema'];
        $objHistoricoSms->dt_dia_agendamento = $arrParams['dt_dia_agendamento'];
        $objHistoricoSms->dt_hora_agendamento = $arrParams['dt_hora_agendamento'];
        $objHistoricoSms->dt_cadastro = now();
        $objHistoricoSms->in_resposta_recebida = false;
        $objHistoricoSms->ds_observacao = $arrParams['ds_observacao'];
    }
}
