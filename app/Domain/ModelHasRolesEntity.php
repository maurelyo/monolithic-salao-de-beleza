<?php

namespace App\Domain;

use Illuminate\Database\Eloquent\Model;

class ModelHasRolesEntity extends Model
{
    const MODEL_TYPE = 'App\Domain\UsuarioEntity';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'role_id', 'model_type', 'model_id',
    ];
}
