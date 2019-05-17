<?php

namespace App\Http\Services;


use App\Domain\ClienteEntity;
use App\Domain\ClienteRepository;
use App\Validator\BusinessValidator;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Class ClienteService
 * @package App\Http\Services
 */
class ClienteService
{
    /**
     * @var BusinessValidator
     */
    protected $businessValidator;

    /**
     * @var ClienteRepository
     */
    protected $repository;

    /**
     * ClienteService constructor.
     * @param BusinessValidator $businessValidator
     * @param ClienteRepository $clienteRepository
     */
    public function __construct(BusinessValidator $businessValidator,
                                ClienteRepository $clienteRepository)
    {
        $this->businessValidator = $businessValidator;
        $this->repository = $clienteRepository;
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param array $data
     * @return array
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validator(array $data)
    {
        if (isset($data['dt_nascimento'])) {
            $this->businessValidator->dtNascimentoIsValid($data['dt_nascimento']);
        }
        return Validator::make($data, [
            'id_cliente_cadastrado' => ['required_if:no_cliente,' . null, 'uuid', 'nullable'],
            'no_cliente'            => ['required_if:id_cliente_cadastrado,' . null, 'nullable', 'string', 'max:200'],
            'dt_nascimento'         => ['string', 'min:10', 'max:10', 'nullable'],
            'no_email'              => ['email', 'min:5', 'max:150', 'nullable'],
            'nu_telefone'           => ['required_if:id_cliente_cadastrado,' . null, 'string', 'min:15', 'max:15', 'nullable'],
            'in_aceita_sms'         => ['nullable', 'string', 'max:2'],
        ])->validate();
    }

    /**
     * @param string $id
     * @param array $data
     * @return array
     * @throws ValidationException
     */
    protected function validatorUpdate(string $id, array $data = array())
    {
        if (isset($data['dt_nascimento'])) {
            $this->businessValidator->dtNascimentoIsValid($data['dt_nascimento']);
        }
        return Validator::make($data, [
            'no_email' => [
                Rule::unique('tb_cliente')->ignore($id, 'id_cliente'),
                'email', 'min:5', 'max:150', 'nullable'
            ],
            'no_cliente'    => ['required', 'string', 'max:255'],
            'dt_nascimento' => ['nullable', 'string', 'min:10', 'max:10'],
            'nu_telefone'   => ['required', 'string', 'min:15', 'max:15'],
            'in_aceita_sms' => ['nullable', 'string', 'max:2'],
        ])->validate();
    }

    /**
     * @param array $arrParams
     * @return ClienteEntity
     * @throws \Illuminate\Validation\ValidationException
     */
    public function cadastrar(array $arrParams = array()): ClienteEntity
    {
        $this->validator($arrParams);
        $dtNascimento = $arrParams['dt_nascimento'];
        return ClienteEntity::create([
            'no_cliente' => $arrParams['no_cliente'],
            'dt_nascimento' => $dtNascimento ? DateTime::createFromFormat('d/m/Y', $dtNascimento) : null,
            'no_email' => $arrParams['no_email'],
            'nu_telefone' => $arrParams['nu_telefone'],
            'id_usuario' => Auth::user()->getAuthIdentifier(),
            'in_aceita_sms' => isset($arrParams['in_aceita_sms']),
        ]);
    }

    /**
     * @param string $id
     * @return ClienteEntity
     */
    public function recuperar(string $id): ClienteEntity
    {
        $objCliente = ClienteEntity::find($id);
        if (!$objCliente instanceof ClienteEntity) {
            throw ValidationException::withMessages(
                ['id_servico' => 'Cliente não encontrado para o parâmetro informado']);
        }
        return $objCliente;
    }

    /**
     * Caso seja selecionado um Cliente o recupera
     * Se não realiza um novo cadastro
     *
     * @param array $arrParams
     * @return ClienteEntity
     * @throws ValidationException
     */
    public function cadastrarOuRecuperar(array $arrParams): ClienteEntity
    {
        if (isset($arrParams['id_cliente_cadastrado']) && !empty($arrParams['id_cliente_cadastrado'])) {
            $this->validator(['id_cliente_cadastrado' => $arrParams['id_cliente_cadastrado']]);
            return $this->recuperar($arrParams['id_cliente_cadastrado']);
        }
        $this->validator($arrParams);
        return $this->cadastrar($arrParams);
    }

    /**
     * @param string $id
     * @param array $arrParams
     * @return mixed
     * @throws ValidationException
     */
    public function atualizar(string $id, array $arrParams = array())
    {
        $this->validatorUpdate($id, $arrParams);
        return ClienteEntity::where('id_cliente', $id)
            ->update([
                'no_cliente' => $arrParams['no_cliente'],
                'dt_nascimento' => $arrParams['dt_nascimento'] ? \DateTime::createFromFormat('d/m/Y', $arrParams['dt_nascimento']) : null,
                'no_email' => $arrParams['no_email'],
                'nu_telefone' => $arrParams['nu_telefone'],
                'id_usuario' => Auth::user()->getAuthIdentifier(),
                'in_aceita_sms' => isset($arrParams['in_aceita_sms']),
            ]);
    }

    /**
     * @param $mixTextoPesquisa
     * @return mixed
     */
    public function pesquisar($mixTextoPesquisa = null)
    {
        return $this->repository->pesquisar($mixTextoPesquisa);
    }
}
