<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProdutosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_produto', function (Blueprint $table) {
            $table->uuid('id_produto');
            $table->primary('id_produto');
            $table->string('co_produto', 20)->nullable()->unique();
            $table->string('no_produto', 200)->unique();
            $table->float('vl_custo')->nullable();
            $table->float('vl_venda');
            $table->float('vl_venda_cartao');
            $table->integer('nu_desconto_promocional')->nullable();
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
        Schema::dropIfExists('tb_produto');
    }
}
