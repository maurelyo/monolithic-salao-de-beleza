<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddComissaoDescontoColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tb_comanda_servico', function (Blueprint $table) {
            $table->integer('nu_comissao_percentual')->default(30);
            $table->integer('nu_desconto_promocional')->default(0);
        });
        Schema::table('tb_comanda_produto', function (Blueprint $table) {
            $table->integer('nu_comissao_percentual')->default(30);
            $table->integer('nu_desconto_promocional')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tb_comanda_servico', function (Blueprint $table) {
            $table->dropColumn('nu_comissao_percentual');
            $table->dropColumn('nu_desconto_promocional');
        });
        Schema::table('tb_comanda_produto', function (Blueprint $table) {
            $table->dropColumn('nu_comissao_percentual');
            $table->dropColumn('nu_desconto_promocional');
        });
    }
}
