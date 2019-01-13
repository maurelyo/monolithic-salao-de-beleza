<?php

namespace App\Validator;


use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Class AbstractValidator
 * @package App\Validator
 */
abstract class AbstractValidator extends  Validator
{
    /**
     * Verifica se o valor informado é uma data válida
     *
     * @param string $attribute
     * @param string $date
     */
    protected function isValidDate(string $attribute, string $date): void
    {
        $boolean = \DateTime::createFromFormat('dd/mm/Y', $date);
        if (!$boolean) {
            $exception = ValidationException::withMessages([
                $attribute => 'Favor informar uma data válida'
            ]);
            throw $exception;
        }
    }

}