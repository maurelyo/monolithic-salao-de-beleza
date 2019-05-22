<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class DropQueueSmsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('tb_queue_sms');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('tb_queue_sms', function (Blueprint $table) {
            $table->uuid('id_queue_sms');
            $table->uuid('id_evento');
            $table->foreign('id_evento')->references('id_evento')->on('tb_evento');
            $table->timestamp('dt_execucao')->nullable();
            $table->timestamps();
        });
    }
}
