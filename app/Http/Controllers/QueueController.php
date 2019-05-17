<?php

namespace App\Http\Controllers;

use App\Domain\QueueSMSEntity;
use App\Utils\TWWLibrary;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    /**
     * @var TWWLibrary
     */
    protected $api;

    /**
     * QueueController constructor.
     * @param TWWLibrary $api
     */
    public function __construct(TWWLibrary $api)
    {
        $this->api = $api;

        /** __TWW_NUMUSU__ - Login ( ID ), 10 alphanumeric characters long.
         * @var String __TWW_NUMUSU__
         */
        define("__TWW_NUMUSU__", config('sms.username'));

        /** __TWW_SENHA__ - ( Password ) – 18 alphanumeric characters long
         * @var String __TWW_SENHA__
         */
        define("__TWW_SENHA__", config('sms.password'));

        /** __TWW_URL__ - (Optional parameter) Webservice URL
         * @var String __TWW_URL__ Default is https://webservices.twwwireless.com.br/reluzcap/
         */

        define("__TWW_URL__",  "https://webservices.twwwireless.com.br/reluzcap/");

        /** __TWW_SOAP_ACTION__ - (Optional parameter)  SOAP 1.1 ACTION URI
         * @var String __TWW_SOAP_ACTION__ Default is https://www.twwwireless.com.br/reluzcap/wsreluzcap/
         */

        define("__TWW_SOAP_ACTION__", "https://www.twwwireless.com.br/reluzcap/wsreluzcap/");

//        header('Content-Type: text/html; charset=utf-8');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
//        $result = $this->api->EnviaSMS('5561984940134', 'BibiNails: Ola :)');
//        echo $result;
//        var_dump($this->api->StatusSMS('5561983404655'));
//        var_dump($this->api->StatusSMS('5561984940134'));
//        var_dump($this->api->StatusSMSNaoLido());
//        var_dump($this->api->VerCredito());
//        var_dump($this->api->VerValidade());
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
