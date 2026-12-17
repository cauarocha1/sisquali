<?php

namespace App\Domain\Aceitacao;

/**
 * Aceitação de lote por controle estatístico (DNER-PRO 277/97), para
 * especificação com valor mínimo:  aceita se  X̄ − k·s ≥ valor mínimo.
 *
 * s é o desvio padrão amostral (divisor n − 1).
 * A comparação usa os valores sem arredondamento — decisão deste projeto.
 *
 * Classe pura: não conhece Laravel, HTTP nem banco. Por isso é testada
 * em milissegundos e sem banco de dados.
 */
final class AvaliacaoLote
{
    /**
     * @param  list<float>  $valores
     */
    public static function avaliar(array $valores, float $valorMinimo): ResultadoAvaliacao
    {
        $n = count($valores);
        $abaixo = array_values(array_filter($valores, fn (float $v) => $v < $valorMinimo));

        if ($n < TabelaK::AMOSTRAS_MINIMAS) {
            return new ResultadoAvaliacao(
                situacao: Situacao::AmostraInsuficiente,
                amostras: $n,
                valorMinimo: $valorMinimo,
                valoresAbaixoDoMinimo: $abaixo,
            );
        }

        $media = array_sum($valores) / $n;
        $somaQuadrados = array_sum(array_map(fn (float $v) => ($v - $media) ** 2, $valores));
        $desvio = sqrt($somaQuadrados / ($n - 1));
        $k = TabelaK::paraAmostras($n);
        $limite = $media - $k * $desvio;

        return new ResultadoAvaliacao(
            situacao: $limite >= $valorMinimo ? Situacao::Aceito : Situacao::Rejeitado,
            amostras: $n,
            media: $media,
            desvioPadrao: $desvio,
            k: $k,
            kTabelado: TabelaK::estaTabelado($n),
            limiteEstatistico: $limite,
            valorMinimo: $valorMinimo,
            valoresAbaixoDoMinimo: $abaixo,
        );
    }
}
