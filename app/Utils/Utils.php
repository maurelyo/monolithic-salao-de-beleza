<?php

namespace App\Utils;

use DateTime;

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

    /**
     * @param $datetime
     * @param bool $full
     * @return string
     * @throws \Exception
     */
    public static function timeElapsedString($datetime, $full = false) {
        $now = new DateTime;
        $ago = new DateTime($datetime);
        $diff = $now->diff($ago);

        $diff->w = floor($diff->d / 7);
        $diff->d -= $diff->w * 7;

        $string = array(
            'y' => 'ano',
            'm' => 'mês',
            'w' => 'semana',
            'd' => 'dia',
            'h' => 'hora',
            'i' => 'minuto',
            's' => 'segundo',
        );
        foreach ($string as $k => &$v) {
            if ($diff->$k) {
                $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
            } else {
                unset($string[$k]);
            }
        }

        if (!$full) $string = array_slice($string, 0, 1);
        return $string ? implode(', ', $string) . ' atrás' : 'nesse instante';
    }
}
