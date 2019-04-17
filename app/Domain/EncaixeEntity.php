<?php

namespace App\Domain;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class EncaixeEntity extends Model
{
    use Uuids;
    use Notifiable;

    /**
     * @var string
     */
    protected $table = 'tb_encaixe';

    /**
     * @var string
     */
    protected $primaryKey = 'id_encaixe';

    /**
     * @var bool
     */
    public $incrementing = false;

    /**
     * @var string
     */
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id_cliente', 'id_profissional', 'in_profissional_flexivel', 'id_servico', 'dt_encaixe', 'in_ativo', 'id_usuario',
    ];
}
