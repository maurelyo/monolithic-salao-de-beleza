<?php


namespace App\Domain;


use App\Traits\UsuarioLogado as UsuarioLogadoTrait;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Class ProfissionalRepository
 * @package Domain
 */
class ProfissionalRepository
{
    use UsuarioLogadoTrait;

    /**
     * @var ComandaRepository
     */
    private $comandaRepository;

    /**
     * @var RetiradaRepository
     */
    private $retiradaRepository;

    /**
     * ProfissionalRepository constructor.
     * @param ComandaRepository $comandaRepository
     * @param RetiradaRepository $retiradaRepository
     */
    public function __construct(ComandaRepository $comandaRepository, RetiradaRepository $retiradaRepository)
    {
        $this->comandaRepository = $comandaRepository;
        $this->retiradaRepository = $retiradaRepository;
    }


    /**
     * Lista os profissionais com acesso ao sistema
     * e perfil de Usuario comum
     *
     * @param bool $booUsuarioComum
     * @return \Illuminate\Database\Query\Builder
     */
    public function listarProfissionais($booUsuarioComum = false)
    {
        $queryBuilder = DB::table('tb_profissional as pro')
            ->select(
                'pro.id_profissional'
                , 'pro.co_cnpj'
                , 'pro.dt_nascimento'
                , 'pro.nu_telefone'
                , 'pro.tx_foto'
                , 'pro.in_ativo'
                , 'pro.created_at'
                , 'pro.updated_at'
                , 'pro.id_usuario'
                , 'tb_usuario.name as no_profissional'
                , 'tb_usuario.email as no_email'
            )
            ->join('tb_usuario', 'tb_usuario.id', '=', 'pro.id_usuario')
            ->leftJoin('tb_usuario_perfil as mhr', 'mhr.model_id', '=', 'tb_usuario.id')
            ->join('tb_perfil as rol', 'rol.id', '=', 'mhr.role_id')
            ->where('pro.in_ativo', true)
            ->orderBy('tb_usuario.name');
        if ($booUsuarioComum) {
            $queryBuilder->where('rol.id', PerfilEntity::ID_PERFIL_USUARIO_COMUM);
        }

        if (!Auth::user()->hasRole(PerfilEntity::NO_PERFIL_ADMIN)) {
            $queryBuilder->where('pro.id_profissional', $this->getIdProfissionalLogado());
        }
        return $queryBuilder;
    }

