<?php

namespace App\Domain\Aceitacao;

use DomainException;

final class AmostraInsuficiente extends DomainException
{
    public function __construct(public readonly int $amostras)
    {
        parent::__construct(sprintf(
            'A avaliação estatística exige pelo menos %d ensaios; o lote tem %d.',
            TabelaK::AMOSTRAS_MINIMAS,
            $amostras,
        ));
    }
}
