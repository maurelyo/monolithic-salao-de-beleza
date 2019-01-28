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
            'no_cliente' => ['required', 'string', 'max:255', 'unique:tb_cliente'],
            'dt_nascimento' => ['required', 'string', 'min:10', 'max:10'],
            'no_email' => ['email', 'min:5', 'max:150', 'nullable', 'unique:tb_cliente'],
            'nu_telefone' => ['required', 'string', 'min:15', 'max:15']
        ]);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $clientes = Cliente::where('in_ativo', true)->orderBy('no_cliente')->paginate(self::PAGE_SIZE);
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
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $this->cadastrarCliente($request);
        return redirect()->route('cliente.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param Cliente $cliente
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Cliente $cliente, Request $request)
    {
        Cliente::where('id_cliente', $cliente->id_cliente)->update(['in_ativo' => false]);
        $request->session()->flash('message', ['text' => 'Cadastro excluído com sucesso!', 'class' => 'green']);
        return redirect()->route('cliente.index');
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Illuminate\Validation\ValidationException
     */
    public function cadastrarCliente(Request $request)
    {
        $this->validator($request->all())->validate();
        $this->businessValidator->dtNascimentoIsValid($request->dt_nascimento);
        $request->session()->flash('message', ['text' => 'Cadastro realizado com sucesso!', 'class' => 'green']);
        return Cliente::create([
            'no_cliente' => $request->no_cliente,
            'dt_nascimento' => \DateTime::createFromFormat('d/m/Y', $request->dt_nascimento),
            'no_email' => $request->no_email,
            'nu_telefone' => $request->nu_telefone,
        ]);
    }
}
