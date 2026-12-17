<?php

const URL = '/api/lotes/avaliar';

test('responde 200 com aceito para um lote homogêneo acima do mínimo', function () {
    $this->postJson(URL, [
        'valores' => [100.8, 101.2, 100.5, 101.0, 100.9],
        'valor_minimo' => 100,
    ])
        ->assertOk()
        ->assertJsonPath('situacao', 'aceito')
        ->assertJsonPath('amostras', 5)
        ->assertJsonPath('k', 1.55);
});

test('responde 200 com rejeitado quando média − k·s fica abaixo do mínimo', function () {
    $resposta = $this->postJson(URL, [
        'valores' => [100.2, 101.5, 99.8, 102.1, 100.9, 101.3, 100.4, 102.6, 101.0, 100.7, 99.9, 101.8],
        'valor_minimo' => 100,
    ]);

    $resposta->assertOk()->assertJsonPath('situacao', 'rejeitado');
    expect($resposta->json('media_menos_ks'))->toEqualWithDelta(99.9972, 0.0001);
});

test('responde 422 quando um valor usa vírgula decimal', function () {
    $this->postJson(URL, [
        'valores' => [100.8, '101,2', 100.5, 101.0, 100.9],
        'valor_minimo' => 100,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['valores.1']);
});

test('responde 422 quando o valor mínimo usa vírgula decimal', function () {
    $this->postJson(URL, [
        'valores' => [100.8, 101.2, 100.5, 101.0, 100.9],
        'valor_minimo' => '98,5',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['valor_minimo']);
});

test('responde 200 com amostra insuficiente quando há menos de cinco valores', function () {
    $this->postJson(URL, [
        'valores' => [101.0, 100.5, 102.0],
        'valor_minimo' => 100,
    ])
        ->assertOk()
        ->assertJsonPath('situacao', 'amostra_insuficiente')
        ->assertJsonPath('media_menos_ks', null);
});
