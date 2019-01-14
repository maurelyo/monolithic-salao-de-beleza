<?php

namespace App\Validator;

/**
 * Class BusinessValidator
 * @package App\Validator
 */
class BusinessValidator extends AbstractValidator
{
    /**
     * @param string $date
     * @throws \Illuminate\Validation\ValidationException
     */
    public function dtNascimentoIsValid(string $date)
    {
        $this->isValidDate('dt_nascimento', $date);
    }
}