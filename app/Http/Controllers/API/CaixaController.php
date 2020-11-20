<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Domain\CaixaEntity;
use App\Http\Services\CaixaService;
use App\Http\Services\ComandaService;
use App\Http\Services\RetiradaService;
use App\Traits\Caixa as CaixaTrait;


class CaixaController extends Controller
{
    use CaixaTrait;

    /**
     * @var CaixaService
     */
    protected $caixaService;

    /**
     * @var ComandaService
     */
    protected $comandaService;

    /**
     * @var RetiradaService
     */
    protected $retiradaService;

    /**
     * Create a new controller instance.
     *
     * CaixaController constructor.
     * @param CaixaService $service
     * @param ComandaService $comandaService
     * @param RetiradaService $retiradaService
     */
    public function __construct(CaixaService $service, ComandaService $comandaService, RetiradaService $retiradaService)
    {
        $this->caixaService = $service;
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
        return response(['caixas' => $this->caixaService->listarCaixaAntigo()->paginate(self::PAGE_SIZE)]);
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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
