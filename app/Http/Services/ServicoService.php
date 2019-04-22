<?php

namespace App\Http\Services;

use App\Domain\ServicoEntity;
use App\Utils\Utils;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Class ServicoService
 * @package App\Http\Services
 */
class ServicoService
{
    /**
     * Get a validator for an incoming registration request.
     *
     * @param array $data
     * @return array
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'no_servico' => ['required', 'string', 'max:200', 'unique:tb_servico'],
            'vl_venda' => ['required', 'string'],
            'vl_venda_cartao' => ['required', 'string'],
            'nu_desconto_promocional' => ['integer', 'nullable'],
            'nu_duracao_aproximada' => ['integer', 'nullable'],
            'nu_comissao_percentual' => ['required', 'integer'],
            'ds_observacao' => ['string', 'max:500', 'nullable'],
        ])->validate();
    }

    /**
     * @param array $arrParams
     * @return ServicoEntity
     * @throws \Illuminate\Validation\ValidationException
     */
    public function cadastrar(array $arrParams = array()): ServicoEntity
    {
        $this->validator($arrParams);
        return ServicoEntity::create([
            'no_servico' => $arrParams['no_servico'],
            'vl_venda' => Utils::replaceVirgulaPonto($arrParams['vl_venda']),
            'vl_venda_cartao' => Utils::replaceVirgulaPonto($arrParams['vl_venda_cartao']),
            'nu_desconto_promocional' => $arrParams['nu_desconto_promocional'],
            'nu_duracao_aproximada' => $arrParams['nu_duracao_aproximada'],
            'nu_comissao_percentual' => $arrParams['nu_comissao_percentual'],
            'ds_observacao' => $arrParams['ds_observacao'],
        ]);
    }

    /**
     * @param string $id
     * @return ServicoEntity
     */
    public function recuperar(string $id): ServicoEntity
    {
        $objServico = ServicoEntity::find($id);
        if (!$objServico instanceof ServicoEntity) {
            throw ValidationException::withMessages(
                ['id_servico' => 'Serviço não encontrado para o parâmetro informado']);
        }
        return $objServico;
    }
}
