<?php

namespace App\Http\Services;

use App\Domain\EncaixeEntity;
use App\Domain\EventoEntity;
use App\Domain\EventoRepository;
use App\Traits\UsuarioLogado as UsuarioLogadoTrait;
use DateTime;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Class EventoService
 * @package App\Http\Services
 */
class EventoService
{
    use UsuarioLogadoTrait;

    /**
     * @var ClienteService
     */
    protected $clienteService;

    /**
     * @var ProfissionalService
     */
    protected $profissionalService;

    /**
     * @var ServicoService
     */
    protected $servicoService;

    /**
     * @var EncaixeService
     */
    protected $encaixeService;

    /**
     * @var EventoRepository
     */
    protected $repository;

    /**
     * @var HistoricoEventoService
     */
    protected $historicoEventoService;

    /**
     * EventoService constructor.
     * @param ClienteService $clienteService
     * @param ProfissionalService $profissionalService
     * @param ServicoService $servicoService
     * @param EncaixeService $encaixeService
     * @param EventoRepository $eventoRepository
     * @param HistoricoEventoService $historicoEventoService
     */
    public function __construct(
        ClienteService $clienteService,
        ProfissionalService $profissionalService,
        ServicoService $servicoService,
        EncaixeService $encaixeService,
        EventoRepository $eventoRepository,
        HistoricoEventoService $historicoEventoService
    )
    {
        $this->clienteService = $clienteService;
        $this->profissionalService = $profissionalService;
        $this->servicoService = $servicoService;
        $this->encaixeService = $encaixeService;
        $this->repository = $eventoRepository;
        $this->historicoEventoService = $historicoEventoService;
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param array $data
     * @return array
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'id_profissional'   =>  ['required', 'string', 'min:36', 'max:36'],
            'id_servico'        =>  ['required', 'string', 'min:36', 'max:36'],
            'dt_agenda'         =>  ['required', 'string', 'min:10', 'max:10'],
            'hr_inicial'        =>  ['required', 'string', 'min:5', 'max:5'],
            'hr_final'          =>  ['required', 'string', 'min:5', 'max:5'],
            'id_encaixe'        =>  ['nullable', 'string', 'min:36', 'max:36'],
        ])->validate();
    }

    /**
     * Validator para alterações (nenhum campo obrigatório)
     * podendo alterar apenas um ou mais atributos
     *
     * @param array $data
     * @return array
     */
    protected function validatorUpdate(array $data)
    {
        return Validator::make($data, [
            'id_profissional'   =>  ['nullable', 'string', 'min:36', 'max:36'],
            'id_servico'        =>  ['nullable', 'string', 'min:36', 'max:36'],
            'dt_agenda'         =>  ['required_without:hr_inicial|hr_final', 'string', 'min:10', 'max:10'],
            'hr_inicial'        =>  ['nullable', 'string', 'min:5', 'max:5'],
            'hr_final'          =>  ['nullable', 'string', 'min:5', 'max:5'],
            'in_confirmado'     =>  ['nullable', 'string', 'max:2']
        ])->validate();
    }

    /**
     * @param array $arrParams[id_cliente, id_profissional, id_servico, dt_inicial, dt_final]
     * @return \Illuminate\Database\Query\Builder
     */
    public function listar(array $arrParams = array())
    {
        return $this->repository->listar($arrParams);
    }

    /**
     * @param array $arrParams
     * @return EventoEntity
     * @throws ValidationException
     */
    public function cadastrar(array $arrParams = array()): EventoEntity
    {
        $this->validator($arrParams);
        $objEncaixe = null;
        if (isset($arrParams['id_encaixe']) && !empty($arrParams['id_encaixe'])) {
            $objEncaixe = $this->encaixeService->recuperar($arrParams['id_encaixe']);
            $arrParams['id_cliente_cadastrado'] = $objEncaixe->id_cliente;
            $arrParams['id_servico'] = $objEncaixe->id_servico;
        }

        $objCliente = $this->clienteService->cadastrarOuRecuperar($arrParams);
        $objProfissional = $this->profissionalService->recuperar($arrParams['id_profissional']);
        $objServico = $this->servicoService->recuperar($arrParams['id_servico']);
        $objEvento = EventoEntity::create([
            'id_cliente' => $objCliente->id_cliente,
            'id_profissional' => $objProfissional->id_profissional,
            'id_servico' => $objServico->id_servico,
            'dt_inicial' => DateTime::createFromFormat('d/m/YH:i', $arrParams['dt_agenda'] . $arrParams['hr_inicial']),
            'dt_final' => DateTime::createFromFormat('d/m/YH:i', $arrParams['dt_agenda'] . $arrParams['hr_final']),
            'in_ativo' => true,
            'id_usuario' => Auth::user()->getAuthIdentifier(),
        ]);

        if ($objEncaixe instanceof EncaixeEntity) {
            $this->encaixeService->deletar($objEncaixe);
        }

        $this->cadastrarHistoricoEvento($objEvento);
        return $objEvento;
    }

    /**
     * @return array
     */
    public function getIntervaloAgendaAberta(): array
    {
        return [
            "08:00", "08:30", "09:00", "09:30", "10:00", "10:30", "11:00", "11:30", "12:00", "12:30", "13:00", "13:30",
            "14:00", "14:30", "15:00", "15:30", "16:00", "16:30", "17:00", "17:30", "18:00", "18:30", "19:00", "19:30",
            "20:00", "20:30", "21:00",
        ];
    }

    /**
     * @param array $arrParams[dt_inicial, dt_final, id_profissional]
     * @return \Illuminate\Database\Query\Builder
     */
    public function listarFullCalendar(array $arrParams = array())
    {
        return $this->repository->listarFullCalendar($arrParams);
    }

    /**
     * Altera o status para inativo
     * @param string $id
     * @return mixed
     */
    public function deletar(string $id)
    {
        $objEvento = EventoEntity::find($id);
        $objEvento->in_ativo = false;
        $objEvento->id_usuario = Auth::user()->getAuthIdentifier();
        $objEvento->save();

        $this->cadastrarHistoricoEvento($objEvento);
        return $objEvento;
    }

    /**
     * @param string $id
     * @param array $arrParams
     * @return EventoEntity
     * @throws ValidationException
     */
    public function atualizar(string $id, array $arrParams = array()): EventoEntity
    {
        $this->validatorUpdate($arrParams);

        $objEvento = EventoEntity::find($id);
        $arrAlteracao = $this->popular($objEvento, $arrParams);
        $objEvento->update($arrAlteracao);

        $this->cadastrarHistoricoEvento($objEvento);

        return $objEvento;
    }

    /**
     * @param EventoEntity $objEvento
     * @param array $arrParams
     * @return array
     * @throws ValidationException
     */
    private function popular(EventoEntity $objEvento, array $arrParams = array()): array
    {
        $arrAlteracao['id_usuario'] = Auth::user()->getAuthIdentifier();
        if (isset($arrParams['no_cliente']) && !empty($arrParams['no_cliente']) ||
            isset($arrParams['id_cliente_cadastrado']) && !empty($arrParams['id_cliente_cadastrado'])) {
            $objCliente = $this->clienteService->cadastrarOuRecuperar($arrParams);
            $arrAlteracao['id_cliente'] = $objCliente->id_cliente;
        }
        if (isset($arrParams['id_profissional']) && !empty($arrParams['id_profissional'])) {
            $objProfissional = $this->profissionalService->recuperar($arrParams['id_profissional']);
            $arrAlteracao['id_profissional'] = $objProfissional->id_profissional;
        }
        if (isset($arrParams['id_servico']) && !empty($arrParams['id_servico'])) {
            $objServico = $this->servicoService->recuperar($arrParams['id_servico']);
            $arrAlteracao['id_servico'] = $objServico->id_servico;
        }
        if (isset($arrParams['hr_inicial']) && !empty($arrParams['hr_inicial'])) {
            $arrAlteracao['dt_inicial'] = DateTime::createFromFormat('d/m/YH:i', $arrParams['dt_agenda'] . $arrParams['hr_inicial']);
        }
        if (isset($arrParams['hr_final']) && !empty($arrParams['hr_final'])) {
            $arrAlteracao['dt_final'] = DateTime::createFromFormat('d/m/YH:i', $arrParams['dt_agenda'] . $arrParams['hr_final']);
        }
        $this->popularConfirmacao($objEvento, $arrParams);
        return $arrAlteracao;
    }

    /**
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return Collection
     */
    public function listarClienteParaNotificar(DateTime $dtInicial, DateTime $dtFinal): Collection
    {
        $eventos = $this->repository->listarClienteParaNotificar(['dt_inicial' => $dtInicial, 'dt_final' => $dtFinal])
            ->get();
        foreach ($eventos as $index => $evento) {
            if (empty($evento->cliente) ||
                empty($evento->dia)     ||
                empty($evento->hora)    ||
                strlen($evento->telefone) < 13
            ) {
                $eventos->pull($index);
            }
        }
        return $eventos;
    }

    /**
     * Atualiza a resposta dos clientes recebida por SMS
     *
     * @param string $strNuTelefoneCliente
     * @param DateTime $dtEvento
     * @param bool $booConfirmado
     */
    public function atualizarConfirmacao(string $strNuTelefoneCliente, DateTime $dtEvento, bool $booConfirmado)
    {
        $eventos = $this->repository->listarPorTelefoneCliente($strNuTelefoneCliente, $dtEvento)->get();
        foreach ($eventos as $index => $evento) {
            $objEvento = EventoEntity::find($evento->id_evento);
            $objEvento->in_confirmado = $booConfirmado;
            $objEvento->save();

            $this->cadastrarHistoricoEvento($objEvento);
        }
    }

    /**
     * @param EventoEntity $eventoEntity
     */
    private function cadastrarHistoricoEvento(EventoEntity $eventoEntity): void
    {
        $this->historicoEventoService->cadastrar($eventoEntity);
    }

    /**
     * @param EventoEntity $objEvento
     * @param array $arrParams
     * @throws \Exception
     */
    private function popularConfirmacao(EventoEntity $objEvento, array $arrParams = array())
    {
        if (!is_null($objEvento->in_confirmado) || isset($arrParams['in_confirmado'])) {
            // Caso já tenha um status de confirmação ou deseje alterar o status realiza atualização
            $objEvento->in_confirmado = isset($arrParams['in_confirmado']);
        }
        if (isset($arrParams['dt_agenda'])  && !empty($arrParams['dt_agenda'])  &&
            isset($arrParams['hr_inicial']) && !empty($arrParams['hr_inicial']) &&
            DateTime::createFromFormat('d/m/YH:i',
                $arrParams['dt_agenda'] . $arrParams['hr_inicial']) != new DateTime($objEvento->dt_inicial)
        ) {
            // Limpa a confirmação caso mude o horário marcado
            $objEvento->in_confirmado = null;
        }
    }
}
