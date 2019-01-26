<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Webpatser\Uuid\Uuid;

class ServicoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @throws Exception
     */
    public function run()
    {
        $array = [
            ['no_servico' =>'Unha - pé e mão', 'vl_venda' => 40, 'vl_venda_cartao' => 45, 'nu_duracao_aproximada' => 60, 'nu_comissao_percentual' => 30],
            ['no_servico' =>'Unha - somente Mão', 'vl_venda' => 20, 'vl_venda_cartao' => 25, 'nu_duracao_aproximada' => 30, 'nu_comissao_percentual' => 30],
            ['no_servico' =>'Unha - somente Pé', 'vl_venda' => 20, 'vl_venda_cartao' => 25, 'nu_duracao_aproximada' => 30, 'nu_comissao_percentual' => 30],
            ['no_servico' =>'Cutícula', 'vl_venda' => 20, 'vl_venda_cartao' => 20, 'nu_duracao_aproximada' => 15, 'nu_comissao_percentual' => 30],
            ['no_servico' =>'Alongamento - primeira vez', 'vl_venda' => 160, 'vl_venda_cartao' => 180, 'nu_duracao_aproximada' => 120, 'nu_comissao_percentual' => 30],
            ['no_servico' =>'Alongamento - manutenção', 'vl_venda' => 80, 'vl_venda_cartao' => 100, 'nu_duracao_aproximada' => 120, 'nu_comissao_percentual' => 30],
            ['no_servico' =>'Alongamento - vinda de outro profissional', 'vl_venda' => 100, 'vl_venda_cartao' => 120, 'nu_duracao_aproximada' => 120, 'nu_comissao_percentual' => 30],
            ['no_servico' =>'Unha quebrada - fora da manutenção', 'vl_venda' => 15, 'vl_venda_cartao' => 20, 'nu_duracao_aproximada' => 20, 'nu_comissao_percentual' => 30],
            ['no_servico' =>'Unha quebrada - dia de manutenção', 'vl_venda' => 5, 'vl_venda_cartao' => 5, 'nu_duracao_aproximada' => 2, 'nu_comissao_percentual' => 30],
            ['no_servico' =>'Joínha', 'vl_venda' => 2.5, 'vl_venda_cartao' => 2.5, 'nu_duracao_aproximada' => 2, 'nu_comissao_percentual' => 100],
        ];
        foreach ($array as $value) {
            DB::table('tb_servico')->insert(
                array_merge(['id_servico' => Uuid::generate()->string, 'created_at' => new DateTime(),
                    'updated_at' => new DateTime()], $value)
            );
        }
    }
}