    /**
     * Lista o total de pagamentos a serem realizados de acordo com os serviços realizados
     * nos caixas fechados para o período apresentado
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return \Illuminate\Database\Query\Builder
     */
    public function getFolhaPagamento(DateTime $dtInicial, DateTime $dtFinal)
    {
        $retiradasSubQuery = $this->retiradaRepository->getTotalProfissionais($dtInicial, $dtFinal);
        $servicoPeriodoSubQuery = $this->getServicosCaixa($dtInicial, $dtFinal);

        $query = DB::table("tb_profissional as pr")
            ->select(
                'tb_usuario.name as no_profissional'
                , 'pr.id_profissional'
                , 'pr.co_cnpj'
                , DB::raw('SUM(salario.vl_comanda_servico) as vl_salario')
                , DB::raw('re.vl_total_retirada as vl_retirada')
                , DB::raw('
                    CASE WHEN 
                        re.vl_total_retirada IS NULL THEN
                        SUM(salario.vl_comanda_servico)
                    ELSE
                        SUM(salario.vl_comanda_servico) - cast(re.vl_total_retirada as float)
                    END as vl_salario_liquido
                ')
            )
            ->join('tb_usuario', 'tb_usuario.id', '=', 'pr.id_usuario')
            ->joinSub($servicoPeriodoSubQuery, 'salario', function ($join) {
                $join->on('pr.id_profissional', '=', 'salario.id_profissional');
            })
            ->leftJoinSub($retiradasSubQuery, 're', function ($join) {
                $join->on('re.id_profissional', '=', 'pr.id_profissional');
            })
            ->groupBy('tb_usuario.name', 'pr.id_profissional', 'pr.co_cnpj', 're.vl_total_retirada');
        if (Auth::user()->hasRole('Usuário comum')) {
            $query->where('pr.id_profissional', UsuarioLogadoTrait::getIdProfissionalLogado());
        }
        return $query->orderBy('tb_usuario.name');
    }

    /**
     * Retorna o total realizado por profissional nos caixas
     *
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return \Illuminate\Database\Query\Builder
     */
    private function getServicosCaixa(DateTime $dtInicial, DateTime $dtFinal)
    {
        $servicoSubQuery = $this->comandaRepository->getTotalComissaoPeriodo($dtInicial, $dtFinal);

        return DB::table('tb_caixa as ca')
            ->select(
                'cs.id_profissional'
                , 'cstemp.vl_comanda_servico'
            )
            ->join('tb_comanda as co', 'co.id_caixa', '=', 'ca.id_caixa')
            ->join('tb_comanda_servico as cs', 'cs.id_comanda', '=', 'co.id_comanda')
            ->joinSub($servicoSubQuery, 'cstemp', function ($join) {
                $join->on('cs.id_profissional', '=', 'cstemp.id_profissional');
            })
            ->groupBy('cs.id_profissional', 'cstemp.vl_comanda_servico')
            ->where(['ca.in_ativo' => true])
            ->whereBetween('ca.created_at',
                [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')]);
    }

    /**
     * @param ProfissionalEntity $profissional
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return \Illuminate\Database\Query\Builder
     */
    public function listarLancamentosMensais(ProfissionalEntity $profissional, DateTime $dtInicial, DateTime $dtFinal)
    {
        $queryRetirada = DB::table('tb_retirada')
            ->select(
                'tb_retirada.id_retirada as id'
                , 'tb_retirada.ds_observacao'
                , DB::raw('\'N/A\' as no_cliente')
                , 'tb_tipo_retirada.no_tipo_retirada as no_tipo'
                , 'tb_retirada.created_at'
                , 'tb_retirada.vl_total'
                , DB::raw('true as is_retirada')
            )
            ->leftJoin('tb_profissional', 'tb_profissional.id_profissional', '=', 'tb_retirada.id_profissional')
            ->leftJoin('tb_tipo_retirada', 'tb_tipo_retirada.id_tipo_retirada', '=', 'tb_retirada.id_tipo_retirada')
            ->leftJoin('tb_usuario', 'tb_profissional.id_usuario', '=', 'tb_usuario.id')
            ->where([['tb_retirada.id_profissional', $profissional->id_profissional], ['tb_retirada.in_ativo', true]])
            ->whereBetween('tb_retirada.created_at', [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')]);

        if (Auth::user()->hasRole('Usuário comum')) {
            $queryRetirada->where('tb_profissional.id_profissional', UsuarioLogadoTrait::getIdProfissionalLogado());
        }

        $idProfissional = Auth::user()->hasRole('Usuário comum') ? UsuarioLogadoTrait::getIdProfissionalLogado() : $profissional->id_profissional;
        $queryServico = DB::table('tb_comanda_servico as cs')
            ->select(
                'cs.id_comanda_servico as id'
                , 'se.no_servico as ds_observacao'
                , 'cl.no_cliente'
                , DB::raw('\'Serviço\' as no_tipo')
                , 'cs.created_at'
                , DB::raw('cs.vl_venda * (100 - se.nu_comissao_percentual)/100 as vl_total')
                , DB::raw('false as is_retirada')
            )
            ->join('tb_comanda as co', 'co.id_comanda', '=', 'cs.id_comanda')
            ->join('tb_caixa as cax', 'co.id_caixa', '=', 'cax.id_caixa')
            ->join('tb_cliente as cl', 'co.id_cliente', '=', 'cl.id_cliente')
            ->join('tb_servico as se', 'se.id_servico', '=', 'cs.id_servico')
            ->where('cs.id_profissional', '=', $idProfissional)
            ->whereBetween('cax.created_at', [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')]);

        return $queryServico->union($queryRetirada)->orderBy('created_at');
    }
}
