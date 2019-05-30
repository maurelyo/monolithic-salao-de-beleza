<?php

namespace App\Http\Controllers;

use App\Domain\QueueSMSEntity;
use App\Jobs\EnviarSMS;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    /**
     * QueueController constructor.
     */
    public function __construct()
    {
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        EnviarSMS::dispatch('5561984940134', 'Teste de rotina Laravel')->onQueue('sms');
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
     * @param  \App\Domain\QueueSMSEntity  $queueSMSEntity
     * @return \Illuminate\Http\Response
     */
    public function show(QueueSMSEntity $queueSMSEntity)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Domain\QueueSMSEntity  $queueSMSEntity
     * @return \Illuminate\Http\Response
     */
    public function edit(QueueSMSEntity $queueSMSEntity)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Domain\QueueSMSEntity  $queueSMSEntity
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, QueueSMSEntity $queueSMSEntity)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Domain\QueueSMSEntity  $queueSMSEntity
     * @return \Illuminate\Http\Response
     */
    public function destroy(QueueSMSEntity $queueSMSEntity)
    {
        //
    }
}
