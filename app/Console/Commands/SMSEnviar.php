<?php

namespace App\Console\Commands;

use GuzzleHttp\Client;
use Illuminate\Console\Command;

class SMSEnviar extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:enviar';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Enviar SMS para clientes';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        echo 'Juntos e shallow now';
//        $this->dispararSMS();
    }

    /**
     * @param $strTelefone
     * @param $strMensagem
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    private function dispararSMS($strTelefone, $strMensagem)
    {
        $client = new Client();
        $endpoint = config('sms.baseUrl') . config('sms.enviaSMSUrl');
        $client->request('POST', $endpoint, [
            'form_params'=> [
                'NumUsu' => config('sms.username'),
                'Senha' => config('sms.password'),
                'SeuNum' => $strTelefone,
                'Celular' => $strTelefone,
                'Mensagem' => config('app.name') . ': ' . $strMensagem,
            ]
        ]);
    }
}
