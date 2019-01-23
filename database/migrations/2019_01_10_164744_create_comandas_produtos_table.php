<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateComandasProdutosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_comanda_produto', function (Blueprint $table) {
            $table->uuid('id_comanda_produto');
            $table->primary('id_comanda_produto');
            $table->uuid('id_comanda');
            $table->uuid('id_produto');
            $table->float('vl_venda');
            $table->float('vl_venda_cartao');
            $table->integer('nu_quantidade');
            $table->integer('id_usuario');
            $table->foreign('id_comanda')->references('id_comanda')->on('tb_comanda');
            $table->foreign('id_produto')->references('id_produto')->on('tb_produto');
            $table->foreign('id_usuario')->references('id')->on('users');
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
        Schema::dropIfExists('tb_comanda_produto');
    }
}
