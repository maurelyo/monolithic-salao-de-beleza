<?php

namespace App;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

/**
 * Class Caixa
 * @package App
 */
class Caixa extends Model
{
    use Uuids;
    use Notifiable;

    /**
     * @var string
     */
    protected $table = 'tb_caixa';

    /**
     * @var string
     */
    protected $primaryKey = 'id_caixa';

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
        'vl_inicial', 'vl_final', 'dt_fechamento', 'ds_observacao', 'in_ativo', 'id_usuario',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function user()
    {
        return $this->hasOne('App\User', 'id', 'id_usuario');
    }
}
