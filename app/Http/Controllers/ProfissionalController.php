<?php

namespace App\Http\Controllers;

use App\Profissional;
use App\Roles;
use App\User;
use App\Validator\BusinessValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

/**
 * Class ProfissionalController
 * @package App\Http\Controllers
 */
class ProfissionalController extends Controller
{
    const PAGE_SIZE = 10;

    /**
     * @var BusinessValidator
     */
    private $businessValidator;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->businessValidator = new BusinessValidator();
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
            'co_cnpj' => ['string', 'min:18', 'max:18', 'nullable'],
            'name' => ['required', 'string', 'max:255', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'dt_nascimento' => ['required', 'string', 'min:10', 'max:10'],
            'nu_telefone' => ['required', 'string', 'min:15', 'max:15'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role' => ['required', 'string', 'min:6', 'max:20'],
        ]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $profissionals = DB::table('tb_profissional')
            ->select('id_profissional', 'users.name as no_profissional','users.email as no_email',
                'nu_telefone', 'dt_nascimento', 'co_cnpj', 'tb_profissional.updated_at')
            ->join('users', 'users.id', '=', 'tb_profissional.id_usuario')
            ->where('in_ativo', true)
            ->orderBy('name')
            ->paginate(self::PAGE_SIZE);
        return view('profissional.index', ['profissionals' => $profissionals]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('profissional.create', [
            'roles' => Roles::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return mixed
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $this->validator($request->all())->validate();
        $this->businessValidator->dtNascimentoIsValid($request->dt_nascimento);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        // Adicionando perfil de sistema
        $user->assignRole($request->role);
        Profissional::create([
            'id_usuario' => $user->id,
            'co_cnpj' => $request->co_cnpj,
            'dt_nascimento' =>  \DateTime::createFromFormat('d/m/Y', $request->dt_nascimento),
            'nu_telefone' => $request->nu_telefone,
        ]);
        $request->session()->flash('message', ['text' => 'Cadastro realizado com sucesso!', 'class' => 'green']);
        return redirect()->route('profissional.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param Profissional $profissional
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Profissional $profissional, Request $request)
    {
        Profissional::where('id_profissional', $profissional->id_profissional)->update(['in_ativo' => false]);
        $request->session()->flash('message', ['text' => 'Profissional excluído com sucesso!', 'class' => 'green']);
        return redirect()->route('profissional.index');
    }
}
