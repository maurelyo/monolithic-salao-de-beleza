<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Funcionario
 * @package App
 */
class Funcionario extends Model
{
    use Uuids;

    /**
     * @var string
     */
    protected $table = 'tb_funcionario';

    /**
     * @var string
     */
    protected $primaryKey = 'id_funcionario';

    /**
     * @var bool
     */
    public $incrementing = false;

    /**
     * @var string
     */
    protected $keyType = 'string';
}
