<?php

namespace App\Domain;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

/**
 * Class CaixaEntity
 * @package App
 */
class CaixaEntity extends Model
{
    use Uuids;
    use Notifiable;

    /**
     * @var string
     */
    protected $table = 'tb_caixa';

    /**
     * @var string
     */
    protected $primaryKey = 'id_caixa';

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
        'vl_inicial', 'vl_final', 'dt_fechamento', 'ds_observacao', 'in_ativo', 'id_usuario',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function user()
    {
        return $this->hasOne('App\Domain\UsuarioEntity', 'id', 'id_usuario');
    }

    /**
     * Informa se o registro ainda esta aberto
     * @return bool
     */
    public function isAberto(): bool
    {
        return is_null($this->dt_fechamento) && $this->in_ativo;
    }

    /**
     * Informa se o registro ainda esta aberto
     * @return bool
     */
    public function hasComandaAberta(): bool
    {
        return ComandaEntity::where(['id_caixa' => $this->id_caixa, 'in_pago' => false])->count() > 0;
    }
}
