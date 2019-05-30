<?php

namespace App\Domain;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

/**
 * Class QueueSMSEntity
 * @package App\Domain
 */
class QueueSMSEntity extends Model
{
    use Uuids;
    use Notifiable;

    /**
     * @var string
     */
    protected $table = 'tb_queue_sms';

    /**
     * @var string
     */
    protected $primaryKey = 'id_queue_sms';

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
        'dt_execucao', 'id_cliente'
    ];
}
