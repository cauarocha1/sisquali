<?php

namespace App\Domain\Aceitacao;

enum Situacao: string
{
    case Aceito = 'aceito';
    case Rejeitado = 'rejeitado';
    case AmostraInsuficiente = 'amostra_insuficiente';
}
