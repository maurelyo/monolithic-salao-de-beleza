<?php

namespace App;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Evento extends Model
{
    use Uuids;
    use Notifiable;

    /**
     * @var string
     */
    protected $table = 'tb_evento';

    /**
     * @var string
     */
    protected $primaryKey = 'id_evento';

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
        'id_cliente', 'id_profissional', 'id_servico', 'dt_inicial', 'dt_final', 'in_ativo', 'id_usuario',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function profissional()
    {
        return $this->hasOne('App\Profissional', 'id_profissional', 'id_profissional');
    }
}
