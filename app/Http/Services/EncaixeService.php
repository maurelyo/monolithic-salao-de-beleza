<?php

namespace App\Http\Services;

use App\Domain\EncaixeEntity;
use App\Domain\EventoEntity;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Class EncaixeService
 * @package App\Http\Services
 */
class EncaixeService
{
    /**
     * Data de encaixe global no escopo da service
     *
     * @var DateTime
     */
    private $dtEncaixeParam;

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
     * EncaixeService constructor.
     *
     * @param ClienteService $clienteService
     * @param ProfissionalService $profissionalService
     * @param ServicoService $servicoService
     */
    public function __construct(
        ClienteService $clienteService,
        ProfissionalService $profissionalService,
        ServicoService $servicoService
    )
    {
        $this->clienteService = $clienteService;
        $this->profissionalService = $profissionalService;
        $this->servicoService = $servicoService;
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
            'id_profissional'           =>  ['nullable', 'uuid'],
            'in_profissional_flexivel'  =>  ['nullable', 'string', 'max:2'],
            'id_servico'                =>  ['required', 'uuid'],
            'dt_encaixe'                =>  ['nullable', 'string', 'min:10', 'max:10'],
        ])->validate();
    }

    /**
     * @param array $arrParams
     * @return EncaixeEntity
     * @throws \Illuminate\Validation\ValidationException
     */
    public function cadastrar(array $arrParams = array()): EncaixeEntity
    {
        $this->validator($arrParams);
        $objCliente = $this->clienteService->cadastrarOuRecuperar($arrParams);
        if (isset($arrParams['id_profissional']) && !empty($arrParams['id_profissional'])) {
            $objProfissional = $this->profissionalService->recuperar($arrParams['id_profissional']);
        }
        $objServico = $this->servicoService->recuperar($arrParams['id_servico']);
        $dtEncaixe = $arrParams['dt_encaixe'] ? DateTime::createFromFormat('d/m/Y', $arrParams['dt_encaixe']) : null;
        return EncaixeEntity::create([
            'id_cliente' => $objCliente->id_cliente,
            'id_profissional' => $objProfissional->id_profissional ?? null,
            'in_profissional_flexivel' => isset($arrParams['id_profissional_flexivel']),
            'id_servico' => $objServico->id_servico,
            'dt_encaixe' => $dtEncaixe,
            'in_ativo' => true,
            'id_usuario' => Auth::user()->getAuthIdentifier(),
        ]);
    }

    /**
     * @param array $arrParams[id_cliente, id_profissional, id_servico, dt_encaixe]
     * @return \Illuminate\Support\Collection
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
            ->leftJoin('users as u', 'u.id', '=', 'p.id_usuario')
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
        return $query->orderBy('e.created_at')->get();
    }

    /**
     * @param string $id
     * @return mixed
     */
    public function recuperar(string $id): EncaixeEntity
    {
        $objRecuperado = EncaixeEntity::find($id);
        if (!$objRecuperado instanceof EncaixeEntity) {
            throw ValidationException::withMessages(
                ['id_encaixe' => 'Encaixe não encontrado para o parâmetro informado']);
        }
        return $objRecuperado;
    }

    /**
     * Altera o status para inativo
     * @param EncaixeEntity $objEncaixe
     * @return mixed
     */
    public function deletar(EncaixeEntity $objEncaixe)
    {
        return EncaixeEntity::where('id_encaixe', $objEncaixe->id_encaixe)->update(['in_ativo' => false]);
    }
}
