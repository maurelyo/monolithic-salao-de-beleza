<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateServicosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_servico', function (Blueprint $table) {
            $table->uuid('id_servico');
            $table->primary('id_servico');
            $table->string('no_servico', 200)->unique();
            $table->boolean('in_manutencao')->default(false);
            $table->float('vl_venda');
            $table->float('vl_venda_cartao');
            $table->integer('nu_desconto_promocional')->nullable();
            $table->integer('nu_duracao_aproximada')->nullable();
            $table->integer('nu_comissao_percentual')->nullable();
            $table->text('ds_observacao')->nullable();
            $table->boolean('in_ativo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tb_servico');
    }
}
