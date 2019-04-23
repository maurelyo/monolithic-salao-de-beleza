<?php

namespace Tests\Unit\Service;

use App\Domain\RetiradaEntity;
use App\Domain\TipoRetiradaEntity;
use App\Exceptions\BusinessException;
use App\Http\Services\RetiradaService;

/**
 * Class RetiradaServiceTest
 * @package Tests\Unit\Service
 * @group RetiradaServiceTest
 */
class RetiradaServiceTest extends AbstractServiceTest
{
    /**
     * @var RetiradaService
     */
    protected $objService;

    public function setUp()
    {
        parent::setUp();
        $this->objService = $this->app->make(RetiradaService::class);
    }

    /**
     * @group testCadastrarRetirada
     */
    public function testCadastrarRetirada()
    {
        $objProfissional = $this->cadastrarProfissional();
        $objTipoRetirada = TipoRetiradaEntity::first();

        $this->abrirCaixa();
        $mixRetorno = $this->objService->cadastrar([
            'id_tipo_retirada' => $objTipoRetirada->id_tipo_retirada,
            'id_profissional' => $objProfissional->id_profissional,
            'vl_total' => '123,99',
            'ds_observacao' => 'Teste_Unitário',
        ]);
        $this->assertInstanceOf(RetiradaEntity::class, $mixRetorno);
        $this->assertEquals($mixRetorno->id_tipo_retirada, $objTipoRetirada->id_tipo_retirada);
        $this->assertEquals($mixRetorno->id_profissional, $objProfissional->id_profissional);
        $this->assertEquals($mixRetorno->vl_total, 123.99);
        $this->assertEquals($mixRetorno->ds_observacao, 'Teste_Unitário');
    }

    /**
     * @group testAlterarRetirada
     */
    public function testAlterarRetirada()
    {
        $objRetirada = $this->cadastrarRetirada();
        $objProfissional = $this->cadastrarProfissional();
        $objTipoRetirada = TipoRetiradaEntity::first();

        $strObservacao = 'Teste_Unitário_Alterado';
        $mixRetorno = $this->objService->atualizar($objRetirada->id_retirada, [
            'id_tipo_retirada' => $objTipoRetirada->id_tipo_retirada,
            'id_profissional' => $objProfissional->id_profissional,
            'vl_total' => '543,77',
            'ds_observacao' => $strObservacao,
        ]);

        $this->assertInstanceOf(RetiradaEntity::class, $mixRetorno);
        $this->assertNotEquals($mixRetorno->id_profissional, $objRetirada->id_profissional);
        $this->assertEquals($mixRetorno->id_profissional, $objProfissional->id_profissional);
        $this->assertEquals($mixRetorno->vl_total, 543.77);
        $this->assertEquals($mixRetorno->ds_observacao, $strObservacao);
    }

    /**
     * @group testDeletarRetirada
     */
    public function testDeletarRetirada()
    {
        $objRetirada = $this->cadastrarRetirada();
        $mixRetorno = $this->objService->deletar($objRetirada->id_retirada);
        $this->assertFalse($mixRetorno->in_ativo);
    }

    /**
     * @group testDeletarRetiradaCaixaFechado
     * @throws \Exception
     */
    public function testDeletarRetiradaCaixaFechado()
    {
        $objRetirada = $this->cadastrarRetirada();
        $this->fecharCaixa();
        $this->assertFalse($this->isCaixaAberto());

        $this->expectException(BusinessException::class);
        $this->expectExceptionCode(412);
        $this->expectExceptionMessage('Não é possível alterar um caixa fechado');

        $this->objService->deletar($objRetirada->id_retirada);
    }
}