<?php

namespace App;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Produto
 * @package App
 */
class Produto extends Model
{
    use Uuids;

    /**
     * @var string
     */
    protected $table = 'tb_produto';

    /**
     * @var string
     */
    protected $primaryKey = 'id_produto';

    /**
     * @var bool
     */
    public $incrementing = false;

    /**
     * @var string
     */
    protected $keyType = 'string';
}
