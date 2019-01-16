<?php

namespace App;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Servico
 * @package App
 */
class Servico extends Model
{
    use Uuids;

    /**
     * @var string
     */
    protected $table = 'tb_servico';

    /**
     * @var string
     */
    protected $primaryKey = 'id_servico';

    /**
     * @var bool
     */
    public $incrementing = false;

    /**
     * @var string
     */
    protected $keyType = 'string';
}
