<?php

namespace App;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * Class Produto
 * @package App
 */
class Produto extends Model
{
    use Uuids;
    use Notifiable;
    use HasRoles;

    /**
     * @var string
     */
    protected $table = 'tb_produto';

    /**
     * @var string
     */
    protected $primaryKey = 'id_produto';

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
        'co_produto', 'no_produto', 'vl_custo', 'vl_venda', 'vl_venda_cartao',
        'nu_desconto_promocional', 'ds_observacao', 'in_ativo',
    ];
}
