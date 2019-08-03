<?php


namespace App\Http\Services;


use App\Domain\EventoEntity;
use App\Domain\HistoricoEventoEntity;

/**
 * Class HistoricoEventoService
 * @package App\Http\Services
 */
class HistoricoEventoService
{
    /**
     * @param EventoEntity $objEvento
     * @return HistoricoEventoEntity
     */
    public function cadastrar(EventoEntity $objEvento)
    {
        $objHistoricoEvento = new HistoricoEventoEntity();
        $this->popular($objHistoricoEvento, $objEvento);
        $objHistoricoEvento->save();
        return $objHistoricoEvento;
    }

    /**
     * @param HistoricoEventoEntity $objHistoricoEvento
     * @param EventoEntity $objEvento
     */
    private function popular(HistoricoEventoEntity $objHistoricoEvento, EventoEntity $objEvento)
    {
        $objHistoricoEvento->id_historico_evento    = $objEvento->id_historico_evento;
        $objHistoricoEvento->id_evento              = $objEvento->id_evento;
        $objHistoricoEvento->id_cliente             = $objEvento->id_cliente;
        $objHistoricoEvento->id_profissional        = $objEvento->id_profissional;
        $objHistoricoEvento->id_servico             = $objEvento->id_servico;
        $objHistoricoEvento->dt_inicial             = $objEvento->dt_inicial;
        $objHistoricoEvento->dt_final               = $objEvento->dt_final;
        $objHistoricoEvento->in_ativo               = $objEvento->in_ativo;
        $objHistoricoEvento->id_usuario             = $objEvento->id_usuario;
        $objHistoricoEvento->in_confirmado          = $objEvento->in_confirmado;
    }
}
