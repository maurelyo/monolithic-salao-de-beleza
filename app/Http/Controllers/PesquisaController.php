<?php

namespace App\Http\Controllers;

use App\Cliente;
use DateTime;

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
            $cliente->ultima_edicao = $this->time_elapsed_string($cliente->updated_at);
        }
        return [
            'clientes' => $clientes,
        ];
    }

    /**
     * @param $datetime
     * @param bool $full
     * @return string
     */
    private function time_elapsed_string($datetime, $full = false) {
        $now = new DateTime;
        $ago = new DateTime($datetime);
        $diff = $now->diff($ago);

        $diff->w = floor($diff->d / 7);
        $diff->d -= $diff->w * 7;

        $string = array(
            'y' => 'ano',
            'm' => 'mês',
            'w' => 'semana',
            'd' => 'dia',
            'h' => 'hora',
            'i' => 'minuto',
            's' => 'segundo',
        );
        foreach ($string as $k => &$v) {
            if ($diff->$k) {
                $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
            } else {
                unset($string[$k]);
            }
        }

        if (!$full) $string = array_slice($string, 0, 1);
        return $string ? implode(', ', $string) . ' atrás' : 'nesse instante';
    }
}
