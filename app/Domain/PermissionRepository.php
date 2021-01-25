<?php


namespace App\Domain;


use Illuminate\Support\Facades\DB;

/**
 * Class PermissionRepository
 * @package Domain
 */
class PermissionRepository
{
    public static function getRolePermissions(string $role)
    {
        return DB::table('permissions as p')
            ->select(
                'p.name',
                'p.guard_name',
                'p.route',
                'p.alias',
                'p.verb',
            )
            ->join('role_has_permissions as rp', 'p.id', '=', 'rp.permission_id')
            ->join('roles as r', 'r.id', '=', 'rp.role_id')
            ->where('r.name', $role)
            ->get();
    }
}
