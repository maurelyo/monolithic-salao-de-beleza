<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRetiradasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_retirada', function (Blueprint $table) {
            $table->uuid('id_retirada');
            $table->primary('id_retirada');
            $table->uuid('id_caixa');
            $table->uuid('id_tipo_retirada');
            $table->uuid('id_profissional')->nullable();
            $table->uuid('id_produto')->nullable();
            $table->float('vl_total');
            $table->text('ds_observacao')->nullable();
            $table->boolean('in_ativo')->default(true);
            $table->integer('id_usuario');
            $table->foreign('id_caixa')->references('id_caixa')->on('tb_caixa');
            $table->foreign('id_usuario')->references('id')->on('users');
            $table->foreign('id_tipo_retirada')->references('id_tipo_retirada')->on('tb_tipo_retirada');
            $table->foreign('id_profissional')->references('id_profissional')->on('tb_profissional');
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
        Schema::dropIfExists('tb_retirada');
    }
}
