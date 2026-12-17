<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Valida a entrada antes de chegar ao domínio.
 * "98,5" (vírgula decimal) não é número para a API: devolve 422.
 * A conversão de vírgula para ponto é tarefa da tela, não da API.
 */
class AvaliarLoteRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'valores' => ['required', 'array'],
            'valores.*' => ['required', 'numeric'],
            'valor_minimo' => ['required', 'numeric'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'valores.required' => 'Informe a lista de valores dos ensaios.',
            'valores.array' => 'O campo valores deve ser uma lista de números.',
            'valores.*.required' => 'Nenhum valor da lista pode ficar vazio.',
            'valores.*.numeric' => 'Cada valor deve ser um número com ponto decimal (ex.: 98.5, não 98,5).',
            'valor_minimo.required' => 'Informe o valor mínimo especificado.',
            'valor_minimo.numeric' => 'O valor mínimo deve ser um número com ponto decimal (ex.: 98.5, não 98,5).',
        ];
    }
}
