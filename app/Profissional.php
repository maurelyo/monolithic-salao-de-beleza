<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Profissional
 * @package App
 */
class Profissional extends Model
{
    use Uuids;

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
}
