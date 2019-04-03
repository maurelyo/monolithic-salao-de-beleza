<?php

namespace App\Http\Controllers;

use App\Cliente as ClienteEntity;
use App\Services\ClienteService;
use App\Services\ComandaService;
use App\Services\EncaixeService;
use App\Services\EventoService;
use App\Utils\Utils;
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
     * @var EncaixeService
     */
    protected $encaixeService;

    /**
     * @var EventoService
     */
    protected $eventoService;

    /**
     * @var ComandaService
     */
    protected $comandaService;

    /**
     * Create a new controller instance.
     *
     * ClienteController constructor.
     * @param ClienteService $clienteService
     * @param EncaixeService $encaixeService
     * @param EventoService $eventoService
     * @param ComandaService $comandaService
     */
    public function __construct(ClienteService $clienteService,
                                EncaixeService $encaixeService,
                                EventoService $eventoService,
                                ComandaService $comandaService
    ) {
        $this->middleware('auth');
        $this->businessValidator = new BusinessValidator();
        $this->clienteService = $clienteService;
        $this->encaixeService = $encaixeService;
        $this->eventoService = $eventoService;
        $this->comandaService = $comandaService;
    }

    /**
     * @param Request $request
     * @param ClienteEntity $cliente
     * @return \Illuminate\Contracts\Validation\Validator
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validatorUpdate(Request $request, ClienteEntity $cliente)
    {
        $this->businessValidator->dtNascimentoIsValid($request->dt_nascimento);
        return Validator::make($request->all(), [
            'no_email' => [
                Rule::unique('tb_cliente')->ignore($cliente->id_cliente, 'id_cliente'),
                'email', 'min:5', 'max:150', 'nullable'

            ],
            'no_cliente' => [
//                Rule::unique('tb_cliente')->ignore($cliente->id_cliente, 'id_cliente'),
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
        $clientes = ClienteEntity::where('in_ativo', true)->orderBy('created_at', 'DESC')->paginate(self::PAGE_SIZE);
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
        $request->session()->flash('message', ['text' => 'Cliente cadastrado com sucesso!', 'class' => 'green']);
        return redirect()->route('cliente.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param ClienteEntity $cliente
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(ClienteEntity $cliente, Request $request)
    {
        ClienteEntity::where('id_cliente', $cliente->id_cliente)->update(['in_ativo' => false]);
        $request->session()->flash('message', ['text' => 'Cliente excluído com sucesso!', 'class' => 'green']);
        return redirect()->route('cliente.index');
    }

    /**
     * @param ClienteEntity $cliente
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit(ClienteEntity $cliente)
    {
        return view('cliente.create', ['cliente' => $cliente]);
    }

    /**
     * @param Request $request
     * @param ClienteEntity $cliente
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(Request $request, ClienteEntity $cliente)
    {
        $this->validatorUpdate($request, $cliente)->validate();
        ClienteEntity::where('id_cliente', $cliente->id_cliente)
        ->update([
            'no_cliente' => $request->no_cliente,
            'dt_nascimento' => $request->dt_nascimento ?\DateTime::createFromFormat('d/m/Y', $request->dt_nascimento) : null,
            'no_email' => $request->no_email,
            'nu_telefone' => $request->nu_telefone,
        ]);
        $request->session()->flash('message', ['text' => 'Cliente atualizado com sucesso!', 'class' => 'green']);
        return redirect()->route('cliente.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  ClienteEntity $cliente
     * @return \Illuminate\Http\Response
     */
    public function show(ClienteEntity $cliente)
    {
        $comandaCollection = $this->comandaService->listar(['id_cliente' => $cliente->id_cliente]);
        foreach ($comandaCollection->all() as $comanda) {
            $comanda->dt_atendimento = Utils::timeElapsedString($comanda->updated_at);
        }
        return view('cliente.show', [
            'cliente' => $cliente,
            'encaixes' => $this->encaixeService->listar(['id_cliente' => $cliente->id_cliente]),
            'eventos' => $this->eventoService->listar(['id_cliente' => $cliente->id_cliente, 'dt_inicial' => now()]),
            'comandas' => $comandaCollection,
        ]);
    }
}
