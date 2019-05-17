<?php

use App\Domain\ProfissionalEntity;
use Faker\Generator as Faker;

$factory->define(ProfissionalEntity::class, function (Faker $faker) {
    return [
        'id_profissional' => uniqid(),
        'co_cnpj' => '19.311.254/0001-59',
        'dt_nascimento' => now(),
        'nu_telefone' => $faker->phoneNumber,
        'in_ativo' => true,
    ];
});
