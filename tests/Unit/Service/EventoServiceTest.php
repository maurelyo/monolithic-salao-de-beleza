<?php

namespace Tests\Unit\Service;


use App\Domain\EventoEntity;
use App\Http\Services\EventoService;
use Illuminate\Support\Collection;

/**
 * Class EventoServiceTest
 * @package Tests\Unit\Service
 * @group EventoServiceTest
 */
class EventoServiceTest extends AbstractServiceTest
{
    /**
     * @var EventoService
     */
    protected $eventoService;

    public function setUp()
    {
        parent::setUp();
        $this->eventoService = $this->app->make(EventoService::class);
    }

    public function testListarCollection()
    {
        $mixRetorno = $this->eventoService->listar();
        $this->assertInstanceOf(Collection::class, $mixRetorno);
    }

    /**
     * @group testListarFiltroCliente
     * @throws \Exception
     */
    public function testListarFiltroCliente()
    {
        $objEvento = $this->cadastrarEvento();
        $mixRetorno = $this->eventoService->listar(['id_cliente' => $objEvento->id_cliente]);
        $this->assertInstanceOf(Collection::class, $mixRetorno);
        $this->assertGreaterThan(0, $mixRetorno->count());
    }

    /**
     * @group testAtualizarProfissionalEvento
     * @throws \Exception
     */
    public function testAtualizarProfissionalEvento()
    {
        $objEvento = $this->cadastrarEvento();
        $objProfissional = $this->cadastrarProfissional();
        $mixRetorno = $this->eventoService->atualizar($objEvento->id_evento, [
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
        $objEvento = $this->cadastrarEvento();
        $mixRetorno = $this->eventoService->deletar($objEvento->id_evento);
        $this->assertInstanceOf(EventoEntity::class, $mixRetorno);
        $this->assertFalse($mixRetorno->in_ativo);
    }

    /**
     * @group testIntervaloAgendaAberta
     */
    public function testIntervaloAgendaAberta()
    {
        $arrIntervalo = $this->eventoService->getIntervaloAgendaAberta();
        $this->assertTrue(is_array($arrIntervalo));
        $this->assertCount(27, $arrIntervalo);
        $this->assertEquals('08:00', $arrIntervalo[0]);
        $this->assertEquals('21:00', $arrIntervalo[26]);
    }
}
