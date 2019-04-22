<?php

namespace App\Http\Controllers;

use App\Domain\ComandaEntity;
use App\Domain\ComandaPagamentoEntity;
use App\Utils\Utils;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ComandaPagamentoController extends Controller
{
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
            'id_tipo_pagamento' => ['required', 'uuid'],
            'vl_pagamento' => ['required', 'string'],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @param ComandaEntity $comanda
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, ComandaEntity $comanda)
    {
        $this->validator($request->all())->validate();
        ComandaPagamentoEntity::create([
            'id_comanda' => $comanda->id_comanda,
            'id_tipo_pagamento' => $request->id_tipo_pagamento,
            'vl_pagamento' => Utils::replaceVirgulaPonto($request->vl_pagamento),
            'id_usuario' => Auth::user()->getAuthIdentifier(),
        ]);
        $request->session()->flash('message', ['text' => 'Pagamento adicionado com sucesso!', 'class' => 'green']);
        return redirect()->route('comanda.edit', [$comanda, 'tab_active' => 'tab-pagamento']);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param ComandaEntity $comanda
     * @param ComandaPagamentoEntity $comandaPagamento
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(ComandaEntity $comanda, ComandaPagamentoEntity $comandaPagamento, Request $request)
    {
        ComandaPagamentoEntity::where('id_comanda_pagamento', $comandaPagamento->id_comanda_pagamento)->delete();
        $request->session()->flash('message', ['text' => 'Pagamento removido com sucesso!', 'class' => 'green']);
        return redirect()->route('comanda.edit', [$comanda, 'tab_active' => 'tab-pagamento']);
    }
}
