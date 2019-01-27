<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateComandasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_comanda', function (Blueprint $table) {
            $table->uuid('id_comanda');
            $table->primary('id_comanda');
            $table->uuid('id_caixa');
            $table->uuid('id_cliente');
            $table->float('vl_total')->nullable();
            $table->float('vl_pago')->nullable();
            $table->float('vl_troco')->nullable();
            $table->boolean('in_ativo')->default(true);
            $table->boolean('in_pago')->default(false);
            $table->boolean('in_pago_cartao')->nullable()->default(null);
            $table->integer('id_usuario');
            $table->foreign('id_caixa')->references('id_caixa')->on('tb_caixa');
            $table->foreign('id_cliente')->references('id_cliente')->on('tb_cliente');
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
        Schema::dropIfExists('tb_comanda');
    }
}
