<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTipoPagamentosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_tipo_pagamento', function (Blueprint $table) {
            $table->uuid('id_tipo_pagamento');
            $table->primary('id_tipo_pagamento');
            $table->string('no_tipo_pagamento', 100);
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
        Schema::dropIfExists('tb_tipo_pagamento');
    }
}
