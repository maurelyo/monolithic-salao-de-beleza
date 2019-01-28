<?php

namespace App;

use App\Traits\Uuids;
use DateTime;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * Class Cliente
 * @package App
 */
class Cliente extends Model
{
    use Uuids;
    use Notifiable;
    use HasRoles;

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
        'no_cliente', 'dt_nascimento', 'no_email', 'nu_telefone', 'tx_foto', 'in_ativo'
    ];

    /**
     * @return string
     */
    public function getDtNascimento()
    {
        $date = new DateTime($this->dt_nascimento);
        return $date->format('d-m-Y');
    }
}
