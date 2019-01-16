<?php

namespace App;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;

class TipoPagamento extends Model
{
    use Uuids;

    /**
     * @var string
     */
    protected $table = 'tb_tipo_pagamento';

    /**
     * @var string
     */
    protected $primaryKey = 'id_tipo_pagamento';

    /**
     * @var bool
     */
    public $incrementing = false;

    /**
     * @var string
     */
    protected $keyType = 'string';
}
