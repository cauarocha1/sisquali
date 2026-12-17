<?php

namespace App\Domain\Aceitacao;

final class ResultadoAvaliacao
{
    /**
     * @param  list<float>  $valoresAbaixoDoMinimo  valores individuais abaixo do mínimo (alerta)
     */
    public function __construct(
        public readonly Situacao $situacao,
        public readonly int $amostras,
        public readonly ?float $media = null,
        public readonly ?float $desvioPadrao = null,
        public readonly ?float $k = null,
        public readonly ?bool $kTabelado = null,
        public readonly ?float $limiteEstatistico = null,
        public readonly float $valorMinimo = 0.0,
        public readonly array $valoresAbaixoDoMinimo = [],
    ) {}

    /** @return array<string, mixed> */
    public function paraArray(): array
    {
        return [
            'situacao' => $this->situacao->value,
            'amostras' => $this->amostras,
            'media' => $this->media,
            'desvio_padrao' => $this->desvioPadrao,
            'k' => $this->k,
            'k_tabelado_na_norma' => $this->kTabelado,
            'media_menos_ks' => $this->limiteEstatistico,
            'valor_minimo' => $this->valorMinimo,
            'valores_abaixo_do_minimo' => $this->valoresAbaixoDoMinimo,
        ];
    }
}
