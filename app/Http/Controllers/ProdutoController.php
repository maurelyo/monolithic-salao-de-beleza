<?php

namespace App\Http\Controllers;

use App\Produto;
use App\Validator\BusinessValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Class ProdutoController
 * @package App\Http\Controllers
 */
class ProdutoController extends Controller
{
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
            'co_produto' => ['string', 'max:20', 'unique:tb_produto', 'nullable'],
            'no_produto' => ['required', 'string', 'max:200', 'unique:tb_produto'],
            'vl_custo' => ['numeric', 'nullable'],
            'vl_venda' => ['required', 'numeric'],
            'vl_venda_cartao' => ['required', 'numeric'],
            'nu_desconto_promocional' => ['integer', 'nullable'],
            'ds_observacao' => ['string', 'max:500', 'nullable'],
        ]);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $produtos = Produto::where('in_ativo', true)->get();
        return view('produto.index', ['produtos' => $produtos]);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('produto.create');
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Support\Renderable
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $this->validator($request->all())->validate();
        Produto::create([
            'co_produto' => $request->co_produto,
            'no_produto' => $request->no_produto,
            'vl_custo' => $request->vl_custo ??  (float) substr_replace($request->vl_custo, '.', -2, 0),
            'vl_venda' => (float) substr_replace($request->vl_venda, '.', -2, 0),
            'vl_venda_cartao' => (float) substr_replace($request->vl_venda_cartao, '.', -2, 0),
            'nu_desconto_promocional' => $request->nu_desconto_promocional,
            'ds_observacao' => $request->ds_observacao,
        ]);
        return redirect()->route('produto.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Produto $produto
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Produto $produto)
    {
        Produto::where('id_produto', $produto->id_produto)->update(['in_ativo' => false]);
        return redirect()->route('produto.index');
    }
}
