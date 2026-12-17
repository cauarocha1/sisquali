<?php

namespace App\Domain\Aceitacao;

/**
 * Coeficiente k da DNER-PRO 277/97, Tabela 1 (β = 10%, p1 = 5%, p2 = 25%).
 *
 * A norma só tabela alguns valores de n. Para n que não aparece na tabela
 * (11, 18, 20) usamos o k do maior n tabelado abaixo dele, que é maior e
 * portanto mais conservador. Para n > 21 usamos o k de n = 21.
 * As duas regras são DECISÕES DESTE PROJETO, não da norma — ver README.
 */
final class TabelaK
{
    public const AMOSTRAS_MINIMAS = 5;

    /** @var array<int, float> */
    private const TABELA = [
        5 => 1.55, 6 => 1.41, 7 => 1.36, 8 => 1.31, 9 => 1.25,
        10 => 1.21, 12 => 1.16, 13 => 1.13, 14 => 1.11, 15 => 1.10,
        16 => 1.08, 17 => 1.06, 19 => 1.04, 21 => 1.01,
    ];

    public static function paraAmostras(int $n): float
    {
        if ($n < self::AMOSTRAS_MINIMAS) {
            throw new AmostraInsuficiente($n);
        }

        if (isset(self::TABELA[$n])) {
            return self::TABELA[$n];
        }

        $tabelados = array_filter(
            array_keys(self::TABELA),
            fn (int $tabelado) => $tabelado <= $n,
        );

        return self::TABELA[max($tabelados)];
    }

    public static function estaTabelado(int $n): bool
    {
        return isset(self::TABELA[$n]);
    }
}
