<?php

namespace App\Console\Commands;

use App\Http\Services\EventoService;
use GuzzleHttp\Client;
use Illuminate\Console\Command;

class SMSAgendar extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:agendar';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Enviar SMS para clientes';

    /**
     * @var EventoService
     */
    private $eventoService;

    /**
     * @var integer
     */
    private $idCampanha;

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
     * @param EventoService $eventoService
     * @throws \Exception
     */
    public function handle(EventoService $eventoService)
    {
        $this->eventoService = $eventoService;
        $this->criarCampanha();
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

    /**
     * @throws \Exception
     */
    private function adicionarMembros()
    {
        $dtAgendaInicial = new \DateTime();
        $dtAgendaFinal = clone $dtAgendaInicial;
        $dtAgendaFinal->add(new \DateInterval('P2D'));
        $clientesCollection = $this->eventoService->listarClienteParaNotificar($dtAgendaInicial, $dtAgendaFinal);

    }

    /**
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    private function criarCampanha(): void
    {
        $client = new Client();
        $endpoint = config('sms.urlBaseChatbot') . config('sms.urlCriarCampanha');

        $dtCampanhaInicial = new \DateTime();
        $dtCampanhaInicial->setTime(10, 0);
        $dtCampanhaFinal = clone $dtCampanhaInicial;
        $dtCampanhaFinal->add(new \DateInterval('PT1H'));

        $response = $client->request('POST', $endpoint, [
            'form_params'=> [
                'NumUsu' => config('sms.username'),
                'Senha' => config('sms.password'),
                'Template' => config('sms.idTemplateConfirmacaoAgenda'),
                'Referencia' => '',
                'DataInicio' => $dtCampanhaInicial->format('Y-m-d H:i:s'),
                'DataTermino' => $dtCampanhaFinal->format('Y-m-d H:i:s'),
            ]
        ]);
//        var_dump($response->getBody());
//        die;
    }
}
