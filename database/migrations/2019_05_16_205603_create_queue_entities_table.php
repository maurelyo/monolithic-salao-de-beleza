<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateQueueEntitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_queue_sms', function (Blueprint $table) {
            $table->uuid('id_queue_sms');
            $table->uuid('id_cliente');
            $table->foreign('id_cliente')->references('id_cliente')->on('tb_cliente');
            $table->timestamp('dt_execucao')->nullable();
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
        Schema::dropIfExists('tb_queue_sms');
    }
}
