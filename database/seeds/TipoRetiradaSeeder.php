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
            ['id_tipo_retirada' => '594dd660-1f1e-11e9-ac57-e3843604ff81', 'no_tipo_retirada' => 'Vale - Profissional'],
            ['id_tipo_retirada' => '594f38a0-1f1e-11e9-be6f-737dd34006cf', 'no_tipo_retirada' => 'Outros'],
        ];
        foreach ($array as $value) {
            DB::table('tb_tipo_retirada')->insert($value);
        }
    }
}
