<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterClientesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tb_cliente', function (Blueprint $table) {
            $table->dropUnique('tb_cliente_no_cliente_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tb_cliente', function (Blueprint $table) {
            $table->string('no_cliente', 200)->unique()->change();
        });
    }
}
