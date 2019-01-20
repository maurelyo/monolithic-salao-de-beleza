<?php

namespace App;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * Class Servico
 * @package App
 */
class Servico extends Model
{
    use Uuids;
    use Notifiable;
    use HasRoles;

    /**
     * @var string
     */
    protected $table = 'tb_servico';

    /**
     * @var string
     */
    protected $primaryKey = 'id_servico';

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
        'no_servico', 'vl_venda', 'vl_venda_cartao', 'nu_desconto_promocional', 'nu_duracao_aproximada',
        'nu_comissao_percentual', 'ds_observacao', 'in_ativo',
    ];
}
