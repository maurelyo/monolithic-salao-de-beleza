<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFuncionariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_funcionario', function (Blueprint $table) {
            $table->uuid('id_funcionario');
            $table->primary('id_funcionario');
            $table->string('co_cnpj', 18);
            $table->string('no_funcionario', 200);
            $table->date('dt_nascimento');
            $table->string('no_email', 150);
            $table->string('nu_telefone', 14);
            $table->text('tx_foto')->nullable();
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
        Schema::dropIfExists('tb_funcionario');
    }
}
