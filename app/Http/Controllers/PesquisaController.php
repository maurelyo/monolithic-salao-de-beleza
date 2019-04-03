<?php

namespace App\Http\Controllers;

use App\Cliente as ClienteEntity;
use App\Utils\Utils;

/**
 * Class PesquisaController
 * @package App\Http\Controllers
 */
class PesquisaController extends Controller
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
     * @param $value
     * @return mixed
     */
    public function index($value)
    {
        $clientes = ClienteEntity::where('in_ativo', true)
            ->whereRaw('unaccent(no_cliente) ilike unaccent(\'%' . $value . '%\')')
            ->orWhere('nu_telefone', 'ilike', '%' . $value . '%')
            ->orWhere('no_email', 'ilike', '%' . $value . '%')
            ->orWhere('dt_nascimento', 'ilike', '%' . $value . '%')
            ->take(3)
            ->get();
        foreach ($clientes as $cliente) {
            $cliente->ultima_edicao = Utils::timeElapsedString($cliente->updated_at);
        }
        return [
            'clientes' => $clientes,
        ];
    }
}
