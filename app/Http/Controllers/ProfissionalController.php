<?php

namespace App\Http\Controllers;

use App\Profissional;
use App\Roles;
use App\Services\ProfissionalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Class ProfissionalController
 * @package App\Http\Controllers
 */
class ProfissionalController extends Controller
{
    const PAGE_SIZE = 10;

    /**
     * @var ProfissionalService
     */
    private $profissionalService;

    /**
     * Create a new controller instance.
     *
     * ProfissionalController constructor.
     * @param ProfissionalService $profissionalService
     */
    public function __construct(ProfissionalService $profissionalService)
    {
        $this->middleware('auth');
        $this->profissionalService = $profissionalService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $profissionals = DB::table('tb_profissional')
            ->select('id_profissional', 'users.name as no_profissional','users.email as no_email',
                'nu_telefone', 'dt_nascimento', 'co_cnpj', 'tb_profissional.updated_at')
            ->join('users', 'users.id', '=', 'tb_profissional.id_usuario')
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
            'roles' => Roles::all(),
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
     * @param Profissional $profissional
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Profissional $profissional, Request $request)
    {
        Profissional::where('id_profissional', $profissional->id_profissional)->update(['in_ativo' => false]);
        $request->session()->flash('message', ['text' => 'Profissional excluído com sucesso!', 'class' => 'green']);
        return redirect()->route('profissional.index');
    }
}
