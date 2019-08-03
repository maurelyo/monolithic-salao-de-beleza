<?php

namespace App\Domain;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

/**
 * Class HistoricoEventoEntity
 * @package App\Domain
 */
class HistoricoEventoEntity extends Model
{
    use Uuids;
    use Notifiable;

    /**
     * @var string
     */
    protected $table = 'tb_historico_evento';

    /**
     * @var string
     */
    protected $primaryKey = 'id_historico_evento';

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
        'id_evento', 'id_cliente', 'id_profissional', 'id_servico', 'dt_inicial', 'dt_final', 'in_ativo', 'id_usuario',
        'in_confirmado'
    ];
}
