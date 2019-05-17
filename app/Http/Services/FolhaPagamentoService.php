<?php

namespace App\Http\Services;


use App\Domain\ProfissionalEntity;
use App\Domain\ProfissionalRepository;
use DateTime;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;

class FolhaPagamentoService
{
    /**
     * @var RetiradaService
     */
    private $retiradaService;

    /**
     * @var ComandaService
     */
    private $comandaService;

    /**
     * @var ProfissionalRepository
     */
    private $profissionalRepository;

    public function __construct(RetiradaService $retiradaService,
                                ComandaService $comandaService,
                                ProfissionalRepository $profissionalRepository
    ) {
        $this->retiradaService = $retiradaService;
        $this->comandaService = $comandaService;
        $this->profissionalRepository = $profissionalRepository;
    }

    /**
     * @param array $data
     * @return array
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'dt_inicial' => ['date', 'required'],
            'dt_final' => ['date', 'required', 'after_or_equal:dt_inicial'],
        ])->validate();
    }

    /**
     * Lista o total de pagamentos a serem realizados de acordo com os serviços realizados
     * nos caixas fechados para o período apresentado
     *
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return Builder
     */
    public function getFolhaPagamento(DateTime $dtInicial, DateTime $dtFinal)
    {
        $this->validator(['dt_inicial' => $dtInicial, 'dt_final' => $dtFinal]);
        return $this->profissionalRepository->getFolhaPagamento($dtInicial, $dtFinal);
    }

    /**
     * Soma todos os registros para exibir um totalizador formatado pt-BR
     *
     * @param Collection $registros
     * @param string $strNoCampo
     * @return float
     */
    public function getTotalFloat(Collection $registros, string $strNoCampo): float
    {
        $vlTotal= 0;
        foreach ($registros as $registro) {
            $vlTotal += $registro->$strNoCampo;
        }
        return $vlTotal;
    }

    /**
     * @param ProfissionalEntity $profissional
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return Builder
     */
    public function listarLancamentosMensais(ProfissionalEntity $profissional, DateTime $dtInicial, DateTime $dtFinal)
    {
        $this->validator(['dt_inicial' => $dtInicial, 'dt_final' => $dtFinal]);
        return $this->profissionalRepository->listarLancamentosMensais($profissional, $dtInicial, $dtFinal);
    }
}