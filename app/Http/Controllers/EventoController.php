<?php

namespace App\Http\Controllers;

use App\Evento;
use App\Services\EncaixeService;
use App\Services\EventoService;
use Illuminate\Http\Request;

class EventoController extends Controller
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
    public function index()
    {
        return view('agenda.index', [
            'eventos' => $this->eventoService->listar(),
//            'encaixes' => $this->encaixeService->listar(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Evento  $evento
     * @return \Illuminate\Http\Response
     */
    public function show(Evento $evento)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Evento  $evento
     * @return \Illuminate\Http\Response
     */
    public function edit(Evento $evento)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Evento  $evento
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Evento $evento)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Evento  $evento
     * @return \Illuminate\Http\Response
     */
    public function destroy(Evento $evento)
    {
        //
    }
}
