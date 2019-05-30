<?php

namespace App\Domain;

use App\Traits\Uuids;
use DateTime;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

/**
 * Class ProfissionalEntity
 * @package App
 */
class ProfissionalEntity extends Model
{
    use Uuids;
    use Notifiable;

    /**
     * @var string
     */
    protected $table = 'tb_profissional';

    /**
     * @var string
     */
    protected $primaryKey = 'id_profissional';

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
        'co_cnpj', 'dt_nascimento', 'nu_telefone', 'tx_foto', 'in_ativo', 'id_usuario',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function usuario()
    {
        return $this->hasOne('App\Domain\UsuarioEntity', 'id', 'id_usuario');
    }

    /**
     * @return string
     * @throws \Exception
     */
    public function getDtNascimento()
    {
        $date = new DateTime($this->dt_nascimento);
        return $date->format('d-m-Y');
    }
}
