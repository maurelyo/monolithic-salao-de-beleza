<?php

namespace App\Domain;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

/**
 * Class ComandaEntity
 * @package App
 */
class ComandaEntity extends Model
{
    use Uuids;
    use Notifiable;

    /**
     * @var string
     */
    protected $table = 'tb_comanda';

    /**
     * @var string
     */
    protected $primaryKey = 'id_comanda';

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
        'id_caixa', 'id_cliente', 'vl_total', 'vl_pago', 'vl_troco', 'in_ativo', 'in_pago', 'in_pago_cartao', 'id_usuario',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function caixa()
    {
        return $this->hasOne('App\Domain\CaixaEntity', 'id_caixa');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function cliente()
    {
        return $this->hasOne('App\Domain\ClienteEntity', 'id_cliente');
    }
}
