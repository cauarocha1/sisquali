/**
 * Converte o número digitado no formato brasileiro para o formato da API.
 * "98,5" -> 98.5  |  " 101.2 " -> 101.2  |  "abc" ou "" -> null
 */
export function paraNumero(texto: string): number | null {
  const limpo = texto.trim().replace(',', '.')
  if (limpo === '') return null
  const numero = Number(limpo)
  return Number.isFinite(numero) ? numero : null
}

/** Uma linha por valor; linhas em branco são ignoradas. */
export function linhasParaNumeros(texto: string): { valores: number[]; invalidas: string[] } {
  const valores: number[] = []
  const invalidas: string[] = []
  for (const linha of texto.split('\n')) {
    if (linha.trim() === '') continue
    const numero = paraNumero(linha)
    if (numero === null) invalidas.push(linha.trim())
    else valores.push(numero)
  }
  return { valores, invalidas }
}
