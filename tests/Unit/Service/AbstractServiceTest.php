<?php

namespace Tests\Unit\Service;


use App\Domain\CaixaEntity;
use App\Domain\ClienteEntity;
use App\Domain\EventoEntity;
use App\Domain\PerfilEntity;
use App\Domain\ProfissionalEntity;
use App\Domain\RetiradaEntity;
use App\Domain\ServicoEntity;
use App\Domain\TipoRetiradaEntity;
use App\Domain\UsuarioEntity;
use App\Http\Services\CaixaService;
use App\Http\Services\ClienteService;
use App\Http\Services\EventoService;
use App\Http\Services\ProfissionalService;
use App\Http\Services\RetiradaService;
use App\Http\Services\ServicoService;
use App\Traits\Caixa as CaixaTrait;
use DateInterval;
use DateTime;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Class AbstractServiceTest
 * @package Tests\Unit
 */
abstract class AbstractServiceTest extends TestCase
{
    use CaixaTrait;

    /**
     * @var UsuarioEntity
     */
    protected $user;

    /**
     * @var DateTime
     */
    protected $dtAgenda;

    public function setUp()
    {
        parent::setUp();
        DB::beginTransaction();
        $this->mockUser();
    }

    public function tearDown()
    {
        DB::rollBack();
    }

    protected function mockUser()
    {
        $this->user = factory(UsuarioEntity::class)->create();
    }

    protected function mockCliente()
    {
        return factory(ClienteEntity::class)->create([
            'id_usuario' => $this->user->id
        ]);
    }

    protected function mockProfissional()
    {
        return factory(ProfissionalEntity::class)->create([
            'id_usuario' => $this->user->id
        ]);
    }

    protected function mockServico()
    {
        return factory(ServicoEntity::class)->create();
    }

    /**
     * @param array $arrParams
     * @return mixed
     * @throws \Exception
     */
    protected function mockEvento($arrParams = array())
    {
        $date = now();
        $dateFinal = clone $date;
        $dateFinal->add(new DateInterval('PT30M'));

        $objCliente = $this->mockCliente();
        $objProfissional = $this->mockProfissional();
        $objServico = $this->mockServico();
        return factory(EventoEntity::class)->create([
            'id_cliente' => $arrParams['id_cliente'] ?? $objCliente->id_cliente,
            'id_profissional' => $arrParams['id_profissional'] ?? $objProfissional->id_profissional,
            'id_servico' => $arrParams['id_servico'] ?? $objServico->id_servico,
            'dt_inicial' => $arrParams['dt_inicial'] ?? $date,
            'dt_final' => $arrParams['dt_final'] ?? $dateFinal,
            'id_usuario' => $this->user->id
        ]);
    }

    /**
     * @param array $arrParams
     * @return ClienteEntity
     */
    protected function cadastrarCliente(array $arrParams = []): ClienteEntity
    {
        return $this->actingAs($this->user)->app->make(ClienteService::class)->cadastrar([
            'no_cliente' => $arrParams['no_cliente'] ?? uniqid(),
            'dt_nascimento' => $arrParams['dt_nascimento'] ?? '01/01/1991',
            'no_email' => $arrParams['no_email'] ?? uniqid() . '@gmail.com',
            'nu_telefone' => $arrParams['nu_telefone'] ?? '(61) 98181-8181'
        ]);
    }

    /**
     * @param array $arrParams
     * @return ServicoEntity
     */
    protected function cadastrarServico(array $arrParams = []): ServicoEntity
    {
        return $this->actingAs($this->user)->app->make(ServicoService::class)->cadastrar([
            'no_servico' => $arrParams['no_servico'] ?? uniqid(),
            'vl_venda' => $arrParams['vl_venda'] ?? "10,50",
            'vl_venda_cartao' => $arrParams['vl_venda_cartao'] ?? "20,50",
            'nu_desconto_promocional' => $arrParams['nu_desconto_promocional'] ?? 10,
            'nu_duracao_aproximada' => $arrParams['nu_duracao_aproximada'] ?? 120,
            'nu_comissao_percentual' => $arrParams['nu_comissao_percentual'] ?? 30,
            'ds_observacao' => $arrParams['ds_observacao'] ?? 'Lorem ipsum - observacao teste unitario',
        ]);
    }

