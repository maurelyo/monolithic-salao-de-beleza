<?php

namespace App;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;

class TipoRetirada extends Model
{
    use Uuids;

    /**
     * @var string
     */
    protected $table = 'tb_tipo_retirada';

    /**
     * @var string
     */
    protected $primaryKey = 'id_tipo_retirada';

    /**
     * @var bool
     */
    public $incrementing = false;

    /**
     * @var string
     */
    protected $keyType = 'string';
}
