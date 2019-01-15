<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateComandasPagamentosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_comanda_pagamento', function (Blueprint $table) {
            $table->uuid('id_comanda_pagamento');
            $table->primary('id_comanda_pagamento');
            $table->uuid('id_comanda');
            $table->uuid('id_tipo_pagamento');
            $table->float('vl_pagamento');
            $table->integer('id_usuario');
            $table->foreign('id_comanda')->references('id_comanda')->on('tb_comanda');
            $table->foreign('id_tipo_pagamento')->references('id_tipo_pagamento')->on('tb_tipo_pagamento');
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
        Schema::dropIfExists('tb_comanda_pagamento');
    }
}
