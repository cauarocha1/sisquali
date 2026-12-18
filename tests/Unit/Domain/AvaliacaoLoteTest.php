<?php

use App\Domain\Aceitacao\AvaliacaoLote;
use App\Domain\Aceitacao\Situacao;

// Valor mínimo de referência (ex.: grau de compactação mínimo de 100%).
const MINIMO = 100.0;

// Dados fictícios, só para estudo.
const CASO_A = [100.2, 101.5, 99.8, 102.1, 100.9, 101.3, 100.4, 102.6, 101.0, 100.7, 99.9, 101.8];
const CASO_B = [98.6, 103.9, 100.1, 104.2, 99.3, 102.8, 98.9, 104.5, 100.6, 103.0, 99.1, 104.0];
const CASO_C = [100.8, 101.2, 100.5, 101.0, 100.9];

test('rejeita o lote quando média − k·s fica um pouco abaixo do mínimo (caso limite)', function () {
    $resultado = AvaliacaoLote::avaliar(CASO_A, MINIMO);

    expect($resultado->situacao)->toBe(Situacao::Rejeitado)
        ->and($resultado->k)->toBe(1.16)
        ->and($resultado->limiteEstatistico)->toEqualWithDelta(99.9972, 0.0001);
});

test('não arredonda antes de comparar: arredondado o caso A seria aceito por engano', function () {
    $limite = AvaliacaoLote::avaliar(CASO_A, MINIMO)->limiteEstatistico;

    expect(round($limite, 2))->toBeGreaterThanOrEqual(MINIMO)
        ->and($limite)->toBeLessThan(MINIMO);
});

test('rejeita o lote com média acima do mínimo quando a variabilidade é alta', function () {
    $resultado = AvaliacaoLote::avaliar(CASO_B, MINIMO);

    expect($resultado->situacao)->toBe(Situacao::Rejeitado)
        ->and($resultado->media)->toEqualWithDelta(101.58, 0.01)
        ->and($resultado->media)->toBeGreaterThan(MINIMO)
        ->and($resultado->limiteEstatistico)->toEqualWithDelta(98.8585, 0.0001);
});

test('aceita o lote homogêneo com cinco ensaios acima do mínimo', function () {
    $resultado = AvaliacaoLote::avaliar(CASO_C, MINIMO);

    expect($resultado->situacao)->toBe(Situacao::Aceito)
        ->and($resultado->k)->toBe(1.55)
        ->and($resultado->limiteEstatistico)->toEqualWithDelta(100.4788, 0.0001);
});

test('aceita o lote quando média − k·s é exatamente igual ao mínimo', function () {
    // Valores iguais: s = 0, então média − k·s = 100, igual ao mínimo.
    // A norma diz "maior ou igual": este teste falha se alguém trocar >= por >.
    $resultado = AvaliacaoLote::avaliar([100.0, 100.0, 100.0, 100.0, 100.0], MINIMO);

    expect($resultado->limiteEstatistico)->toBe(MINIMO)
        ->and($resultado->situacao)->toBe(Situacao::Aceito);
});

test('com 11 ensaios, que a norma não tabela, usa o k de n = 10 e avisa', function () {
    $onzeEnsaios = array_slice(CASO_A, 0, 11);

    $resultado = AvaliacaoLote::avaliar($onzeEnsaios, MINIMO);

    expect($resultado->amostras)->toBe(11)
        ->and($resultado->k)->toBe(1.21)
        ->and($resultado->kTabelado)->toBeFalse();
});

test('com menos de cinco ensaios não avalia e devolve amostra insuficiente', function (array $valores) {
    $resultado = AvaliacaoLote::avaliar($valores, MINIMO);

    expect($resultado->situacao)->toBe(Situacao::AmostraInsuficiente)
        ->and($resultado->limiteEstatistico)->toBeNull();
})->with([
    'nenhum ensaio' => [[]],
    'um ensaio' => [[101.0]],
    'quatro ensaios' => [[101.0, 100.5, 102.0, 100.8]],
]);
