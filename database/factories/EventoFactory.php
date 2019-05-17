<?php

use App\Domain\EventoEntity;
use Faker\Generator as Faker;

$factory->define(EventoEntity::class, function (Faker $faker) {
    $date = now();
    $dateFinal = clone $date;
    $dateFinal->add(new DateInterval('PT30M'));
    return [
        'id_evento' => uniqid(),
        'id_cliente' => uniqid(),
        'id_profissional' => uniqid(),
        'id_servico' => uniqid(),
        'dt_inicial' => $date,
        'dt_final' => $dateFinal,
        'in_ativo' => true,
    ];
});
