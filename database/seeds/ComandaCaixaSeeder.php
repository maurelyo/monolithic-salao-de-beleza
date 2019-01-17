<?php

use Illuminate\Database\Seeder;

class ComandaCaixaSeeder extends Seeder
{
    const ID_USUARIO = 1;
    /**
     * @throws Exception
     */
    public function run()
    {
        $caixa = \App\Caixa::create([
            'vl_inicial' => 2500.99,
            'ds_observacao' => 'Caixa de carga inicial para testes',
            'id_usuario' => self::ID_USUARIO
        ]);
        for ($i = 1; $i < 5; $i++) {
            $cliente = \App\Cliente::create([
                'no_cliente' => 'Nome Cliente 000' . $i,
                'dt_nascimento' => $i . '/01/1991',
                'no_email' => 'emailcliente' . $i . '@gmail.com',
                'nu_telefone' => '(61) 98' . $i . '99-9999',
            ]);
            $comanda = \App\Comanda::create([
                'id_caixa' => $caixa->id_caixa,
                'id_cliente' => $cliente->id_cliente,
                'id_usuario' => self::ID_USUARIO,
                'in_pago' => true
            ]);
            $tipoPagamento = \App\TipoPagamento::get();
            for ($j = 1; $j < 3; $j++) {
                sleep(1);
                \App\ComandaPagamento::create([
                    'id_comanda' => $comanda->id_comanda,
                    'id_tipo_pagamento' => $tipoPagamento[$j]->id_tipo_pagamento,
                    'vl_pagamento' => $j . 00.50,
                    'id_usuario' => self::ID_USUARIO,
                ]);
            }
        }
    }
}
