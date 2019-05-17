<?php

use App\Domain\ClienteEntity;
use Faker\Generator as Faker;

$factory->define(ClienteEntity::class, function (Faker $faker) {
    return [
        'id_cliente' => uniqid(),
        'no_cliente' => $faker->name,
        'no_email' => $faker->safeEmail,
        'nu_telefone' => $faker->phoneNumber,
        'in_ativo' => true,
    ];
});
