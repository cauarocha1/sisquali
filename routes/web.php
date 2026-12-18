<?php

use Illuminate\Support\Facades\Route;

// Este projeto não tem páginas no Laravel: a tela é o React em web/.
// A raiz só identifica a API para quem abrir no navegador.
Route::get('/', fn () => [
    'api' => 'regra-aceitacao-lote',
    'endpoint' => 'POST /api/lotes/avaliar',
]);
