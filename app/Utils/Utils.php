<?php

namespace App\Utils;

/**
 * Class Utils
 * @package App\Utils
 */
class Utils
{
    /**
     * @param $objeto{nu_desconto_promocional, vl_venda}
     * @return float|int
     */
    public static function calcularValorComDesconto($objeto)
    {
        if ($objeto->nu_desconto_promocional) {
            $desconto = ($objeto->nu_desconto_promocional/100) * $objeto->vl_venda;
            return $objeto->vl_venda - $desconto;
        } else {
            return $objeto->vl_venda;
        }
    }

    /**
     * @param null|string $strValor
     * @return float
     */
    public static function replaceVirgulaPonto(?string $strValor): float
    {
        if (isset($strValor) && !empty($strValor)) {
            return (float) str_replace(',', '.', $strValor);
        }
        return 0;
    }

    /**
     * @param null|string $strValor
     * @return null|string
     */
    public static function money(?string $strValor): ?string
    {
        return number_format($strValor, 2, ',', '.');
    }
}