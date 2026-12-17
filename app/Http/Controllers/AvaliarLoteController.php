<?php

namespace App\Http\Controllers;

use App\Domain\Aceitacao\AvaliacaoLote;
use App\Http\Requests\AvaliarLoteRequest;
use Illuminate\Http\JsonResponse;

/**
 * Só traduz HTTP <-> domínio: a regra inteira está em AvaliacaoLote.
 * Stateless: não grava nada; cada chamada é independente.
 */
class AvaliarLoteController
{
    public function __invoke(AvaliarLoteRequest $request): JsonResponse
    {
        $resultado = AvaliacaoLote::avaliar(
            array_map('floatval', $request->validated('valores')),
            (float) $request->validated('valor_minimo'),
        );

        return response()->json($resultado->paraArray());
    }
}
