<?php

namespace App\Http\Controllers;

use App\Domain\PerfilEntity;
use App\Domain\ProfissionalEntity;
use App\Http\Services\ComandaService;
use App\Http\Services\EventoService;
use App\Http\Services\ProfissionalService;
use App\Http\Services\RetiradaService;
use App\Traits\Caixa as CaixaTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Class ProfissionalController
 * @package App\Http\Controllers
 */
class ProfissionalController extends Controller
{
    use CaixaTrait;

    const PAGE_SIZE = 10;

    /**
     * @var ProfissionalService
     */
    private $profissionalService;

    /**
     * @var EventoService
     */
    private $eventoService;

    /**
     * @var ComandaService
     */
    private $comandaService;

    /**
     * @var RetiradaService
     */
    private $retiradaService;

    /**
     * Create a new controller instance.
     *
     * ProfissionalController constructor.
     * @param ProfissionalService $profissionalService
     * @param EventoService $eventoService
     * @param ComandaService $comandaService
     * @param RetiradaService $retiradaService
     */
    public function __construct(ProfissionalService $profissionalService,
                                EventoService $eventoService,
                                ComandaService $comandaService,
                                RetiradaService $retiradaService
    ) {
        $this->middleware('auth');
        $this->profissionalService = $profissionalService;
        $this->eventoService = $eventoService;
        $this->comandaService = $comandaService;
        $this->retiradaService = $retiradaService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $profissionals = DB::table('tb_profissional')
            ->select('id_profissional', 'tb_usuario.name as no_profissional','tb_usuario.email as no_email',
                'nu_telefone', 'dt_nascimento', 'co_cnpj', 'tb_profissional.updated_at')
            ->join('tb_usuario', 'tb_usuario.id', '=', 'tb_profissional.id_usuario')
            ->where('in_ativo', true)
            ->orderBy('name')
            ->paginate(self::PAGE_SIZE);
        return view('profissional.index', ['profissionals' => $profissionals]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('profissional.create', [
            'roles' => PerfilEntity::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return mixed
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $this->profissionalService->cadastrar($request->all());
        $request->session()->flash('message', ['text' => 'Profissional cadastrado com sucesso!', 'class' => 'green']);
        return redirect()->route('profissional.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param ProfissionalEntity $profissional
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(ProfissionalEntity $profissional, Request $request)
    {
        ProfissionalEntity::where('id_profissional', $profissional->id_profissional)->update(['in_ativo' => false]);
        $request->session()->flash('message', ['text' => 'Profissional excluído com sucesso!', 'class' => 'green']);
        return redirect()->route('profissional.index');
    }

    /**
     * Display the specified resource.
     *
     * @param ProfissionalEntity $profissional
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     * @throws \Exception
     */
    public function show(ProfissionalEntity $profissional)
    {
        $dtInicial = CaixaTrait::getDataInicioFaturamento();
        $dtFinal = CaixaTrait::getDataFechamentoFaturamento();
        $dtFinalSemana = now();
        $dtFinalSemana->add(new \DateInterval('P7D'));

        $eventoCollection = $this->eventoService->listar(['id_profissional' => $profissional->id_profissional, 'dt_inicial' => now()])->get();
        return view('profissional.show', [
            'profissional' => $profissional,
            'eventos' => $eventoCollection->slice(0, 9),
            'totalServico' => $this->comandaService->getTotalProfissional($profissional, $dtInicial, $dtFinal),
            'totalRetirada' => $this->retiradaService->getTotalProfissional($profissional, $dtInicial, $dtFinal),
            'dtInicial' => $dtInicial,
            'dtFinal' => $dtFinal,
        ]);
    }
}
