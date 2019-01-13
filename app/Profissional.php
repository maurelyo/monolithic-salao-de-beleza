<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * Class Profissional
 * @package App
 */
class Profissional extends Model
{
    use Uuids;
    use Notifiable;
    use HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'co_cnpj', 'dt_nascimento', 'nu_telefone', 'tx_foto', 'in_ativo', 'id_usuario',
    ];

    /**
     * @var string
     */
    protected $table = 'tb_profissional';

    /**
     * @var string
     */
    protected $primaryKey = 'id_profissional';

    /**
     * @var bool
     */
    public $incrementing = false;

    /**
     * @var string
     */
    protected $keyType = 'string';
}
