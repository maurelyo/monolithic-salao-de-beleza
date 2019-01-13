<?php
/**
 * Created by PhpStorm.
 * User: maurelyo
 * Date: 13/01/19
 * Time: 19:50
 */

namespace App\Validator;

/**
 * Class ClienteValidator
 * @package App\Validator
 */
class ClienteValidator extends AbstractValidator
{
    /**
     * @param string $date
     */
    public function dtNascimentoIsValid(string $date)
    {
        $this->isValidDate('dt_nascimento', $date);
    }
}