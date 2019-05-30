<?php

namespace App\Domain;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;

class HistoricoSmsEntity extends Model
{
    use Uuids;

    /**
     * @var string
     */
    protected $table = 'tb_historico_sms';

    /**
     * @var string
     */
    protected $primaryKey = 'id_historico_sms';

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
        'nu_telefone', 'id_campanha', 'id_membro', 'no_cliente', 'no_sistema', 'dt_dia_agendamento', 'dt_hora_agendamento',
        'dt_cadastro', 'dt_envio', 'dt_confirmacao', 'in_resposta_recebida',
    ];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;
}
