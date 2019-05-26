<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHistoricoSmsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_historico_sms', function (Blueprint $table) {
            $table->uuid('id_historico_sms');
            $table->primary('id_historico_sms');
            $table->string('nu_telefone', 13);
            $table->timestamp('dt_cadastro');
            $table->timestamp('dt_envio')->nullable();
            $table->timestamp('dt_confirmacao')->nullable();
            $table->integer('id_campanha')->nullable();
            $table->integer('id_membro')->nullable();
            $table->string('no_cliente', 50)->nullable();
            $table->string('no_sistema', 50)->nullable();
            $table->string('dt_dia_agendamento', 5)->nullable();
            $table->string('dt_hora_agendamento', 5)->nullable();
            $table->boolean('in_resposta_recebida')->default(false);
            $table->string('ds_observacao', 200)->nullable();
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
