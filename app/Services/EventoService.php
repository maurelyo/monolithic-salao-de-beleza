<?php

namespace App\Services;

use App\Cliente as ClienteEntity;
use App\Evento as EventoEntity;
use App\Profissional as ProfissionalEntity;
use App\Servico as ServicoEntity;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Class EventoService
 * @package App\Services
 */
class EventoService
{
    /**
     * Get a validator for an incoming registration request.
     *
     * @param array $data
     * @return array
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'id_cliente'        =>  ['required', 'string', 'min:36', 'max:36'],
            'id_profissional'   =>  ['required', 'string', 'min:36', 'max:36'],
            'id_servico'        =>  ['required', 'string', 'min:36', 'max:36'],
            'dt_inicial'        =>  ['required', 'string', 'min:16', 'max:16'],
            'dt_final'          =>  ['required', 'string', 'min:16', 'max:16'],
        ])->validate();
    }

    /**
     * @param array $arrParams[id_cliente, id_profissional, id_servico, dt_inicial, dt_final]
     * @return \Illuminate\Support\Collection
     */
    public function listar(array $arrParams = array())
    {
        $query = DB::table('tb_evento as e')
        ->select(
            'c.no_cliente'
            , 'u.name'
            , 's.no_servico'
            , 'e.dt_inicial'
            , 'e.dt_final'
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
        return $query->get();
    }

    /**
     * @param array $arrParams
     * @return EventoEntity
     */
    public function cadastrar(array $arrParams = array()): EventoEntity
    {
        $this->validator($arrParams);
        $objCliente = ClienteEntity::find($arrParams['id_cliente']);
        if (!$objCliente instanceof ClienteEntity) {
            throw ValidationException::withMessages(
                ['id_cliente' => 'Cliente não encontrado para o parâmetro informado']);
        }
        $objProfissional = ProfissionalEntity::find($arrParams['id_profissional']);
        if (!$objProfissional instanceof ProfissionalEntity) {
            throw ValidationException::withMessages(
                ['id_profissional' => 'Profissional não encontrado para o parâmetro informado']);
        }
        $objServico = ServicoEntity::find($arrParams['id_servico']);
        if (!$objServico instanceof ServicoEntity) {
            throw ValidationException::withMessages(
                ['id_servico' => 'Serviço não encontrado para o parâmetro informado']);
        }
        return EventoEntity::create([
            'id_cliente' => $objCliente->id_cliente,
            'id_profissional' => $objProfissional->id_profissional,
            'id_servico' => $objServico->id_servico,
            'dt_inicial' => DateTime::createFromFormat('d/m/Y H:i', $arrParams['dt_inicial']),
            'dt_final' => DateTime::createFromFormat('d/m/Y H:i', $arrParams['dt_final']),
            'in_ativo' => true,
            'id_usuario' => Auth::user()->getAuthIdentifier(),
        ]);
    }
}
