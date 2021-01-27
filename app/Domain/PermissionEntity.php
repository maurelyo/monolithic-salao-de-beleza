<?php

namespace App\Domain;

use Illuminate\Database\Eloquent\Model;

class PermissionEntity extends Model
{

    /**
     * @var string
     */
    protected $table = 'permissions';

    /**
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'name', 'guard_name', 'route', 'alias', 'verb',
    ];
}
