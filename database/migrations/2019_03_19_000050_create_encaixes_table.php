<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEncaixesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_encaixe', function (Blueprint $table) {
            $table->uuid('id_encaixe');
            $table->primary('id_encaixe');
            $table->uuid('id_cliente');
            $table->foreign('id_cliente')->references('id_cliente')->on('tb_cliente');
            $table->uuid('id_profissional')->nullable();
            $table->boolean('in_profissional_flexivel')->nullable()->default(true);
            $table->foreign('id_profissional')->references('id_profissional')->on('tb_profissional');
            $table->uuid('id_servico');
            $table->foreign('id_servico')->references('id_servico')->on('tb_servico');
            $table->timestamp('dt_encaixe')->nullable();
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
        Schema::dropIfExists('tb_encaixe');
    }
}
