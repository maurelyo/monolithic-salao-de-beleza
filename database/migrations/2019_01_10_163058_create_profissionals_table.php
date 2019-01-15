<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProfissionalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_profissional', function (Blueprint $table) {
            $table->uuid('id_profissional');
            $table->primary('id_profissional');
            $table->integer('id_usuario');
            $table->string('co_cnpj', 18)->nullable();
            $table->date('dt_nascimento');
            $table->string('nu_telefone', 15);
            $table->text('tx_foto')->nullable();
            $table->boolean('in_ativo')->default(true);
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
        Schema::dropIfExists('tb_profissional');
    }
}
