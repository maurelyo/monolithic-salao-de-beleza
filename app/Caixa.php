<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Caixa
 * @package App
 */
class Caixa extends Model
{
    use Uuids;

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
}
