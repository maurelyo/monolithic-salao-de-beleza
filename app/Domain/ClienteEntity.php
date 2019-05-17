<?php

namespace App\Domain;

use App\Traits\Uuids;
use DateTime;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

/**
 * Class ClienteEntity
 * @package App
 */
class ClienteEntity extends Model
{
    use Uuids;
    use Notifiable;

    /**
     * @var string
     */
    protected $table = 'tb_cliente';

    /**
     * @var string
     */
    protected $primaryKey = 'id_cliente';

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
        'no_cliente', 'dt_nascimento', 'no_email', 'nu_telefone', 'tx_foto', 'in_ativo', 'id_usuario', 'in_aceita_sms'
    ];

    /**
     * @return string
     * @throws \Exception
     */
    public function getDtNascimento()
    {
        if (isset($this->dt_nascimento) && !empty($this->dt_nascimento)) {
            $date = new DateTime($this->dt_nascimento);
            return $date->format('d-m-Y');
        }
    }
}
