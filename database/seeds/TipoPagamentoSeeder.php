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
            ['id_tipo_pagamento' => '5e4024a0-1f1e-11e9-8698-b5fc957293b1', 'no_tipo_pagamento' => 'Dinheiro'],
            ['id_tipo_pagamento' => '5e414f90-1f1e-11e9-9f00-055d4c49c992', 'no_tipo_pagamento' => 'Cartão de Débito'],
            ['id_tipo_pagamento' => '5e41bd40-1f1e-11e9-9566-6f378dcef533', 'no_tipo_pagamento' => 'Cartão de Crédito'],
            ['id_tipo_pagamento' => '5e4210c0-1f1e-11e9-9e45-f7030058b498', 'no_tipo_pagamento' => 'Transferência Bancária'],
        ];
        foreach ($array as $value) {
            DB::table('tb_tipo_pagamento')->insert($value);
        }
    }
}
