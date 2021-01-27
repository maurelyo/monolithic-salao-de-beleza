<?php


namespace App\Domain;


use App\Traits\UsuarioLogado as UsuarioLogadoTrait;
use DateTime;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Class EventoRepository
 * @package Domain
 */
class EventoRepository
{
    use UsuarioLogadoTrait;

    /**
     * @param array $arrParams[id_cliente, id_profissional, id_servico, dt_inicial, dt_final]
     * @return \Illuminate\Database\Query\Builder
     */
    public function listar(array $arrParams = array())
    {
        $query = DB::table('tb_evento as e')
            ->select(
                'c.no_cliente'
                , 'c.id_cliente'
                , 'c.nu_telefone'
                , 'p.id_profissional'
                , 'u.name as no_profissional'
                , 's.id_servico'
                , 's.no_servico'
                , 'e.id_evento'
                , 'e.dt_inicial'
                , 'e.dt_final'
                , 'e.in_confirmado'
            )
            ->join('tb_cliente as c', 'c.id_cliente', '=', 'e.id_cliente')
            ->join('tb_profissional as p', 'p.id_profissional', '=', 'e.id_profissional')
            ->join('users as u', 'u.id', '=', 'p.id_usuario')
            ->join('tb_servico as s', 's.id_servico', '=', 'e.id_servico')
            ->where('e.in_ativo', '=', true);

        if (isset($arrParams['id_cliente']) && !empty($arrParams['id_cliente'])) {
            $query->where('e.id_cliente', '=', $arrParams['id_cliente']);
        }

        if (isset($arrParams['id_profissional']) && !empty($arrParams['id_profissional'])) {
            $query->where('e.id_profissional', '=', $arrParams['id_profissional']);
        }

        if (isset($arrParams['id_servico']) && !empty($arrParams['id_servico'])) {
            $query->where('e.id_servico', '=', $arrParams['id_servico']);
        }

        if (isset($arrParams['dt_inicial']) && !empty($arrParams['dt_inicial'])
            && $arrParams['dt_inicial'] instanceof DateTime) {
            $query->where('e.dt_inicial', '>=', $arrParams['dt_inicial']);
        }

        if (isset($arrParams['dt_final']) && !empty($arrParams['dt_final'])
            && $arrParams['dt_final'] instanceof DateTime) {
            $query->where('e.dt_inicial', '<=', $arrParams['dt_final']);
        }
        return $query->orderBy('e.dt_inicial');
    }

    /**
     * @param array $arrParams[dt_inicial, dt_final, id_profissional]
     * @return \Illuminate\Database\Query\Builder
     */
    public function listarFullCalendar(array $arrParams = array())
    {
        $query = DB::table('tb_evento as e')
            ->select(
                DB::raw('\'/evento/\' || e.id_evento || \'/editar/\' as url')
                , 'p.id_profissional as resourceId'
                , DB::raw('c.no_cliente as title')
                , DB::raw('c.no_cliente || \' (\' || s.no_servico || \' com \' || u.name || \')\' as description')
                , 'e.dt_inicial as start'
                , 'e.dt_final as end'
                , 'e.id_evento as id'
                , 'e.id_cliente'
                , 'e.id_servico'
                , 'e.in_confirmado'
            )
            ->join('tb_cliente as c', 'c.id_cliente', '=', 'e.id_cliente')
            ->join('tb_profissional as p', 'p.id_profissional', '=', 'e.id_profissional')
            ->join('users as u', 'u.id', '=', 'p.id_usuario')
            ->join('tb_servico as s', 's.id_servico', '=', 'e.id_servico')
            ->where('e.in_ativo', '=', true);

        if (isset($arrParams['dt_inicial']) && !empty($arrParams['dt_inicial'])
            && $arrParams['dt_inicial'] instanceof DateTime) {
            $query->where('e.dt_inicial', '>=', $arrParams['dt_inicial']->format('Y-m-d 00:00:00'));
        }

        if (isset($arrParams['dt_final']) && !empty($arrParams['dt_final'])
            && $arrParams['dt_final'] instanceof DateTime) {
            $query->where('e.dt_inicial', '<=', $arrParams['dt_final']->format('Y-m-d 00:00:00'));
        }

        if (isset($arrParams['id_profissional']) && !empty($arrParams['id_profissional'])) {
            $query->where('p.id_profissional', $arrParams['id_profissional']);
        }

        if (!Auth::user()->hasAnyRole([PerfilEntity::NO_PERFIL_ADMIN, PerfilEntity::NO_PERFIL_SECRETARIA])) {
            $query->where('p.id_profissional', $this->getIdProfissionalLogado());
        }

        return $query;
    }

    /**
     * @param array $arrParams[dt_inicial, dt_final]
     * @return Builder
     */
    public function listarClienteParaNotificar(array $arrParams = array()): Builder
    {
        $query = DB::table('tb_evento as e')
            ->select(
                DB::raw('split_part(c.no_cliente, \' \', 1) as cliente')
                , DB::raw('MIN(e.dt_inicial)')
                , DB::raw('CONCAT (\'55\', regexp_replace(nu_telefone, \'[^Z0-9]+\', \'\', \'g\')) as telefone')
                , DB::raw('to_char(MIN(dt_inicial), \'DD/MM\') as dia')
                , DB::raw('to_char(MIN(dt_inicial), \'HH24:MI\') as hora')
            )
            ->join('tb_cliente as c', 'c.id_cliente', '=', 'e.id_cliente')
            ->groupBy('c.no_cliente', 'c.nu_telefone')
            ->where('e.in_ativo', '=', true)
            ->where('c.in_ativo', '=', true)
            ->where('c.in_aceita_sms', '=', true);

        if (isset($arrParams['dt_inicial']) && !empty($arrParams['dt_inicial'])
            && $arrParams['dt_inicial'] instanceof DateTime) {
            $query->where('e.dt_inicial', '>=', $arrParams['dt_inicial']->format('Y-m-d 00:00:00'));
        }

        if (isset($arrParams['dt_final']) && !empty($arrParams['dt_final'])
            && $arrParams['dt_final'] instanceof DateTime) {
            $query->where('e.dt_inicial', '<=', $arrParams['dt_final']->format('Y-m-d 23:59:59'));
        }
        return $query;
    }

    /**
     * Recupera os agendamentos de um cliente pelo numero do seu telefone
     *
     * @param string $strNuTelefoneCliente
     * @param DateTime $dtEvento
     * @return \Illuminate\Database\Query\Builder
     */
    public function listarPorTelefoneCliente(string $strNuTelefoneCliente, DateTime $dtEvento)
    {
        return DB::table('tb_evento as e')
            ->select('e.id_evento')
            ->join('tb_cliente as c', 'c.id_cliente', '=', 'e.id_cliente')
            ->where('e.in_ativo', true)
            ->where('c.in_ativo', true)
            ->whereRaw("CONCAT('55', regexp_replace(c.nu_telefone, '[^Z0-9]+', '', 'g')) = '$strNuTelefoneCliente'")
            ->whereBetween('e.dt_inicial', [$dtEvento->format('Y-m-d 00:00:00'), $dtEvento->format('Y-m-d 23:59:59')]);
    }
}
