<?php

namespace App\Http\Services;

use App\Domain\ProfissionalEntity;
use App\Domain\ProfissionalRepository;
use App\Domain\UsuarioEntity;
use App\Validator\BusinessValidator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Class ProfissionalService
 * @package App\Http\Services
 */
class ProfissionalService
{
    /**
     * @var BusinessValidator
     */
    protected $businessValidator;
    /**
     * @var ProfissionalRepository
     */
    protected $repository;

    /**
     * ProfissionalService constructor.
     * @param BusinessValidator|null $businessValidator
     * @param ProfissionalRepository $profissionalRepository
     */
    public function __construct(BusinessValidator $businessValidator,
                                ProfissionalRepository $profissionalRepository)
    {
        $this->businessValidator = $businessValidator;
        $this->repository = $profissionalRepository;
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
            'co_cnpj' =>        ['string', 'min:18', 'max:18', 'nullable'],
            'name' =>           ['required', 'string', 'max:255', 'unique:tb_usuario'],
            'email' =>          ['required', 'string', 'email', 'max:255', 'unique:tb_usuario'],
            'dt_nascimento' =>  ['required', 'string', 'min:10', 'max:10'],
            'nu_telefone' =>    ['required', 'string', 'min:15', 'max:15'],
            'password' =>       ['required', 'string', 'min:6', 'confirmed'],
            'role' =>           ['required', 'string', 'min:6', 'max:50'],
        ])->validate();
    }

    /**
     * @param array $arrParams
     * @return ProfissionalEntity
     * @throws \Illuminate\Validation\ValidationException
     */
    public function cadastrar(array $arrParams = array()): ProfissionalEntity
    {
        $this->validator($arrParams);
        $user = UsuarioEntity::create([
            'name' => $arrParams['name'],
            'email' => $arrParams['email'],
            'password' => Hash::make($arrParams['password']),
        ]);
        // Adicionando perfil de sistema
        $user->assignRole($arrParams['role']);
        return ProfissionalEntity::create([
            'id_usuario' => $user->id,
            'co_cnpj' => $arrParams['co_cnpj'],
            'dt_nascimento' =>  \DateTime::createFromFormat('d/m/Y', $arrParams['dt_nascimento']),
            'nu_telefone' => $arrParams['nu_telefone'],
        ]);
    }

    /**
     * @param string $id
     * @return mixed
     */
    public function recuperar(string $id): ProfissionalEntity
    {
        $objProfissional = ProfissionalEntity::find($id);
        if (!$objProfissional instanceof ProfissionalEntity) {
            throw ValidationException::withMessages(
                ['id_profissional' => 'Profissional não encontrado para o parâmetro informado']);
        }
        return $objProfissional;
    }

    /**
     * @param bool $booUsuarioComum
     * @return \Illuminate\Database\Query\Builder
     */
    public function listar($booUsuarioComum = false)
    {
        return $this->repository->listarProfissionais($booUsuarioComum);
    }
}
