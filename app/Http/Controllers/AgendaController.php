<?php

namespace App\Http\Controllers;

use App\Domain\ClienteEntity;
use App\Domain\ServicoEntity;
use App\Http\Services\EncaixeService;
use App\Http\Services\EventoService;
use App\Http\Services\ProfissionalService;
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
     * @var ProfissionalService
     */
    protected $profissionalService;

    /**
     * Create a new controller instance.
     *
     * EventoController constructor.
     * @param EventoService $eventoService
     * @param EncaixeService $encaixeService
     * @param ProfissionalService $profissionalService
     */
    public function __construct(EventoService $eventoService,
                                EncaixeService $encaixeService,
                                ProfissionalService $profissionalService
    ) {
        $this->middleware('auth');
        $this->eventoService = $eventoService;
        $this->encaixeService = $encaixeService;
        $this->profissionalService = $profissionalService;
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
            'profissionals' => $this->profissionalService->listar(true)->get(),
            'clientes' => ClienteEntity::where('in_ativo', true)->orderBy('no_cliente')->get(),
            'servicos' => ServicoEntity::where('in_ativo', true)->orderBy('no_servico')->get(),
            'intervaloagenda' => $this->eventoService->getIntervaloAgendaAberta(),
        ]);
    }
}
