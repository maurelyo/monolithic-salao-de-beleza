<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterQueueSmsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tb_queue_sms', function (Blueprint $table) {
            $table->uuid('id_evento');
            $table->foreign('id_evento')->references('id_evento')->on('tb_evento');
            $table->dropColumn('id_cliente');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tb_queue_sms', function (Blueprint $table) {
            $table->uuid('id_cliente');
            $table->foreign('id_cliente')->references('id_cliente')->on('tb_cliente');
            $table->dropColumn('id_evento');
        });
    }
}
