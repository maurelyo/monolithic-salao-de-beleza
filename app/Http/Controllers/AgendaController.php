<?php

namespace App\Http\Controllers;

use App\Cliente as ClienteEntity;
use App\Profissional as ProfissionalEntity;
use App\Services\EncaixeService;
use App\Services\EventoService;
use App\Servico as ServicoEntity;
use DateTime;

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
