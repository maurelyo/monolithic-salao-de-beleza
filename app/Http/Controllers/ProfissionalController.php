<?php

namespace App\Http\Controllers;

use App\Profissional;
use App\User;
use App\Validator\BusinessValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

/**
 * Class ProfissionalController
 * @package App\Http\Controllers
 */
class ProfissionalController extends Controller
{
    /**
     * @var BusinessValidator
     */
    private $validator;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->validator = new BusinessValidator();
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
            'co_cnpj' => ['string', 'min:18', 'max:18'],
            'name' => ['required', 'string', 'max:255', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'dt_nascimento' => ['required', 'string', 'min:10', 'max:10'],
            'nu_telefone' => ['required', 'string', 'min:15', 'max:15'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $profissionals = Profissional::where('in_ativo', true)->get();
        return view('profissional.index', ['profissionals' => $profissionals]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('profissional.create');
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
        $this->validator->dtNascimentoIsValid($request->dt_nascimento);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->email),
        ]);
        Profissional::create([
            'id_usuario' => $user->id,
            'co_cnpj' => $request->co_cnpj,
            'dt_nascimento' =>  \DateTime::createFromFormat('d/m/Y', $request->dt_nascimento),
            'nu_telefone' => $request->nu_telefone,
        ]);
        return redirect()->route('profissional.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Profissional  $profissional
     * @return \Illuminate\Http\Response
     */
    public function show(Profissional $profissional)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Profissional  $profissional
     * @return \Illuminate\Http\Response
     */
    public function edit(Profissional $profissional)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Profissional  $profissional
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Profissional $profissional)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Profissional  $profissional
     * @return \Illuminate\Http\Response
     */
    public function destroy(Profissional $profissional)
    {
        Profissional::where('id_profissional', $profissional->id_profissional)->update(['in_ativo' => false]);
        return $this->index();
    }
}
