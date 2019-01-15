<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCaixasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_caixa', function (Blueprint $table) {
            $table->uuid('id_caixa');
            $table->primary('id_caixa');
            $table->float('vl_inicial');
            $table->float('vl_final')->nullable();
            $table->timestamp('dt_fechamento')->nullable();
            $table->text('ds_observacao')->nullable();
            $table->boolean('in_ativo')->default(true);
            $table->integer('id_usuario');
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
        Schema::dropIfExists('tb_caixa');
    }
}
