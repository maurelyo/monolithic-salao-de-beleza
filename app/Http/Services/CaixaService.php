<?php

namespace App\Http\Services;


use App\Domain\CaixaEntity;
use App\Domain\CaixaRepository;
use App\Exceptions\BusinessException;
use App\Utils\Utils;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use stdClass;

/**
 * Class CaixaService
 * @package App\Http\Services
 */
class CaixaService
{
    /**
     * @var RetiradaService
     */
    protected $retiradaService;

    /**
     * @var CaixaRepository
     */
    protected $repository;

    public function __construct(RetiradaService $retiradaService, CaixaRepository $caixaRepository)
    {
        $this->retiradaService = $retiradaService;
        $this->repository = $caixaRepository;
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
            'vl_inicial'        => ['nullable', 'string'],
            'ds_observacao'     => ['nullable', 'string', 'max:1000'],
        ])->validate();
    }

    /**
     * @param array $arrParams
     * @return CaixaEntity
     */
    public function cadastrar(array $arrParams = array()): CaixaEntity
    {
        $this->validator($arrParams);
        return CaixaEntity::create([
            'vl_inicial' => Utils::replaceVirgulaPonto($arrParams['vl_inicial']),
            'ds_observacao' => $arrParams['ds_observacao'],
            'id_usuario' => Auth::user()->getAuthIdentifier(),
        ]);
    }

    /**
     * @return \Illuminate\Database\Query\Builder
     */
    public function listarCaixaAntigo()
    {
        return $this->repository->listarCaixaAntigo();
    }

    /**
     * @param CaixaEntity $caixa
     * @param null $totalPagamento
     * @return float
     */
    public function getSaldo(CaixaEntity $caixa, $totalPagamento = null): float
    {
        $totalPagamento = $totalPagamento ?? $this->getTotalPagamento($caixa);
        $saldoRetirada = $this->getTotalRetirada($caixa);
        return $totalPagamento ? $totalPagamento->vl_total_pagamento + $caixa->vl_inicial - $saldoRetirada : $caixa->vl_inicial - $saldoRetirada;
    }

    /**
     * @param CaixaEntity $caixa
     * @return null|stdClass
     */
    public function getTotalPagamento(CaixaEntity $caixa): ?stdClass
    {
        return $this->repository->getTotalPagamento($caixa);
    }

    /**
     * @param CaixaEntity $caixa
     * @return null|stdClass
     */
    public function getTotalServicoCaixa(CaixaEntity $caixa): stdClass
    {
        return $this->repository->getTotalServicoCaixa($caixa);
    }

    /**
     * @param CaixaEntity $caixa
     * @return null|stdClass
     */
    public function getTotalProdutoCaixa(CaixaEntity $caixa): stdClass
    {
        return $this->repository->getTotalProdutoCaixa($caixa);
    }

    /**
     * @param CaixaEntity $caixa
     * @return float
     */
    public function getTotalRetirada(CaixaEntity $caixa): float
    {
        $saidas = $this->retiradaService->listar(['id_caixa' => $caixa->id_caixa])->get();
        $saldoRetirada = 0;
        foreach ($saidas as $item) {
            $saldoRetirada += $item->vl_total;
        }
        return $saldoRetirada;
    }

    /**
     * @param CaixaEntity $caixa
     * @param string|null $strObservacao
     * @return CaixaEntity
     * @throws \Exception
     */
    public function fecharCaixa(CaixaEntity $caixa, string $strObservacao = null): CaixaEntity
    {
        Validator::make(['ds_observacao' => $strObservacao], [
            'ds_observacao' => ['nullable', 'string', 'max:1000'],
        ])->validate();
        if ($caixa->hasComandaAberta()) {
            throw new BusinessException('Finalize todas as comandas do caixa e tente novamente!', 'comanda.index');
        }
        $caixa->ds_observacao = trim($caixa->ds_observacao . ' ' . $strObservacao);
        $caixa->vl_final = $this->getSaldo($caixa);
        $caixa->dt_fechamento = new \DateTime();
        $caixa->save();
        return $caixa;
    }
}
