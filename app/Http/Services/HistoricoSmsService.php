<?php

namespace App\Http\Services;

use App\Domain\HistoricoSmsEntity;
use App\Domain\HistoricoSmsRepository;

/**
 * Class HistoricoSmsService
 * @package App\Http\Services
 */
class HistoricoSmsService
{
    /**
     * @var HistoricoSmsRepository
     */
    private $repository;

    /**
     * HistoricoSmsService constructor.
     * @param HistoricoSmsRepository $historicoSmsRepository
     */
    public function __construct(HistoricoSmsRepository $historicoSmsRepository)
    {
        $this->repository = $historicoSmsRepository;
    }

    /**
     * @param array $arrParams
     * @return HistoricoSmsEntity
     */
    public function cadastrar(array $arrParams = array()): HistoricoSmsEntity
    {
        $objHistoricoSms = new HistoricoSmsEntity();
        $this->popular($objHistoricoSms, $arrParams);
        $objHistoricoSms->save();
        return $objHistoricoSms;
    }

    /**
     * @param HistoricoSmsEntity $objHistoricoSms
     * @param array $arrParams
     */
    private function popular(HistoricoSmsEntity $objHistoricoSms, array $arrParams = array()): void
    {
        $objHistoricoSms->nu_telefone = $arrParams['nu_telefone'];
        $objHistoricoSms->id_campanha = (int) $arrParams['id_campanha'];
        $objHistoricoSms->no_cliente = $arrParams['no_cliente'];
        $objHistoricoSms->no_sistema = $arrParams['no_sistema'];
        $objHistoricoSms->dt_dia_agendamento = $arrParams['dt_dia_agendamento'];
        $objHistoricoSms->dt_hora_agendamento = $arrParams['dt_hora_agendamento'];
        $objHistoricoSms->dt_cadastro = now();
        $objHistoricoSms->in_resposta_recebida = false;
    }

    /**
     * @param string $id
     * @param array $arrParams
     * @return HistoricoSmsEntity
     */
    public function atualizar(string $id, array $arrParams = array()): HistoricoSmsEntity
    {
        $objHistoricoSms = HistoricoSmsEntity::find($id);
        $objHistoricoSms->id_membro = (int) $arrParams['id_membro'];
        $objHistoricoSms->ds_observacao = $arrParams['ds_observacao'];
        $objHistoricoSms->save();
        return $objHistoricoSms;
    }

    /**
     * @return int|null
     */
    public function getIdUltimaCampanha(): ?int
    {
        return $this->repository->getIdUltimaCampanha();
    }

    /**
     * @param string $strIdHistoricoSms
     * @return HistoricoSmsEntity|null
     */
    public function recuperar(string $strIdHistoricoSms): ?HistoricoSmsEntity
    {
        return $this->repository->findByIdHistoricoSmsLike($strIdHistoricoSms);
    }

}
