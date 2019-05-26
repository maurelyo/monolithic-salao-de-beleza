<?php

namespace App\Domain;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class ComandaProdutoEntity extends Model
{
    use Uuids;
    use Notifiable;

    /**
     * @var string
     */
    protected $table = 'tb_comanda_produto';

    /**
     * @var string
     */
    protected $primaryKey = 'id_comanda_produto';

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
        'id_comanda', 'id_produto', 'vl_venda', 'vl_venda_cartao', 'nu_quantidade', 'id_usuario',
        'nu_desconto_promocional'
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function comanda()
    {
        return $this->hasOne('App\Domain\ComandaEntity', 'id_comanda');
    }
}
