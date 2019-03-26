<?php

namespace App\Services;


use App\Cliente as ClienteEntity;
use App\Validator\BusinessValidator;
use DateTime;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Class ClienteService
 * @package App\Services
 */
class ClienteService
{
    /**
     * @var BusinessValidator
     */
    protected $businessValidator;

    /**
     * ClienteService constructor.
     * @param BusinessValidator|null $businessValidator
     */
    public function __construct(BusinessValidator $businessValidator = null)
    {
        $this->businessValidator = $businessValidator;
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
            'no_cliente'            => ['required_if:id_cliente_cadastrado,' . null, 'nullable', 'string', 'max:200', 'unique:tb_cliente'],
            'dt_nascimento'         => ['string', 'min:10', 'max:10', 'nullable'],
            'no_email'              => ['email', 'min:5', 'max:150', 'nullable'],
            'nu_telefone'           => ['required_if:id_cliente_cadastrado,' . null, 'string', 'min:15', 'max:15', 'nullable']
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
}
