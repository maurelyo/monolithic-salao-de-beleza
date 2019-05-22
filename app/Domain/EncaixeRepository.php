<?php


namespace App\Domain;


use App\Traits\UsuarioLogado as UsuarioLogadoTrait;
use DateTime;
use Illuminate\Support\Facades\DB;

/**
 * Class EncaixeRepository
 * @package Domain
 */
class EncaixeRepository
{
    use UsuarioLogadoTrait;

    /**
     * @param array $arrParams[id_cliente, id_profissional, id_servico, dt_encaixe]
     * @return \Illuminate\Database\Query\Builder
     */
    public function listar(array $arrParams = array())
    {
        $query = DB::table('tb_encaixe as e')
            ->select(
                'c.no_cliente'
                , 'u.name as no_profissional'
                , 'e.in_profissional_flexivel'
                , 's.no_servico'
                , 'e.dt_encaixe'
                , 'e.id_encaixe'
                , 'e.id_servico'
            )
            ->join('tb_cliente as c', 'c.id_cliente', '=', 'e.id_cliente')
            ->join('tb_servico as s', 's.id_servico', '=', 'e.id_servico')
            ->leftJoin('tb_profissional as p', 'p.id_profissional', '=', 'e.id_profissional')
            ->leftJoin('tb_usuario as u', 'u.id', '=', 'p.id_usuario')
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

        if (isset($arrParams['dt_encaixe']) && !empty($arrParams['dt_encaixe'])
            && $arrParams['dt_encaixe'] instanceof DateTime) {
            $this->dtEncaixeParam = $arrParams['dt_encaixe'];
            $query->where(function ($query) {
                $query->whereBetween(
                    'e.dt_encaixe', [
                    $this->dtEncaixeParam->format('Y-m-d 00:00:00'),
                    $this->dtEncaixeParam->format('Y-m-d 23:59:59')
                ])
                    ->orWhere('e.dt_encaixe', null);
            });
        }
        return $query->orderBy('e.created_at');
    }
}
