<?php

namespace Tests\Unit\Service;


use App\Domain\EventoEntity;
use App\Http\Services\EventoService;
use DateInterval;
use Illuminate\Support\Collection;

/**
 * Class EventoServiceTest
 * @package Tests\Unit\Service
 * @group evento
 */
class EventoServiceTest extends AbstractServiceTest
{
    /**
     * @var EventoService
     */
    protected $objService;

    public function setUp()
    {
        parent::setUp();
        $this->objService = $this->actingAs($this->user)->app->make(EventoService::class);
    }

    public function testListarCollection()
    {
        $mixRetorno = $this->objService->listar();
        $this->assertInstanceOf(Collection::class, $mixRetorno);
    }

    /**
     * @group testListarFiltroCliente
     * @throws \Exception
     */
    public function testListarFiltroCliente()
    {
        $objCliente = $this->mockCliente();
        $objEvento = $this->mockEvento();
        $objEvento02 = $this->mockEvento(['id_cliente' => $objCliente->id_cliente]);
        $mixRetorno = $this->objService->listar(['id_cliente' => $objCliente->id_cliente]);
        $this->assertInstanceOf(Collection::class, $mixRetorno);
        $this->assertGreaterThan(0, $mixRetorno->count());
        $this->assertNotEquals($objCliente->id_cliente, $objEvento->id_cliente);
        $this->assertEquals($objCliente->id_cliente, $mixRetorno->get(0)->id_cliente);
        $this->assertEquals($objCliente->no_cliente, $mixRetorno->get(0)->no_cliente);
        $this->assertEquals($objCliente->nu_telefone, $mixRetorno->get(0)->nu_telefone);
        $this->assertEquals($objEvento02->id_profissional, $mixRetorno->get(0)->id_profissional);
        $this->assertNotNull($mixRetorno->get(0)->no_profissional);
        $this->assertEquals($objEvento02->id_servico, $mixRetorno->get(0)->id_servico);
        $this->assertNotNull($mixRetorno->get(0)->no_servico);
        $this->assertEquals($objEvento02->id_evento, $mixRetorno->get(0)->id_evento);
        $this->assertEquals($objEvento02->dt_inicial, $mixRetorno->get(0)->dt_inicial);
        $this->assertEquals($objEvento02->dt_final, $mixRetorno->get(0)->dt_final);
    }

    /**
     * @group testListarFiltroProfissional
     * @throws \Exception
     */
    public function testListarFiltroProfissional()
    {
        $objProfissional = $this->mockProfissional();
        $objEvento = $this->mockEvento();
        $objEvento02 = $this->mockEvento(['id_profissional' => $objProfissional->id_profissional]);
        $mixRetorno = $this->objService->listar(['id_profissional' => $objProfissional->id_profissional]);
        $this->assertInstanceOf(Collection::class, $mixRetorno);
        $this->assertGreaterThan(0, $mixRetorno->count());
        $this->assertNotEquals($objEvento->id_profissional, $objProfissional->id_profissional);
        $this->assertEquals($objEvento02->id_profissional, $mixRetorno->get(0)->id_profissional);
    }

    /**
     * @group testListarFiltroServico
     * @throws \Exception
     */
    public function testListarFiltroServico()
    {
        $objServico = $this->mockServico();
        $objEvento = $this->mockEvento();
        $objEvento02 = $this->mockEvento(['id_servico' => $objServico->id_servico]);
        $mixRetorno = $this->objService->listar(['id_servico' => $objServico->id_servico]);
        $this->assertInstanceOf(Collection::class, $mixRetorno);
        $this->assertGreaterThan(0, $mixRetorno->count());
        $this->assertNotEquals($objEvento->id_servico, $objServico->id_servico);
        $this->assertEquals($objEvento02->id_servico, $mixRetorno->get(0)->id_servico);
    }

    /**
     * @group testListarFiltroDtInicial
     * @throws \Exception
     */
    public function testListarFiltroDtInicial()
    {
        $objServico = $this->mockServico();
        $objEvento = $this->mockEvento();

        $date = now();
        $date->sub(new DateInterval('PT30M'));

        $this->mockEvento(['dt_inicial' => $date]);
        $mixRetorno = $this->objService->listar(['dt_inicial' => $date]);

        $this->assertInstanceOf(Collection::class, $mixRetorno);
        $this->assertGreaterThan(0, $mixRetorno->count());
        $this->assertNotEquals($objEvento->dt_inicial, $objServico->dt_inicial);
        $this->assertGreaterThan($date->format('Y-m-d H:m:s'), $mixRetorno->get(0)->dt_inicial);
    }

    /**
     * @group testAtualizarProfissionalEvento
     * @throws \Exception
     */
    public function testAtualizarProfissionalEvento()
    {
        $objEvento = $this->mockEvento();
        $objProfissional = $this->mockProfissional();
        $mixRetorno = $this->objService->atualizar($objEvento->id_evento, [
            'id_profissional' => $objProfissional->id_profissional,
            'dt_agenda' => $this->getDataAgenda(),
        ]);
        $this->assertInstanceOf(EventoEntity::class, $mixRetorno);
        $this->assertNotEquals($objEvento->id_profissional, $mixRetorno->id_profissional);
        $this->assertEquals($objProfissional->id_profissional, $mixRetorno->id_profissional);
    }

    /**
     * @group testDeletarEvento
     * @throws \Exception
     */
    public function testDeletarEvento()
    {
        $objEvento = $this->mockEvento();
        $mixRetorno = $this->objService->deletar($objEvento->id_evento);
        $this->assertInstanceOf(EventoEntity::class, $mixRetorno);
        $this->assertFalse($mixRetorno->in_ativo);
    }

    /**
     * @group testIntervaloAgendaAberta
     */
    public function testIntervaloAgendaAberta()
    {
        $arrIntervalo = $this->objService->getIntervaloAgendaAberta();
        $this->assertTrue(is_array($arrIntervalo));
        $this->assertCount(27, $arrIntervalo);
        $this->assertEquals('08:00', $arrIntervalo[0]);
        $this->assertEquals('21:00', $arrIntervalo[26]);
    }
}
