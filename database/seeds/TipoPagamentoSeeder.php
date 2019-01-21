<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Webpatser\Uuid\Uuid;

class TipoPagamentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * @throws Exception
     */
    public function run()
    {
        $array = [
            'Dinheiro',
            'Cartão de Débito',
            'Cartão de Crédito',
            'Transferência Bancária'
        ];
        foreach ($array as $value) {
            DB::table('tb_tipo_pagamento')->insert(
                ['id_tipo_pagamento' => Uuid::generate()->string, 'no_tipo_pagamento' => $value]
            );
        }
    }
}
