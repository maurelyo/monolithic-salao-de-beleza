<?php

namespace Tests\Unit\Service;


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
}
