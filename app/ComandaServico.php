<?php

namespace App;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * Class ComandaServico
 * @package App
 */
class ComandaServico extends Model
{
    use Uuids;
    use Notifiable;
    use HasRoles;

    /**
     * @var string
     */
    protected $table = 'tb_comanda_servico';

    /**
     * @var string
     */
    protected $primaryKey = 'id_comanda_servico';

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
        'id_comanda', 'id_servico', 'id_profissional', 'vl_venda', 'vl_venda_cartao', 'nu_quantidade', 'id_usuario'
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function comanda()
    {
        return $this->hasOne('App\Comanda', 'id_comanda');
    }
}
