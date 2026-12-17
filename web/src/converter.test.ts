import { describe, expect, it } from 'vitest'
import { linhasParaNumeros, paraNumero } from './converter'

describe('conversão do número digitado antes de enviar à API', () => {
  it('converte vírgula decimal em ponto: "98,5" vira 98.5', () => {
    expect(paraNumero('98,5')).toBe(98.5)
  })

  it('mantém o número que já usa ponto e ignora espaços', () => {
    expect(paraNumero(' 101.2 ')).toBe(101.2)
  })

  it('devolve null para texto que não é número, sem enviar lixo à API', () => {
    expect(paraNumero('abc')).toBeNull()
    expect(paraNumero('')).toBeNull()
  })

  it('lê um valor por linha, ignora linhas vazias e separa as inválidas', () => {
    expect(linhasParaNumeros('100,8\n\n101.2\nxx\n')).toEqual({
      valores: [100.8, 101.2],
      invalidas: ['xx'],
    })
  })
})
