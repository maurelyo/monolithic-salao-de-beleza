<?php

namespace App\Http\Services;


use App\Domain\CaixaEntity;
use App\Domain\ProfissionalEntity;
use App\Domain\RetiradaEntity;
use App\Exceptions\BusinessException;
use App\Traits\Caixa as CaixaTrait;
use App\Utils\Utils;
use DateTime;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * Class RetiradaService
 * @package App\Http\Services
 */
class RetiradaService
{
    use CaixaTrait;

    /**
     * Get a validator for an incoming registration request.
     *
     * @param array $data
     * @return array
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'id_tipo_retirada'  => ['required', 'uuid'],
            'id_profissional'   => ['nullable', 'uuid'],
            'id_produto'        => ['nullable', 'uuid'],
            'vl_total'          => ['required', 'string'],
            'ds_observacao'     => ['required', 'string', 'min:1', 'max:1000'],
        ])->validate();
    }

    /**
     * @param array $arrParams[id_caixa, dt_inicial, dt_final, id_profissional]
     * @return \Illuminate\Support\Collection
     */
    public function listar(array $arrParams = array()): Collection
    {
        $query = DB::table('tb_retirada')
            ->select(
                'tb_retirada.id_retirada'
                , DB::raw('
                    CASE WHEN 
                        tb_retirada.id_profissional IS NULL THEN
                        tb_tipo_retirada.no_tipo_retirada
                    ELSE
                        CONCAT (tb_tipo_retirada.no_tipo_retirada, \' (\', users.name, \')\')
                    END as no_tipo_retirada
                ')
                , 'tb_retirada.ds_observacao'
                , 'tb_retirada.created_at'
                , 'tb_retirada.vl_total'
            )
            ->leftJoin('tb_profissional', 'tb_profissional.id_profissional', '=', 'tb_retirada.id_profissional')
            ->leftJoin('tb_tipo_retirada', 'tb_tipo_retirada.id_tipo_retirada', '=', 'tb_retirada.id_tipo_retirada')
            ->leftJoin('users', 'tb_profissional.id_usuario', '=', 'users.id')
            ->where('tb_retirada.in_ativo', true);

        if (isset($arrParams['id_caixa']) && !empty($arrParams['id_caixa'])) {
            $query->where('tb_retirada.id_caixa', '=', $arrParams['id_caixa']);
        }

        if (isset($arrParams['dt_inicial']) && !empty($arrParams['dt_inicial']) && $arrParams['dt_inicial'] instanceof DateTime) {
            $query->where('tb_retirada.created_at', '>=', $arrParams['dt_inicial']->format('Y-m-d 00:00:00'));
        }

        if (isset($arrParams['dt_final']) && !empty($arrParams['dt_final']) && $arrParams['dt_final'] instanceof DateTime) {
            $query->where('tb_retirada.created_at', '<=', $arrParams['dt_final']->format('Y-m-d 23:59:59'));
        }

        if (isset($arrParams['id_profissional']) && !empty($arrParams['id_profissional'])) {
            $query->where('tb_retirada.id_profissional', '=', $arrParams['id_profissional']);
        }

        return $query->orderBy('tb_retirada.created_at', 'DESC')->get();
    }

    /**
     * @param ProfissionalEntity $profissional
     * @param DateTime|null $dtInicial
     * @param DateTime|null $dtFinal
     * @return mixed
     */
    public function getTotalProfissional(ProfissionalEntity $profissional,
                                         DateTime $dtInicial = null,
                                         DateTime $dtFinal = null): ?string
    {
        $query = DB::table('tb_retirada as re')
            ->select(DB::raw('SUM(re.vl_total) as vl_total'))
            ->where('re.id_profissional', '=', $profissional->id_profissional);


        if (isset($dtInicial) && !empty($dtInicial) && $dtInicial instanceof DateTime) {
            $query->where('re.created_at', '>=', $dtInicial->format('Y-m-d 00:00:00'));
        }

        if (isset($dtFinal) && !empty($dtFinal) && $dtFinal instanceof DateTime) {
            $query->where('re.created_at', '<=', $dtFinal->format('Y-m-d 23:59:59'));
        }

        return $query->first()->vl_total;
    }

    /**
     * Soma o total por todos os profissionais durante o período retorna querybuilder
     *
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return \Illuminate\Database\Query\Builder
     */
    public function getTotalProfissionais(DateTime $dtInicial, DateTime $dtFinal): Builder
    {
        return DB::table('tb_retirada as re')
            ->select('re.id_profissional', DB::raw('SUM(vl_total) as vl_total_retirada'))
            ->where('re.in_ativo', true)
            ->whereBetween(
                're.created_at',
                [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')]
            )
            ->groupBy('id_profissional');
    }

    /**
     * Soma o total durante o período agrupado por Tipo de Retirada
     *
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return \Illuminate\Support\Collection
     */
    public function getTotalPeriodo(DateTime $dtInicial, DateTime $dtFinal): Collection
    {
        return DB::table('tb_retirada as re')
            ->select(
                'tr.id_tipo_retirada'
                , 'tr.no_tipo_retirada'
                , DB::raw('SUM(vl_total) as vl_total_retirada'))
            ->join('tb_tipo_retirada as tr', 'tr.id_tipo_retirada', '=', 're.id_tipo_retirada')
            ->where('re.in_ativo', true)
            ->whereBetween(
                're.created_at',
                [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')]
            )
            ->groupBy('tr.id_tipo_retirada', 'tr.no_tipo_retirada')->get();
    }

    /**
     * @param array $arrParams
     * @return RetiradaEntity
     */
    public function cadastrar(array $arrParams = array()): RetiradaEntity
    {
        $this->validator($arrParams);

        $objRetirada = new RetiradaEntity();
        $this->popular($objRetirada, $arrParams);
        $objRetirada->save();

        return $objRetirada;
    }

    /**
     * @param string $id
     * @param array $arrParams
     * @return RetiradaEntity
     */
    public function atualizar(string $id, array $arrParams = array()): RetiradaEntity
    {
        $this->validator($arrParams);

        $objRetirada = RetiradaEntity::find($id);
        $this->popular($objRetirada, $arrParams);
        $objRetirada->save();

        return $objRetirada;
    }

    /**
     * @param RetiradaEntity $objRetirada
     * @param array $arrParams
     */
    private function popular(RetiradaEntity $objRetirada, array $arrParams = array()): void
    {
        $caixa = $this->getIdCaixaAberto();
        $this->validatorCaixaAberto($caixa);
        $objRetirada->id_caixa = $caixa;
        $objRetirada->id_tipo_retirada = $arrParams['id_tipo_retirada'];
        $objRetirada->id_profissional = $arrParams['id_profissional'];
        $objRetirada->vl_total = Utils::replaceVirgulaPonto($arrParams['vl_total']);
        $objRetirada->ds_observacao = $arrParams['ds_observacao'];
        $objRetirada->id_usuario = Auth::user()->getAuthIdentifier();
    }

    /**
     * Altera o status para inativo
     * @param string $id
     * @return RetiradaEntity
     * @throws \Exception
     */
    public function deletar(string $id): RetiradaEntity
    {
        $objRetirada = RetiradaEntity::find($id);
        $this->validatorCaixaAberto($objRetirada->id_caixa);
        $objRetirada->update(['in_ativo' => false]);
        return $objRetirada;
    }

    /**
     * Verifica se o Caixa dessa retirada já foi fechado
     *
     * @param string $idCaixa
     */
    protected function validatorCaixaAberto(?string $idCaixa): void
    {
        $objCaixa = CaixaEntity::find($idCaixa);
        if (empty($idCaixa) || !$objCaixa->isAberto()) {
            throw new BusinessException('Não é possível alterar um caixa fechado');
        }
    }
}
