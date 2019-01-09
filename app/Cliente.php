<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Cliente
 * @package App
 */
class Cliente extends Model
{
    use Uuids;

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
}
