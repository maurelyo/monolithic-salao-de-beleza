<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Comanda
 * @package App
 */
class Comanda extends Model
{
    use Uuids;

    /**
     * @var string
     */
    protected $table = 'tb_comanda';

    /**
     * @var string
     */
    protected $primaryKey = 'id_comanda';

    /**
     * @var bool
     */
    public $incrementing = false;

    /**
     * @var string
     */
    protected $keyType = 'string';
}
