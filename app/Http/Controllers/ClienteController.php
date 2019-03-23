<?php

namespace App\Http\Controllers;

use App\Cliente;
use App\Services\ClienteService;
use App\Validator\BusinessValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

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
     * @var ClienteService
     */
    protected $clienteService;

    /**
     * Create a new controller instance.
     *
     * ClienteController constructor.
     * @param ClienteService $clienteService
     */
    public function __construct(ClienteService $clienteService)
    {
        $this->middleware('auth');
        $this->businessValidator = new BusinessValidator();
        $this->clienteService = $clienteService;
    }

    /**
     * @param Request $request
     * @param Cliente $cliente
     * @return \Illuminate\Contracts\Validation\Validator
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validatorUpdate(Request $request, Cliente $cliente)
    {
        $this->businessValidator->dtNascimentoIsValid($request->dt_nascimento);
        return Validator::make($request->all(), [
            'no_email' => [
                Rule::unique('tb_cliente')->ignore($cliente->id_cliente, 'id_cliente'),
                'email', 'min:5', 'max:150', 'nullable'

            ],
            'no_cliente' => [
                Rule::unique('tb_cliente')->ignore($cliente->id_cliente, 'id_cliente'),
                'required', 'string', 'max:255'
            ],
            'dt_nascimento' => ['nullable', 'string', 'min:10', 'max:10'],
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
        $clientes = Cliente::where('in_ativo', true)->orderBy('created_at', 'DESC')->paginate(self::PAGE_SIZE);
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
        $this->clienteService->cadastrar($request->all());
        $request->session()->flash('message', ['text' => 'Cadastro realizado com sucesso!', 'class' => 'green']);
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
        $request->session()->flash('message', ['text' => 'Cliente excluído com sucesso!', 'class' => 'green']);
        return redirect()->route('cliente.index');
    }

    /**
     * @param Cliente $cliente
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit(Cliente $cliente)
    {
        return view('cliente.create', ['cliente' => $cliente]);
    }

    /**
     * @param Request $request
     * @param Cliente $cliente
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(Request $request, Cliente $cliente)
    {
        $this->validatorUpdate($request, $cliente)->validate();
        Cliente::where('id_cliente', $cliente->id_cliente)
        ->update([
            'no_cliente' => $request->no_cliente,
            'dt_nascimento' => $request->dt_nascimento ?\DateTime::createFromFormat('d/m/Y', $request->dt_nascimento) : null,
            'no_email' => $request->no_email,
            'nu_telefone' => $request->nu_telefone,
        ]);
        $request->session()->flash('message', ['text' => 'Cadastro atualizado com sucesso!', 'class' => 'green']);
        return redirect()->route('cliente.index');
    }
}
