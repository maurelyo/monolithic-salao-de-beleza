<?php

namespace App\Domain;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;

class TipoPagamentoEntity extends Model
{
    use Uuids;

    const ID_CARTAO_DEBITO = '5e414f90-1f1e-11e9-9f00-055d4c49c992';
    const ID_CARTAO_CREDITO = '5e41bd40-1f1e-11e9-9566-6f378dcef533';
    const ID_DINHEIRO = '5e4024a0-1f1e-11e9-8698-b5fc957293b1';
    const ID_TRANSFERENCIA = '5e4210c0-1f1e-11e9-9e45-f7030058b498';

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
