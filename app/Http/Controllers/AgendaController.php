<?php

namespace App\Http\Controllers;

use App\Domain\ClienteEntity;
use App\Domain\ProfissionalEntity;
use App\Domain\ServicoEntity;
use App\Http\Services\EncaixeService;
use App\Http\Services\EventoService;
use DateTime;

/**
 * Class AgendaController
 * @package App\Http\Controllers
 */
class AgendaController extends Controller
{
    /**
     * @var EventoService
     */
    protected $eventoService;

    /**
     * @var EncaixeService
     */
    protected $encaixeService;

    /**
     * Create a new controller instance.
     *
     * EventoController constructor.
     * @param EventoService $eventoService
     * @param EncaixeService $encaixeService
     */
    public function __construct(EventoService $eventoService, EncaixeService $encaixeService)
    {
        $this->middleware('auth');
        $this->eventoService = $eventoService;
        $this->encaixeService = $encaixeService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param null $dtAgenda
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index($dtAgenda = null)
    {
        $dtAgenda = $dtAgenda ?? now()->format('Y-m-d');
        return view('agenda.index', [
            'dt_agenda' => $dtAgenda,
            'eventos' => $this->eventoService->listar(),
            'encaixes' => $this->encaixeService->listar(['dt_encaixe' => DateTime::createFromFormat('Y-m-d', $dtAgenda)]),
            'profissionals' => ProfissionalEntity::where('in_ativo', true)->get(),
            'clientes' => ClienteEntity::where('in_ativo', true)->orderBy('no_cliente')->get(),
            'servicos' => ServicoEntity::where('in_ativo', true)->orderBy('no_servico')->get(),
            'intervaloagenda' => $this->eventoService->getIntervaloAgendaAberta(),
        ]);
    }
}
