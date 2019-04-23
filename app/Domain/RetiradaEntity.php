<?php

namespace App\Domain;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class RetiradaEntity extends Model
{
    use Uuids;
    use Notifiable;

    /**
     * @var string
     */
    protected $table = 'tb_retirada';

    /**
     * @var string
     */
    protected $primaryKey = 'id_retirada';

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
        'id_caixa', 'id_tipo_retirada', 'id_profissional', 'id_produto', 'vl_total', 'ds_observacao', 'in_ativo',
        'id_usuario'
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
    public function tipoRetirada()
    {
        return $this->hasOne('App\Domain\TipoRetiradaEntity', 'id_tipo_retirada');
    }

    /**
     * @return string
     */
    public function getVlTotal()
    {
        return number_format($this->vl_total, 2, '', '');
    }
}
