<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterPermissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::rename('model_has_roles', 'tb_usuario_perfil');
        Schema::rename('model_has_permissions', 'tb_usuario_funcionalidade');
        Schema::rename('permissions', 'tb_funcionalidade');
        Schema::rename('role_has_permissions', 'tb_perfil_funcionalidade');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::rename('tb_usuario_perfil', 'model_has_roles');
        Schema::rename('tb_usuario_funcionalidade', 'model_has_permissions');
        Schema::rename('tb_funcionalidade', 'permissions');
        Schema::rename('tb_perfil_funcionalidade', 'role_has_permissions');
    }
}
