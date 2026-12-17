<?php

use App\Http\Controllers\AvaliarLoteController;
use Illuminate\Support\Facades\Route;

// O Laravel coloca o prefixo /api automaticamente: POST /api/lotes/avaliar
Route::post('/lotes/avaliar', AvaliarLoteController::class);
