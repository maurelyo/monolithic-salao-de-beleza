<?php

namespace App\Http\Controllers;

use App\Cliente;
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
        $clientes = Cliente::where('in_ativo', true)
            ->where('no_cliente', 'ilike', '%' . $value . '%')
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
