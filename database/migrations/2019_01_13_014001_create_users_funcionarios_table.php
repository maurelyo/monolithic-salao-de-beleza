<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersFuncionariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users_funcionario', function (Blueprint $table) {
            $table->increments('id_users_funcionario');
            $table->integer('id_users');
            $table->uuid('id_profissional');
            $table->foreign('id_users')->references('id')->on('users');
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
        Schema::dropIfExists('users_funcionario');
    }
}
