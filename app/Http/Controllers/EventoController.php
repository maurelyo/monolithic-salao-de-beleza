<?php

namespace App\Http\Controllers;

use App\Domain\ClienteEntity;
use App\Domain\EventoEntity;
use App\Domain\ServicoEntity;
use App\Http\Services\ClienteService;
use App\Http\Services\ComandaService;
use App\Http\Services\EventoService;
use App\Http\Services\ProfissionalService;
use App\Http\Services\ServicoService;
use DateTime;
use Illuminate\Http\Request;

class EventoController extends Controller
{
    /**
     * @var EventoService
     */
    protected $eventoService;

    /**
     * @var ClienteService
     */
    protected $clienteService;

    /**
     * @var ServicoService
     */
    protected $servicoService;

    /**
     * @var ProfissionalService
     */
    protected $profissionalService;

    /**
     * @var ComandaService
     */
    protected $comandaService;

    /**
     * Create a new controller instance.
     *
     * EventoController constructor.
     * @param EventoService $eventoService
     * @param ClienteService $clienteService
     * @param ServicoService $servicoService
     * @param ProfissionalService $profissionalService
     * @param ComandaService $comandaService
     */
    public function __construct(EventoService $eventoService,
                                ClienteService $clienteService,
                                ServicoService $servicoService,
                                ProfissionalService $profissionalService,
                                ComandaService $comandaService
    ) {
        $this->middleware('auth');
        $this->eventoService = $eventoService;
        $this->clienteService = $clienteService;
        $this->servicoService = $servicoService;
        $this->profissionalService = $profissionalService;
        $this->comandaService = $comandaService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Support\Collection
     */
    public function index(Request $request)
    {
        $dtInicial = DateTime::createFromFormat('Y-m-d', substr($request->query('start'), 0, 10));
        $dtFinal = DateTime::createFromFormat('Y-m-d', substr($request->query('end'), 0, 10));
        $arrParams = [
            'dt_inicial' => $dtInicial,
            'dt_final' => $dtFinal,
        ];
        if ($request->has('idProfissional')) {
            $arrParams['id_profissional'] = $request->query('idProfissional');
        }
        return $this->eventoService->listarFullCalendar($arrParams)->get();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param null $dtAgenda
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create($dtAgenda = null)
    {
        $dtAgenda = $dtAgenda ? DateTime::createFromFormat('Y-m-d', $dtAgenda) : now();
        return view('evento.create', [
            'dt_agenda' => $dtAgenda,
            'intervaloagenda' => $this->eventoService->getIntervaloAgendaAberta(),
            'profissionals' => $this->profissionalService->listar(true)->get(),
            'clientes' => ClienteEntity::where('in_ativo', true)->orderBy('no_cliente')->get(),
            'servicos' => ServicoEntity::where('in_ativo', true)->orderBy('no_servico')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $this->eventoService->cadastrar($request->all());
        $dtAgenda = DateTime::createFromFormat('d/m/Y', $request->dt_agenda)->format('Y-m-d');
        $request->session()->flash('message', ['text' => 'Agendamento realizado com sucesso!', 'class' => 'green']);
        return redirect()->route('agenda.index', ['dt_agenda' => $dtAgenda]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  EventoEntity  $evento
     * @return \Illuminate\Http\Response
     */
    public function edit(EventoEntity $evento)
    {
        $strDtEvento = substr($evento->dt_inicial, 0, 10);
        $dtAgenda = DateTime::createFromFormat('Y-m-d', $strDtEvento);
        $cliente = $this->clienteService->recuperar($evento->id_cliente);
        $comanda = $this->comandaService->recuperarComandaAbertaCliente($cliente);
        return view('evento.create', [
            'evento' => $evento,
            'cliente' => $cliente,
            'comanda' => $comanda,
            'dt_agenda' => $dtAgenda,
            'hr_inicial' => substr($evento->dt_inicial, 11, 5),
            'hr_final' => substr($evento->dt_final, 11, 5),
            'intervaloagenda' => $this->eventoService->getIntervaloAgendaAberta(),
            'clientes' => ClienteEntity::where('in_ativo', true)->orderBy('no_cliente')->get(),
            'servicos' => ServicoEntity::where('in_ativo', true)->orderBy('no_servico')->get(),
            'profissionals' => $this->profissionalService->listar(true)->get(),
            'servico' => $this->servicoService->recuperar($evento->id_servico)
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param EventoEntity $evento
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(Request $request, EventoEntity $evento)
    {
        $this->eventoService->atualizar($evento->id_evento, $request->all());
        $request->session()->flash('message', ['text' => 'Agendamento atualizado com sucesso!', 'class' => 'green']);
        return redirect()->route('agenda.index', ['dt_agenda' => substr($evento->dt_inicial, 0, 10)]);
    }

    /**
     * Remove the specified resource from storage.
     * @param EventoEntity $evento
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(EventoEntity $evento, Request $request)
    {
        $this->eventoService->deletar($evento->id_evento);
        $request->session()->flash('message', ['text' => 'Agendamento excluído com sucesso!', 'class' => 'green']);
        return redirect()->route('agenda.index', ['dt_agenda' => substr($evento->dt_inicial, 0, 10)]);
    }
}
