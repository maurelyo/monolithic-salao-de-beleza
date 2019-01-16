<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Webpatser\Uuid\Uuid;

class TipoRetiradaSeeder extends Seeder
{
    /**
     * @throws Exception
     */
    public function run()
    {
        $array = [
            'Vale - Profissional',
            'Outros',
        ];
        foreach ($array as $value) {
            DB::table('tb_tipo_retirada')->insert(
                ['id_tipo_retirada' => Uuid::generate()->string, 'no_tipo_retirada' => $value]
            );
        }
    }
}
