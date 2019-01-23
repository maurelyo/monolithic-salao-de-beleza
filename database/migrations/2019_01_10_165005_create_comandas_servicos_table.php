<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateComandasServicosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_comanda_servico', function (Blueprint $table) {
            $table->uuid('id_comanda_servico');
            $table->primary('id_comanda_servico');
            $table->uuid('id_comanda');
            $table->uuid('id_servico');
            $table->uuid('id_profissional');
            $table->float('vl_venda');
            $table->float('vl_venda_cartao');
            $table->integer('nu_quantidade');
            $table->integer('id_usuario');
            $table->foreign('id_comanda')->references('id_comanda')->on('tb_comanda');
            $table->foreign('id_servico')->references('id_servico')->on('tb_servico');
            $table->foreign('id_profissional')->references('id_profissional')->on('tb_profissional');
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
        Schema::dropIfExists('tb_comanda_servico');
    }
}
