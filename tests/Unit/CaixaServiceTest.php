<?php

namespace Tests\Unit;

use App\Services\CaixaService;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class CaixaServiceTest extends TestCase
{
    /**
     * @var CaixaService
     */
    protected $caixaService;

    public function setUp()
    {
        parent::setUp();

        $this->caixaService = $this->app->make(CaixaService::class);
    }

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testListarCaixaAntigo()
    {
        $return = $this->caixaService->listarCaixaAntigo();
        $this->assertInstanceOf(LengthAwarePaginator::class, $return);
        $this->assertEquals(CaixaService::PAGE_SIZE, $return->perPage());
    }
}
