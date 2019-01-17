<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTipoRetiradasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_tipo_retirada', function (Blueprint $table) {
            $table->uuid('id_tipo_retirada');
            $table->primary('id_tipo_retirada');
            $table->string('no_tipo_retirada', 100)->unique();
            $table->boolean('in_ativo')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tb_tipo_retirada');
    }
}
