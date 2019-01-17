<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Webpatser\Uuid\Uuid;

class ProdutoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @throws Exception
     */
    public function run()
    {
        $array = [
//            ['co_produto', 'no_produto' =>'Joínha', 'vl_venda' => 2.5, 'vl_venda_cartao' => 2.5],
        ];
        foreach ($array as $value) {
            DB::table('tb_produto')->insert(
                array_merge(['id_produto' => Uuid::generate()->string], $value)
            );
        }
    }
}
