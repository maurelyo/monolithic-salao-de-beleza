<?php

namespace App\Http\Controllers;

use App\Domain\ClienteEntity;
use App\Http\Services\ClienteService;
use App\Utils\Utils;

/**
 * Class PesquisaController
 * @package App\Http\Controllers
 */
class PesquisaController extends Controller
{
    /**
     * @var ClienteService
     */
    protected $clienteService;

    /**
     * PesquisaController constructor.
     * @param ClienteService $clienteService
     */
    public function __construct(ClienteService $clienteService)
    {
        $this->middleware('auth');
        $this->clienteService = $clienteService;
    }

    /**
     * @param $value
     * @return array
     * @throws \Exception
     */
    public function index($value)
    {
        $clientes = $this->clienteService->pesquisar($value)->get();
        foreach ($clientes as $cliente) {
            $cliente->ultima_edicao = Utils::timeElapsedString($cliente->updated_at);
        }
        return [
            'clientes' => $clientes,
        ];
    }
}