    /**
     * @param array $arrParams
     * @return ProfissionalEntity
     */
    protected function cadastrarProfissional(array $arrParams = []): ProfissionalEntity
    {
        return $this->actingAs($this->user)->app->make(ProfissionalService::class)->cadastrar([
            'co_cnpj' => null,
            'name' => 'Profissional ' . uniqid(),
            'email' => 'profissional' . uniqid() . '@gmail.com',
            'dt_nascimento' => $arrParams['dt_nascimento'] ?? '02/02/1992',
            'nu_telefone' => $arrParams['nu_telefone'] ?? '(61) 98181-8181',
            'password' => $arrParams['password'] ?? '123456789',
            'password_confirmation' => $arrParams['password'] ?? '123456789',
            'role' => $arrParams['role'] ?? PerfilEntity::NO_PERFIL_USUARIO_COMUM,
        ]);
    }

    /**
     * @param array $arrParams
     * @return EventoEntity
     * @throws \Exception
     */
    protected function cadastrarEvento(array $arrParams = []): EventoEntity
    {
        $objCliente = $this->cadastrarCliente();
        $objServico = $this->cadastrarServico();
        $objProfissional = $this->cadastrarProfissional();
        return $this->actingAs($this->user)->app->make(EventoService::class)->cadastrar([
            'id_cliente_cadastrado' => $arrParams['id_cliente'] ?? $objCliente->id_cliente,
            'id_profissional' => $arrParams['id_profissional'] ?? $objProfissional->id_profissional,
            'id_servico' => $arrParams['id_servico'] ?? $objServico->id_servico,
            'dt_agenda' => $arrParams['dt_inicial'] ?? $this->getDataAgenda(),
            'hr_inicial' => $arrParams['hr_inicial'] ?? $this->getHoraInicial(),
            'hr_final' => $arrParams['hr_final'] ?? $this->getHoraFinal(),
        ]);
    }

    /**
     * @param array $arrParams
     * @return RetiradaEntity
     */
    protected function cadastrarRetirada(array $arrParams = []): RetiradaEntity
    {
        $this->abrirCaixa();
        $objProfissional = $this->cadastrarProfissional();
        $objTipoRetirada = TipoRetiradaEntity::first();
        return $this->actingAs($this->user)->app->make(RetiradaService::class)->cadastrar([
            'id_tipo_retirada' => $arrParams['id_tipo_retirada'] ?? $objTipoRetirada->id_tipo_retirada,
            'id_profissional' => $arrParams['id_profissional'] ?? $objProfissional->id_profissional,
            'vl_total' => $arrParams['vl_total'] ?? '123,99',
            'ds_observacao' => $arrParams['ds_observacao'] ?? 'Teste_Unitário',
        ]);
    }

    /**
     * @return string
     * @throws \Exception
     */
    protected function getDataAgenda(): string
    {
        if (!$this->dtAgenda) {
            $this->dtAgenda = new DateTime(now());
        }
        return $this->dtAgenda->format('Y-m-d');
    }

    /**
     * @return string
     * @throws \Exception
     */
    protected function getHoraInicial(): string
    {
        if (!$this->dtAgenda) {
            $this->dtAgenda = new DateTime(now());
        }
        return $this->dtAgenda->format('H:i');
    }

    /**
     * @return string
     * @throws \Exception
     */
    protected function getHoraFinal(): string
    {
        if (!$this->dtAgenda) {
            $this->dtAgenda = new DateTime(now());
        }
        $dtFinal = clone $this->dtAgenda;
        $dtFinal->add(new DateInterval('PT1H'));
        return $dtFinal->format('H:i');
    }

    /**
     * Caso não haja nenhum caixa aberto
     */
    protected function abrirCaixa()
    {
        if (!$this->isCaixaAberto()) {
            $this->actingAs($this->user)->app->make(CaixaService::class)->cadastrar(
                ['vl_inicial' => null, 'ds_observacao' => null]);
        }
    }

    /**
     * Caso não haja nenhum caixa aberto
     */
    protected function fecharCaixa()
    {
        $objCaixa = CaixaEntity::find($this->getIdCaixaAberto());
        if ($this->isCaixaAberto()) {
            $this->actingAs($this->user)->app->make(CaixaService::class)->fecharCaixa($objCaixa);
        }
    }
}
