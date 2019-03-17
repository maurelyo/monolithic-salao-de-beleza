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

    public function testCadastrarValorInicialFloat()
    {
        $objCaixa = $this->actingAs($this->user)->caixaService->cadastrar([
            'vl_inicial' => '156,87',
            'ds_observacao' => null,
        ]);
        $this->assertInstanceOf(CaixaEntity::class, $objCaixa);
        $this->assertEquals(156.87, $objCaixa->getAttribute('vl_inicial'));
    }

    public function testCadastrarObservacao()
    {
        $strObservacao = 'Lorem ipsum';
        $objCaixa = $this->actingAs($this->user)->caixaService->cadastrar([
            'vl_inicial' => '156,87',
            'ds_observacao' => $strObservacao,
        ]);
        $this->assertInstanceOf(CaixaEntity::class, $objCaixa);
        $this->assertEquals(156.87, $objCaixa->getAttribute('vl_inicial'));
        $this->assertEquals($strObservacao, $objCaixa->getAttribute('ds_observacao'));
    }
}
