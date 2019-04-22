<?php

namespace Tests\Unit\Service;

use App\Domain\CaixaEntity;
use App\Http\Services\CaixaService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

/**
 * Class CaixaServiceTest
 * @package Tests\Unit\Service
 * @group caixa
 */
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
     * @group testListarCaixaAntigo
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

    /**
     * @group testCadastrarObservacaoUltrapassaLimite
     */
    public function testCadastrarObservacaoUltrapassaLimite()
    {
        $strObservacao = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras nec libero eget orci egestas egestas vitae id turpis. Quisque diam ligula, volutpat at lacus nec, accumsan posuere dolor. Donec ullamcorper justo et tellus ultricies vestibulum. Donec dolor risus, fermentum eget dictum nec, facilisis ut nulla. Sed fermentum, arcu eget ullamcorper congue, sapien lacus hendrerit enim, condimentum porta mauris odio vel nulla. Curabitur consectetur sit amet magna sit amet gravida. Sed rhoncus elit fermentum, faucibus lacus vel, mattis odio. Cras facilisis aliquam congue. Fusce pretium lacinia turpis et tincidunt. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Pellentesque fringilla urna et purus consectetur, et semper nunc tempus. Nunc porta bibendum ultrices. Nulla nec finibus risus. Morbi sodales, nibh commodo consequat maximus, lacus justo euismod nibh, vitae ornare nisi odio id tortor. Nulla tincidunt ut arcu non sodales. Nam ullamcorper volutpat.';
        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('The given data was invalid.');
        $this->actingAs($this->user)->caixaService->cadastrar([
            'vl_inicial' => null,
            'ds_observacao' => $strObservacao,
        ]);
    }
}
