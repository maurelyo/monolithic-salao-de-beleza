<?php

namespace App\Http\Controllers\Auth;

use App\Domain\PerfilEntity;
use App\Domain\ProfissionalEntity;
use App\Domain\UsuarioEntity;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'co_cnpj' => ['required', 'string', 'min:18', 'max:18'],
            'name' => ['required', 'string', 'max:255', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'dt_nascimento' => ['required', 'string', 'min:10', 'max:10'],
            'nu_telefone' => ['required', 'string', 'min:15', 'max:15'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Domain\UsuarioEntity
     */
    protected function create(array $data)
    {
        $user = UsuarioEntity::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
        // Adicionando perfil de usuario comum
        $user->assignRole(PerfilEntity::NO_PERFIL_USUARIO_COMUM);
        ProfissionalEntity::create([
            'id_usuario' => $user->id,
            'co_cnpj' => $data['co_cnpj'],
            'dt_nascimento' => \DateTime::createFromFormat('d/m/Y', $data['dt_nascimento']),
            'nu_telefone' => $data['nu_telefone'],
        ]);
        return $user;
    }
}
