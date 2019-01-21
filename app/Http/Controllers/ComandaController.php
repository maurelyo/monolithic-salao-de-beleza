<?php

namespace App\Http\Controllers;

use App\Cliente;
use App\Comanda;
use App\ComandaProduto;
use App\ComandaServico;
use App\Produto;
use App\Profissional;
use App\Servico;
use App\Traits\Caixa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ComandaController extends Controller
{
    use Caixa;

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
     * @param  array $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'id_cliente_cadastrado' => ['required_if:no_cliente,' . null, 'uuid', 'nullable'],
            'no_cliente' => ['required_if:id_cliente_cadastrado,' . null, 'nullable', 'string', 'max:200', 'unique:tb_cliente'],
            'dt_nascimento' => ['required_if:id_cliente_cadastrado,' . null, 'date', 'nullable'],
            'no_email' => ['required_if:id_cliente_cadastrado,' . null, 'email', 'min:5', 'max:150', 'nullable'],
            'nu_telefone' => ['required_if:id_cliente_cadastrado,' . null, 'string', 'min:15', 'max:15', 'nullable']
        ]);
    }

    /**
     * Display a listing of the resource.
     *
     * @param array $arrParams
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index($arrParams = array())
    {
        $comandas = DB::table('tb_comanda')
            ->select(
                'tb_comanda.id_comanda'
                , 'tb_cliente.no_cliente'
                , 'tb_servico.no_servico'
                , 'users.name as no_profissional'
                , 'tb_produto.no_produto'
                , 'tb_comanda.created_at'
                , 'tb_comanda.in_pago'
                , 'tb_comanda.vl_total'
            )
            ->leftJoin('tb_cliente', 'tb_comanda.id_cliente', '=', 'tb_cliente.id_cliente')
            ->leftJoin('tb_comanda_servico', 'tb_comanda.id_comanda', '=', 'tb_comanda_servico.id_comanda')
            ->leftJoin('tb_servico', 'tb_comanda_servico.id_servico', '=', 'tb_servico.id_servico')
            ->leftJoin('tb_profissional', 'tb_comanda_servico.id_profissional', '=', 'tb_profissional.id_profissional')
            ->leftJoin('users', 'tb_profissional.id_usuario', '=', 'users.id')
            ->leftJoin('tb_comanda_produto', 'tb_comanda.id_comanda', '=', 'tb_comanda_produto.id_comanda')
            ->leftJoin('tb_produto', 'tb_comanda_produto.id_produto', '=', 'tb_produto.id_produto')
            ->where([
                ['tb_comanda.in_ativo', '=', true],
            ])->orderBy('tb_comanda.created_at', 'DESC')->get();
        return view('comanda.index', array_merge(['comandas' => $comandas], $arrParams));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if ($this->isCaixaAberto()) {
            return view('comanda.create', $this->getSelectCliente());
        } else {
            return redirect()->route('caixa.create');
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function store(Request $request)
    {
        $this->validator($request->all())->validate();
        if (isset($request->id_cliente_cadastrado) && !empty($request->id_cliente_cadastrado)) {
            $cliente = Cliente::find($request->id_cliente_cadastrado);
        } else {
            $clienteController = new ClienteController();
            $cliente = $clienteController->cadastrarCliente($request);
        }
        $comanda = Comanda::create([
            'id_caixa' => $this->getIdCaixaAberto(),
            'id_cliente' => $cliente->id_cliente,
            'in_pago' => false,
            'id_usuario' => Auth::user()->getAuthIdentifier(),
        ]);
        return redirect()->route('comanda_servico.edit', $comanda);
    }

    /**
     * @return array
     */
    public function getSelectCliente()
    {
        $collection = Cliente::select('id_cliente', 'no_cliente', 'nu_telefone')->where('in_ativo', true)->orderBy('no_cliente')->get();
        return ['clientes' => $collection];
    }


    /**
     * Show the form for editing the specified resource.
     * @param Request $request
     * @param Comanda $comanda
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit(Request $request, Comanda $comanda)
    {
        $comandaServicos = ComandaServico::select('id_comanda_servico', 'no_servico', 'users.name as no_profissional', 'nu_quantidade')
            ->join('tb_servico', 'tb_servico.id_servico', '=', 'tb_comanda_servico.id_servico')
            ->join('tb_profissional', 'tb_profissional.id_profissional', '=', 'tb_comanda_servico.id_profissional')
            ->join('users', 'tb_profissional.id_usuario', '=', 'users.id')
            ->where('tb_comanda_servico.id_comanda', '=', $comanda->id_comanda)
            ->orderBy('tb_comanda_servico.created_at', 'DESC')->get();
        $comandaProdutos = ComandaProduto::select('id_comanda_produto', 'no_produto', 'nu_quantidade')
            ->join('tb_produto', 'tb_produto.id_produto', '=', 'tb_comanda_produto.id_produto')
            ->where('tb_comanda_produto.id_comanda', '=', $comanda->id_comanda)
            ->orderBy('tb_comanda_produto.created_at', 'DESC')->get();

        return view('comanda.create', array_merge([
            'active' => $request->tab_active,
            'comanda' => $comanda,
            'servicos' => Servico::where('in_ativo', true)->orderBy('no_servico')->get(),
            'produtos' => Produto::where('in_ativo', true)->orderBy('no_produto')->get(),
            'profissionals' => Profissional::where('in_ativo', true)->get(),
            'comandaServicos' => $comandaServicos,
            'comandaProdutos' => $comandaProdutos
        ], $this->getSelectCliente()));
    }
}
