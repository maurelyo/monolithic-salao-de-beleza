<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHistoricoEventoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_historico_evento', function (Blueprint $table) {
            $table->uuid('id_historico_evento');
            $table->primary('id_historico_evento');
            $table->uuid('id_evento');
            $table->foreign('id_evento')->references('id_evento')->on('tb_evento');
            $table->uuid('id_cliente');
            $table->foreign('id_cliente')->references('id_cliente')->on('tb_cliente');
            $table->uuid('id_profissional');
            $table->foreign('id_profissional')->references('id_profissional')->on('tb_profissional');
            $table->uuid('id_servico');
            $table->foreign('id_servico')->references('id_servico')->on('tb_servico');
            $table->timestamp('dt_inicial');
            $table->timestamp('dt_final');
            $table->boolean('in_ativo');
            $table->integer('id_usuario');
            $table->foreign('id_usuario')->references('id')->on('users');
            $table->timestamps();
            $table->boolean('in_confirmado')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tb_historico_sms');
    }
}
