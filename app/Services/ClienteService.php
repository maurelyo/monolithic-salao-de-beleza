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
        $this->businessValidator->dtNascimentoIsValid($data['dt_nascimento']);
        return Validator::make($data, [
            'no_cliente' => ['required', 'string', 'max:255', 'unique:tb_cliente'],
            'dt_nascimento' => ['nullable', 'string', 'min:10', 'max:10'],
            'no_email' => ['email', 'min:5', 'max:150', 'nullable', 'unique:tb_cliente'],
            'nu_telefone' => ['required', 'string', 'min:15', 'max:15']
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
}
