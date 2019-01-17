<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateClientesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_cliente', function (Blueprint $table) {
            $table->uuid('id_cliente');
            $table->primary('id_cliente');
            $table->string('no_cliente', 200)->unique();
            $table->date('dt_nascimento');
            $table->string('no_email', 150)->unique()->nullable();
            $table->string('nu_telefone', 15);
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
        Schema::dropIfExists('tb_cliente');
    }
}
