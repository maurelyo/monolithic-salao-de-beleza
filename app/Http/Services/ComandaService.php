<?php

namespace App\Http\Services;


use App\Domain\CaixaEntity;
use App\Domain\ClienteEntity;
use App\Domain\ComandaEntity;
use App\Domain\ComandaRepository;
use App\Domain\ProfissionalEntity;
use App\Traits\Caixa as CaixaTrait;
use DateTime;
use Illuminate\Support\Facades\Auth;

/**
 * Class ComandaService
 * @package App\Http\Services
 */
class ComandaService
{
    use CaixaTrait;

    /**
     * @var ComandaRepository
     */
    private $repository;

    /**
     * ComandaService constructor.
     * @param ComandaRepository $comandaRepository
     */
    public function __construct(ComandaRepository $comandaRepository)
    {
        $this->repository = $comandaRepository;
    }

    /**
     * @param CaixaEntity $caixa
     * @return \Illuminate\Database\Query\Builder
     */
    public function listarPagamento(CaixaEntity $caixa)
    {
        return $this->repository->listarPagamento($caixa);
    }

    /**
     * Soma o total produzido por apenas um profissional durante o periodo
     * @param ProfissionalEntity $profissional
     * @param DateTime|null $dtInicial
     * @param DateTime|null $dtFinal
     * @return mixed
     */
    public function getTotalProfissional(ProfissionalEntity $profissional,
                                         DateTime $dtInicial = null,
                                         DateTime $dtFinal = null): ?string
    {
        $objComandaServico = $this->repository
            ->getTotalComissaoPeriodo($dtInicial, $dtFinal, $profissional)
            ->first();
        return $objComandaServico->vl_comanda_servico ?? 0;
    }

    /**
     * Soma o total das comissões de todos os profissionais durante o período
     *
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return \Illuminate\Database\Query\Builder
     */
    public function getTotalComissaoPeriodo(DateTime $dtInicial, DateTime $dtFinal)
    {
        return $this->repository->getTotalComissaoPeriodo($dtInicial, $dtFinal);
    }

    /**
     * Soma o valor total realizado em serviços durante o período
     *
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return \Illuminate\Database\Query\Builder
     */
    public function getTotalServicoPeriodo(DateTime $dtInicial, DateTime $dtFinal)
    {
        return $this->repository->getTotalServicoPeriodo($dtInicial, $dtFinal);
    }

    /**
     * Soma o valor total de produtos vendidos durante o período
     *
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return \Illuminate\Database\Query\Builder
     */
    public function getTotalProdutoPeriodo(DateTime $dtInicial, DateTime $dtFinal)
    {
        return $this->repository->getTotalProdutoPeriodo($dtInicial, $dtFinal);
    }

    /**
     * Soma o valor total recebido durante o período
     *
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return \Illuminate\Database\Query\Builder
     */
    public function getTotalPagamentoPeriodo(DateTime $dtInicial, DateTime $dtFinal)
    {
        return $this->repository->getTotalPagamentoPeriodo($dtInicial, $dtFinal);
    }

    /**
     * Soma o valor total do fechamento das comandas durante o período
     *
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return \Illuminate\Database\Query\Builder
     */
    public function getTotalPeriodo(DateTime $dtInicial, DateTime $dtFinal)
    {
        return $this->repository->getTotalPeriodo($dtInicial, $dtFinal);
    }

    /**
     * @param array $arrParams
     * @return \Illuminate\Database\Query\Builder
     */
    public function listar(array $arrParams = array())
    {
        return $this->repository->listar($arrParams);
    }

    /**
     * @param ComandaEntity $comanda
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function listarComandaServico(ComandaEntity $comanda)
    {
        return $this->repository->listarComandaServico($comanda);
    }

    /**
     * @param ComandaEntity $comanda
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function listarComandaProduto(ComandaEntity $comanda)
    {
        return $this->repository->listarComandaProduto($comanda);
    }

    /**
     * @param ComandaEntity $comanda
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function listarComandaPagamento(ComandaEntity $comanda)
    {
        return $this->repository->listarComandaPagamento($comanda);
    }

    /**
     * @param $subtotal
     * @param $subtotalCartao
     * @param $arrPagamentoComDinheiro
     * @param $arrPagamentoComCartao
     * @return float|int
     */
    public function calcularDescontoDinheiro($subtotal, $subtotalCartao, $arrPagamentoComDinheiro, $arrPagamentoComCartao)
    {
        if ($subtotal === 0) return $subtotal;
        $valorPagoCartao = array_sum($arrPagamentoComCartao);
        $valorPagoDinheiro = array_sum($arrPagamentoComDinheiro);
        if ($valorPagoCartao === 0) return $subtotal - $valorPagoDinheiro;
        $taxa = $subtotalCartao - $subtotal;
        $percentualRestante = 100 - (($valorPagoCartao * 100)/$subtotalCartao);
        return round((($percentualRestante/100) * $taxa) + ($subtotal - $valorPagoCartao) - $valorPagoDinheiro, 2);
    }

    /**
     * @param $subtotal
     * @param $subtotalCartao
     * @param $arrPagamentoComDinheiro
     * @param $arrPagamentoComCartao
     * @return float|int
     */
    public function calcularTaxaCartao($subtotal, $subtotalCartao, $arrPagamentoComDinheiro, $arrPagamentoComCartao)
    {
        if ($subtotal === 0) return $subtotal;
        $valorPagoCartao = array_sum($arrPagamentoComCartao);
        $valorPagoDinheiro = array_sum($arrPagamentoComDinheiro);
        $taxa = $subtotalCartao - $subtotal;
        $percentualRestante = 100 - (($valorPagoDinheiro * 100)/$subtotal);
        return round((($percentualRestante/100) * $taxa) + ($subtotal - $valorPagoDinheiro) - $valorPagoCartao, 2);
    }

    /**
     * @param ClienteEntity $cliente
     * @return mixed
     */
    public function cadastrarComanda(ClienteEntity $cliente)
    {
        return ComandaEntity::create([
            'id_caixa' => $this->getIdCaixaAberto(),
            'id_cliente' => $cliente->id_cliente,
            'in_pago' => false,
            'id_usuario' => Auth::user()->getAuthIdentifier(),
        ]);
    }

    /**
     * @param ComandaEntity $comanda
     * @param ClienteEntity $cliente
     * @return bool
     */
    public function alterarComandaCliente(ComandaEntity $comanda, ClienteEntity $cliente)
    {
        $comanda->id_cliente = $cliente->id_cliente;
        return $comanda->save();
    }

    /**
     * @param ClienteEntity $cliente
     * @return mixed
     */
    public function recuperarComandaAbertaCliente(ClienteEntity $cliente)
    {
        return $this->repository->recuperarComandaAbertaCliente($cliente);
    }
}
