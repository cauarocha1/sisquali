<?php

namespace App\Domain\Aceitacao;

use InvalidArgumentException;

/**
 * GC (%) = massa específica aparente seca de campo / massa específica
 * aparente seca máxima de laboratório × 100. As duas em g/cm³.
 */
final class GrauCompactacao
{
    public static function calcular(float $densidadeCampo, float $densidadeMaxima): float
    {
        if ($densidadeCampo <= 0 || $densidadeMaxima <= 0) {
            throw new InvalidArgumentException('Massas específicas devem ser maiores que zero.');
        }

        return $densidadeCampo / $densidadeMaxima * 100;
    }
}
