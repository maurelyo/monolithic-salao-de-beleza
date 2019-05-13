<?php

namespace App\Http\Services;

use App\Domain\EncaixeEntity;
use App\Domain\EventoEntity;
use App\Domain\PerfilEntity;
use App\Traits\UsuarioLogado as UsuarioLogadoTrait;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Class EventoService
 * @package App\Http\Services
 */
class EventoService
{
    use UsuarioLogadoTrait;

    /**
     * @var ClienteService
     */
    protected $clienteService;

    /**
     * @var ProfissionalService
     */
    protected $profissionalService;

    /**
     * @var ServicoService
     */
    protected $servicoService;

    /**
     * @var EncaixeService
     */
    protected $encaixeService;

    /**
     * EventoService constructor.
     * @param ClienteService $clienteService
     * @param ProfissionalService $profissionalService
     * @param ServicoService $servicoService
     * @param EncaixeService $encaixeService
     */
    public function __construct(
        ClienteService $clienteService,
        ProfissionalService $profissionalService,
        ServicoService $servicoService,
        EncaixeService $encaixeService
    )
    {
        $this->clienteService = $clienteService;
        $this->profissionalService = $profissionalService;
        $this->servicoService = $servicoService;
        $this->encaixeService = $encaixeService;
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param array $data
     * @return array
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'id_profissional'   =>  ['required', 'string', 'min:36', 'max:36'],
            'id_servico'        =>  ['required', 'string', 'min:36', 'max:36'],
            'dt_agenda'         =>  ['required', 'string', 'min:10', 'max:10'],
            'hr_inicial'        =>  ['required', 'string', 'min:5', 'max:5'],
            'hr_final'          =>  ['required', 'string', 'min:5', 'max:5'],
            'id_encaixe'        =>  ['nullable', 'string', 'min:36', 'max:36'],
        ])->validate();
    }

    /**
     * Validator para alterações (nenhum campo obrigatório)
     * podendo alterar apenas um ou mais atributos
     *
     * @param array $data
     * @return array
     */
    protected function validatorUpdate(array $data)
    {
        return Validator::make($data, [
            'id_profissional'   =>  ['nullable', 'string', 'min:36', 'max:36'],
            'id_servico'        =>  ['nullable', 'string', 'min:36', 'max:36'],
            'dt_agenda'         =>  ['required_without:hr_inicial|hr_final', 'string', 'min:10', 'max:10'],
            'hr_inicial'        =>  ['nullable', 'string', 'min:5', 'max:5'],
            'hr_final'          =>  ['nullable', 'string', 'min:5', 'max:5'],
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
            , 'c.id_cliente'
            , 'c.nu_telefone'
            , 'p.id_profissional'
            , 'u.name as no_profissional'
            , 's.id_servico'
            , 's.no_servico'
            , 'e.id_evento'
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
        return $query->orderBy('e.dt_inicial')->get();
    }

    /**
     * @param array $arrParams
     * @return EventoEntity
     * @throws ValidationException
     */
    public function cadastrar(array $arrParams = array()): EventoEntity
    {
        $this->validator($arrParams);
        $objEncaixe = null;
        if (isset($arrParams['id_encaixe']) && !empty($arrParams['id_encaixe'])) {
            $objEncaixe = $this->encaixeService->recuperar($arrParams['id_encaixe']);
            $arrParams['id_cliente_cadastrado'] = $objEncaixe->id_cliente;
            $arrParams['id_servico'] = $objEncaixe->id_servico;
        }

        $objCliente = $this->clienteService->cadastrarOuRecuperar($arrParams);
        $objProfissional = $this->profissionalService->recuperar($arrParams['id_profissional']);
        $objServico = $this->servicoService->recuperar($arrParams['id_servico']);
        $objEvento = EventoEntity::create([
            'id_cliente' => $objCliente->id_cliente,
            'id_profissional' => $objProfissional->id_profissional,
            'id_servico' => $objServico->id_servico,
            'dt_inicial' => DateTime::createFromFormat('d/m/YH:i', $arrParams['dt_agenda'] . $arrParams['hr_inicial']),
            'dt_final' => DateTime::createFromFormat('d/m/YH:i', $arrParams['dt_agenda'] . $arrParams['hr_final']),
            'in_ativo' => true,
            'id_usuario' => Auth::user()->getAuthIdentifier(),
        ]);

        if ($objEncaixe instanceof EncaixeEntity) {
            $this->encaixeService->deletar($objEncaixe);
        }
        return $objEvento;
    }

    /**
     * @return array
     */
    public function getIntervaloAgendaAberta(): array
    {
        return [
            "08:00", "08:30", "09:00", "09:30", "10:00", "10:30", "11:00", "11:30", "12:00", "12:30", "13:00", "13:30",
            "14:00", "14:30", "15:00", "15:30", "16:00", "16:30", "17:00", "17:30", "18:00", "18:30", "19:00", "19:30",
            "20:00", "20:30", "21:00",
        ];
    }

    /**
     * @param array $arrParams[dt_inicial, dt_final, id_profissional]
     * @return \Illuminate\Support\Collection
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

        if (!Auth::user()->hasRole(PerfilEntity::NO_PERFIL_ADMIN)) {
            $query->where('p.id_profissional', $this->getIdProfissionalLogado());
        }

        return $query->get();
    }

    /**
     * Altera o status para inativo
     * @param string $id
     * @return mixed
     */
    public function deletar(string $id)
    {
        $objEvento = EventoEntity::find($id);
        $objEvento->in_ativo = false;
        $objEvento->id_usuario = Auth::user()->getAuthIdentifier();
        $objEvento->save();
        return $objEvento;
    }

    /**
     * @param string $id
     * @param array $arrParams
     * @return EventoEntity
     * @throws ValidationException
     */
    public function atualizar(string $id, array $arrParams = array()): EventoEntity
    {
        $this->validatorUpdate($arrParams);

        $objEvento = EventoEntity::find($id);
        $arrAlteracao = $this->popular($arrParams);
        $objEvento->update($arrAlteracao);

        return $objEvento;
    }

    /**
     * @param array $arrParams
     * @return array
     * @throws ValidationException
     */
    private function popular(array $arrParams = array()): array
    {
        $arrAlteracao['id_usuario'] = Auth::user()->getAuthIdentifier();
        if (isset($arrParams['no_cliente']) && !empty($arrParams['no_cliente']) ||
            isset($arrParams['id_cliente_cadastrado']) && !empty($arrParams['id_cliente_cadastrado'])) {
            $objCliente = $this->clienteService->cadastrarOuRecuperar($arrParams);
            $arrAlteracao['id_cliente'] = $objCliente->id_cliente;
        }
        if (isset($arrParams['id_profissional']) && !empty($arrParams['id_profissional'])) {
            $objProfissional = $this->profissionalService->recuperar($arrParams['id_profissional']);
            $arrAlteracao['id_profissional'] = $objProfissional->id_profissional;
        }
        if (isset($arrParams['id_servico']) && !empty($arrParams['id_servico'])) {
            $objServico = $this->servicoService->recuperar($arrParams['id_servico']);
            $arrAlteracao['id_servico'] = $objServico->id_servico;
        }
        if (isset($arrParams['hr_inicial']) && !empty($arrParams['hr_inicial'])) {
            $arrAlteracao['dt_inicial'] = DateTime::createFromFormat('d/m/YH:i', $arrParams['dt_agenda'] . $arrParams['hr_inicial']);
        }
        if (isset($arrParams['hr_final']) && !empty($arrParams['hr_final'])) {
            $arrAlteracao['dt_final'] = DateTime::createFromFormat('d/m/YH:i', $arrParams['dt_agenda'] . $arrParams['hr_final']);
        }
        return $arrAlteracao;
    }
}
