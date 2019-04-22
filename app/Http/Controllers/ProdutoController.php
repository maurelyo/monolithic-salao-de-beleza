<?php

namespace App\Http\Controllers;

use App\Domain\ProdutoEntity;
use App\Utils\Utils;
use App\Validator\BusinessValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * Class ProdutoController
 * @package App\Http\Controllers
 */
class ProdutoController extends Controller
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
            'co_produto' => ['string', 'max:20', 'unique:tb_produto', 'nullable'],
            'no_produto' => ['required', 'string', 'max:200', 'unique:tb_produto'],
            'vl_custo' => ['nullable', 'string'],
            'vl_venda' => ['required', 'string'],
            'vl_venda_cartao' => ['required', 'string'],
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
        $produtos = ProdutoEntity::where('in_ativo', true)->orderBy('no_produto')->paginate(self::PAGE_SIZE);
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
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $this->validator($request->all())->validate();
        ProdutoEntity::create([
            'co_produto' => $request->co_produto,
            'no_produto' => $request->no_produto,
            'vl_custo' => $request->vl_custo ? Utils::replaceVirgulaPonto($request->vl_custo) : $request->vl_custo,
            'vl_venda' => Utils::replaceVirgulaPonto($request->vl_venda),
            'vl_venda_cartao' => Utils::replaceVirgulaPonto($request->vl_venda_cartao),
            'nu_desconto_promocional' => $request->nu_desconto_promocional,
            'ds_observacao' => $request->ds_observacao,
        ]);
        $request->session()->flash('message', ['text' => 'Produto cadastrado com sucesso!', 'class' => 'green']);
        return redirect()->route('produto.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param ProdutoEntity $produto
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(ProdutoEntity $produto, Request $request)
    {
        ProdutoEntity::where('id_produto', $produto->id_produto)->update(['in_ativo' => false]);
        $request->session()->flash('message', ['text' => 'Produto excluído com sucesso!', 'class' => 'green']);
        return redirect()->route('produto.index');
    }

    /**
     * @param ProdutoEntity $produto
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit(ProdutoEntity $produto)
    {
        return view('produto.create', ['produto' => $produto]);
    }

    /**
     * @param Request $request
     * @param ProdutoEntity $produto
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, ProdutoEntity $produto)
    {
        $this->validatorUpdate($request, $produto)->validate();
        ProdutoEntity::where('id_produto', $produto->id_produto)
            ->update([
                'co_produto' => $request->co_produto,
                'no_produto' => $request->no_produto,
                'vl_custo' => $request->vl_custo ? Utils::replaceVirgulaPonto($request->vl_custo) : $request->vl_custo,
                'vl_venda' => Utils::replaceVirgulaPonto($request->vl_venda),
                'vl_venda_cartao' => Utils::replaceVirgulaPonto($request->vl_venda_cartao),
                'nu_desconto_promocional' => $request->nu_desconto_promocional,
                'ds_observacao' => $request->ds_observacao,
            ]);
        $request->session()->flash('message', ['text' => 'Produto atualizado com sucesso!', 'class' => 'green']);
        return redirect()->route('produto.index');
    }

    /**
     * @param Request $request
     * @param ProdutoEntity $produto
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validatorUpdate(Request $request, ProdutoEntity $produto)
    {
        return Validator::make($request->all(), [
            'co_produto' => [
                Rule::unique('tb_produto')->ignore($produto->id_produto, 'id_produto'),
                'string', 'max:20', 'nullable'

            ],
            'no_produto' => [
                Rule::unique('tb_produto')->ignore($produto->id_produto, 'id_produto'),
                'required', 'string', 'max:200'
            ],
            'vl_custo' => ['nullable', 'string'],
            'vl_venda' => ['required', 'string'],
            'vl_venda_cartao' => ['required', 'string'],
            'nu_desconto_promocional' => ['integer', 'nullable'],
            'ds_observacao' => ['string', 'max:500', 'nullable'],
        ]);
    }
}
