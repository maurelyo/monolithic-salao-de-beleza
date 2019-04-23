<?php

namespace App\Http\Services;


use App\Domain\CaixaEntity;
use App\Exceptions\BusinessException;
use App\Utils\Utils;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use stdClass;

/**
 * Class CaixaService
 * @package App\Http\Services
 */
class CaixaService
{
    const PAGE_SIZE = 10;

    /**
     * @var RetiradaService
     */
    protected $retiradaService;

    public function __construct(RetiradaService $retiradaService = null)
    {
        $this->retiradaService = $retiradaService;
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
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function listarCaixaAntigo()
    {
        $retiradasSubQuery = DB::table('tb_retirada')
            ->select('id_caixa', DB::raw('SUM(vl_total) as vl_total_retirada'))
            ->where('in_ativo', true)
            ->groupBy('id_caixa');
        return DB::table('tb_caixa as ca')
            ->select('ca.id_caixa', 'ca.created_at', 'ca.dt_fechamento', 'ca.ds_observacao', 'ca.vl_inicial',
                'ca.vl_final', 'us.name as no_usuario'
                , DB::raw('SUM(co.vl_total) as vl_total')
                , DB::raw('vl_total_retirada')
            )
            ->leftJoin('tb_comanda as co', function ($join) {
                $join->on('co.id_caixa', '=', 'ca.id_caixa')
                    ->where('co.in_ativo', true);
            })
            ->leftJoin('users as us', 'us.id', '=', 'ca.id_usuario')
            ->leftJoinSub($retiradasSubQuery, 're', function ($join) {
                $join->on('re.id_caixa', '=', 'ca.id_caixa');
            })
            ->groupBy('ca.id_caixa', 'ca.created_at', 'ca.dt_fechamento', 'ca.ds_observacao', 'ca.vl_inicial',
                'ca.vl_final', 're.vl_total_retirada', 'us.name')
            ->where(['ca.in_ativo' => true])
            ->whereNotNull('ca.dt_fechamento')
            ->orderBy('ca.updated_at', 'DESC')
            ->paginate(self::PAGE_SIZE);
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
        $comandasPagamentoSubQuery = DB::table('tb_comanda_pagamento')
            ->select('id_comanda', DB::raw('SUM(vl_pagamento) as vl_pagamento'))
            ->groupBy('id_comanda');
        return DB::table('tb_comanda')
            ->select('id_caixa',
                DB::raw('SUM(cp.vl_pagamento) - SUM(tb_comanda.vl_troco) as vl_total_pagamento'))
            ->joinSub($comandasPagamentoSubQuery, 'cp', function ($join) {
                $join->on('tb_comanda.id_comanda', '=', 'cp.id_comanda');
            })
            ->groupBy('id_caixa')
            ->where([
                ['tb_comanda.id_caixa', '=', $caixa->id_caixa],
                ['tb_comanda.in_pago', '=', true],
            ])
            ->first();
    }

    /**
     * @param CaixaEntity $caixa
     * @return null|stdClass
     */
    public function getTotalServicoCaixa(CaixaEntity $caixa): stdClass
    {
        return DB::table('tb_comanda_servico')
            ->select(
                DB::raw('SUM(tb_comanda_servico.nu_quantidade * tb_comanda_servico.vl_venda) as vl_total')
            )->join('tb_servico', 'tb_servico.id_servico', '=', 'tb_comanda_servico.id_servico')
            ->join('tb_comanda', 'tb_comanda.id_comanda', '=', 'tb_comanda_servico.id_comanda')
            ->join('tb_caixa', 'tb_comanda.id_caixa', '=', 'tb_caixa.id_caixa')
            ->where([['tb_caixa.id_caixa', $caixa->id_caixa], ['tb_comanda.in_pago', true]])->first();
    }

    /**
     * @param CaixaEntity $caixa
     * @return null|stdClass
     */
    public function getTotalProdutoCaixa(CaixaEntity $caixa): stdClass
    {
        return DB::table('tb_comanda_produto')
            ->select(
                DB::raw('SUM(tb_comanda_produto.nu_quantidade * tb_comanda_produto.vl_venda) as vl_total')
            )->join('tb_produto', 'tb_produto.id_produto', '=', 'tb_comanda_produto.id_produto')
            ->join('tb_comanda', 'tb_comanda.id_comanda', '=', 'tb_comanda_produto.id_comanda')
            ->join('tb_caixa', 'tb_comanda.id_caixa', '=', 'tb_caixa.id_caixa')
            ->where([['tb_caixa.id_caixa', $caixa->id_caixa], ['tb_comanda.in_pago', true]])->first();
    }

    /**
     * @param CaixaEntity $caixa
     * @return float
     */
    public function getTotalRetirada(CaixaEntity $caixa): float
    {
        $saidas = $this->retiradaService->listar(['id_caixa' => $caixa->id_caixa]);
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
