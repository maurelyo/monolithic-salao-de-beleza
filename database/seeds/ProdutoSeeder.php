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
            ['no_produto' =>'Alicates para cutículas', 'vl_venda' => 2.5, 'vl_venda_cartao' => 3],
            ['no_produto' =>'Tesourinhas', 'vl_venda' => 2.5, 'vl_venda_cartao' => 3],
            ['no_produto' =>'Alicate de cortar unhas', 'vl_venda' => 2.5, 'vl_venda_cartao' => 3],
            ['no_produto' =>'Cortador de unhas', 'vl_venda' => 2.5, 'vl_venda_cartao' => 3],
            ['no_produto' =>'Espátulas', 'vl_venda' => 2.5, 'vl_venda_cartao' => 3],
            ['no_produto' =>'Curetas', 'vl_venda' => 2.5, 'vl_venda_cartao' => 3],
            ['no_produto' =>'Borrifadores', 'vl_venda' => 2.5, 'vl_venda_cartao' => 3],
            ['no_produto' =>'Álcool 70', 'vl_venda' => 2.5, 'vl_venda_cartao' => 3],
            ['no_produto' =>'Porta-acetona', 'vl_venda' => 2.5, 'vl_venda_cartao' => 3],
            ['no_produto' =>'Acetona (500 ml)', 'vl_venda' => 2.5, 'vl_venda_cartao' => 3],
            ['no_produto' =>'Algodão (500 g)', 'vl_venda' => 2.5, 'vl_venda_cartao' => 3],
            ['no_produto' =>'Recipiente para algodão', 'vl_venda' => 2.5, 'vl_venda_cartao' => 3],
            ['no_produto' =>'Creme emoliente para cutículas', 'vl_venda' => 2.5, 'vl_venda_cartao' => 3],
            ['no_produto' =>'Creme esfoliante para os pés', 'vl_venda' => 2.5, 'vl_venda_cartao' => 3],
            ['no_produto' =>'Pacote (144 unidades) de lixa', 'vl_venda' => 2.5, 'vl_venda_cartao' => 3],
            ['no_produto' =>'Pacote (100 unidades) de palito de laranjeira', 'vl_venda' => 2.5, 'vl_venda_cartao' => 3],
            ['no_produto' =>'Caixa de máscara', 'vl_venda' => 2.5, 'vl_venda_cartao' => 3],
        ];
        foreach ($array as $key => $value) {
            DB::table('tb_produto')->insert(
                array_merge(
                    ['id_produto' => Uuid::generate()->string, 'co_produto' => $key, 'created_at' => new DateTime(),
                        'updated_at' => new DateTime()],
                    $value
                )
            );
        }
    }
}
