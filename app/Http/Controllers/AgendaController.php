<?php

namespace App\Http\Controllers;

use App\Profissional as ProfissionalEntity;
use App\Services\EncaixeService;
use App\Services\EventoService;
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
     * @return \Illuminate\Http\Response
     */
    public function index($dtAgenda = null)
    {
        $dtAgenda = $dtAgenda ?? now()->format('Y-m-d');
        return view('agenda.index', [
            'dt_agenda' => $dtAgenda,
            'eventos' => $this->eventoService->listar(),
            'encaixes' => $this->encaixeService->listar(['dt_encaixe' => DateTime::createFromFormat('Y-m-d', $dtAgenda)]),
            'profissionals' => ProfissionalEntity::where('in_ativo', true)->get(),
        ]);
    }
}
