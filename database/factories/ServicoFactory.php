<?php

use App\Domain\ServicoEntity;
use Faker\Generator as Faker;

$factory->define(ServicoEntity::class, function (Faker $faker) {
    return [
        'id_servico' => uniqid(),
        'no_servico' => \Illuminate\Support\Str::random(),
        'vl_venda' => 15.99,
        'vl_venda_cartao' => 19.99,
        'nu_comissao_percentual' => 30,
        'ds_observacao' => $faker->address,
        'in_ativo' => true,
    ];
});
