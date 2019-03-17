<?php

namespace Tests\Unit\Service;

use App\Caixa as CaixaEntity;
use App\Services\CaixaService;
use Illuminate\Pagination\LengthAwarePaginator;

class CaixaServiceTest extends AbstractServiceTest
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

    public function testCadastrarSemValorInicial()
    {
        $objCaixa = $this->actingAs($this->user)->caixaService->cadastrar([
            'vl_inicial' => null,
            'ds_observacao' => null,
        ]);
        $this->assertInstanceOf(CaixaEntity::class, $objCaixa);
        $this->assertEquals(0, $objCaixa->getAttribute('vl_inicial'));
    }
}
