<?php

namespace App\Http\Services;


use App\Domain\CaixaEntity;
use App\Domain\ProfissionalEntity;
use App\Domain\RetiradaEntity;
use App\Domain\RetiradaRepository;
use App\Exceptions\BusinessException;
use App\Traits\Caixa as CaixaTrait;
use App\Utils\Utils;
use DateTime;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

/**
 * Class RetiradaService
 * @package App\Http\Services
 */
class RetiradaService
{
    use CaixaTrait;

    /**
     * @var RetiradaRepository
     */
    private $repository;

    /**
     * RetiradaService constructor.
     * @param RetiradaRepository $retiradaRepository
     */
    public function __construct(RetiradaRepository $retiradaRepository)
    {
        $this->repository = $retiradaRepository;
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
            'id_tipo_retirada'  => ['required', 'uuid'],
            'id_profissional'   => ['nullable', 'uuid'],
            'id_produto'        => ['nullable', 'uuid'],
            'vl_total'          => ['required', 'string'],
            'ds_observacao'     => ['required', 'string', 'min:1', 'max:1000'],
        ])->validate();
    }

    /**
     * @param array $arrParams[id_caixa, dt_inicial, dt_final, id_profissional]
     * @return Builder
     */
    public function listar(array $arrParams = array())
    {
        return $this->repository->listar($arrParams);
    }

    /**
     * @param ProfissionalEntity $profissional
     * @param DateTime|null $dtInicial
     * @param DateTime|null $dtFinal
     * @return mixed
     */
    public function getTotalProfissional(ProfissionalEntity $profissional,
                                         DateTime $dtInicial = null,
                                         DateTime $dtFinal = null
    ): ?string
    {
        return $this->repository->getTotalProfissional($profissional, $dtInicial, $dtFinal);
    }

    /**
     * Soma o total durante o período agrupado por Tipo de Retirada
     *
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return Builder
     */
    public function getTotalPeriodo(DateTime $dtInicial, DateTime $dtFinal)
    {
        return $this->repository->getTotalPeriodo($dtInicial, $dtFinal);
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
