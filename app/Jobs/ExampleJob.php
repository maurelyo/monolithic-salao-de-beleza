<?php

namespace App\Jobs;

use GuzzleHttp\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ExampleJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    private $strTelefone;
    private $strMensagem;

    /**
     * EnviarSMS constructor.
     * @param $strTelefone
     * @param $strMensagem
     */
    public function __construct($strTelefone, $strMensagem)
    {
        $this->strTelefone = $strTelefone;
        $this->strMensagem = $strMensagem;
    }

    /**
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    public function handle()
    {
        $client = new Client();
        $endpoint = config('sms.baseUrl') . config('sms.enviaSMSUrl');
        $client->request('POST', $endpoint, [
            'form_params'=> [
                'NumUsu' => config('sms.username'),
                'Senha' => config('sms.password'),
                'SeuNum' => config('sms.seuNum'),
                'Celular' => $this->strTelefone,
                'Mensagem' => config('app.name') . ': ' . $this->strMensagem,
            ]
        ]);
    }
}
