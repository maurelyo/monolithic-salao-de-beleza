<?php

namespace App\Http\Services;

use App\Domain\EncaixeEntity;
use App\Domain\EncaixeRepository;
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
     * @var EncaixeRepository
     */
    protected $repository;

    /**
     * EncaixeService constructor.
     * @param ClienteService $clienteService
     * @param ProfissionalService $profissionalService
     * @param ServicoService $servicoService
     * @param EncaixeRepository $encaixeRepository
     */
    public function __construct(
        ClienteService $clienteService,
        ProfissionalService $profissionalService,
        ServicoService $servicoService,
        EncaixeRepository $encaixeRepository
    )
    {
        $this->clienteService = $clienteService;
        $this->profissionalService = $profissionalService;
        $this->servicoService = $servicoService;
        $this->repository = $encaixeRepository;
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
     * @return \Illuminate\Database\Query\Builder
     */
    public function listar(array $arrParams = array())
    {
        return $this->repository->listar($arrParams);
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
