<?php

namespace App\Http\Controllers;

use App\Cliente;
use App\Validator\BusinessValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Class ClienteController
 * @package App\Http\Controllers
 */
class ClienteController extends Controller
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
            'no_cliente' => ['required', 'string', 'max:255', 'unique:tb_cliente'],
            'dt_nascimento' => ['required', 'date', 'before'],
            'no_email' => ['string', 'min:5', 'max:150'],
            'nu_telefone' => ['required', 'string', 'min:15', 'max:15'],
        ]);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $clientes = Cliente::where('in_ativo', true)->get();
        return view('cliente.index', ['clientes' => $clientes]);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('cliente.create');
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Support\Renderable
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $this->validator->dtNascimentoIsValid($request->dt_nascimento);
        Cliente::create([
            'no_cliente' => $request->no_cliente,
            'dt_nascimento' => \DateTime::createFromFormat('d/m/Y', $request->dt_nascimento),
            'no_email' => $request->no_email,
            'nu_telefone' => $request->nu_telefone,
        ]);
        return redirect()->route('cliente.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Cliente  $cliente
     * @return \Illuminate\Http\Response
     */
    public function show(Cliente $cliente)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Cliente  $cliente
     * @return \Illuminate\Http\Response
     */
    public function edit(Cliente $cliente)
    {
        return $this->index();
        var_dump($cliente);
        die;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Cliente  $cliente
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Cliente $cliente)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Cliente $cliente
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Cliente $cliente)
    {
        Cliente::where('id_cliente', $cliente->id_cliente)->update(['in_ativo' => false]);
        return $this->index();
    }
}
