<?php

namespace App\Http\Services;

use App\Domain\HistoricoSmsEntity;
use App\Domain\HistoricoSmsRepository;
use DateTime;

/**
 * Class HistoricoSmsService
 * @package App\Http\Services
 */
class HistoricoSmsService
{
    const RESPOSTA_SIM = 'SIM';

    /**
     * @var HistoricoSmsRepository
     */
    private $repository;

    /**
     * @var EventoService
     */
    private $eventoService;

    /**
     * HistoricoSmsService constructor.
     * @param HistoricoSmsRepository $historicoSmsRepository
     * @param EventoService $eventoService
     */
    public function __construct(HistoricoSmsRepository $historicoSmsRepository, EventoService $eventoService)
    {
        $this->repository = $historicoSmsRepository;
        $this->eventoService = $eventoService;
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
     * @param array $arrParams['id_membro', 'ds_observacao']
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
     * @param string $id
     * @param array $arrParams
     * @return HistoricoSmsEntity
     */
    public function atualizarReposta(string $id, array $arrParams = array()): HistoricoSmsEntity
    {
        $objHistoricoSms = HistoricoSmsEntity::find($id);
        $objHistoricoSms->dt_envio = $arrParams['dt_envio'];
        $objHistoricoSms->dt_confirmacao = $arrParams['dt_confirmacao'];
        $objHistoricoSms->in_resposta_recebida = true;
        $objHistoricoSms->ds_observacao = '- Resposta:' . $arrParams['resposta_recebida'];
        $objHistoricoSms->save();

        // Atualiza os status nos eventos
        $this->eventoService->atualizarConfirmacao($objHistoricoSms->nu_telefone,
            DateTime::createFromFormat('d/m', $objHistoricoSms->dt_dia_agendamento),
            strtoupper(substr($arrParams['resposta_recebida'], 0, 3)) === self::RESPOSTA_SIM
        );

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
