import { useState } from 'react'
import { linhasParaNumeros, paraNumero } from './converter'

type Resultado = {
  situacao: 'aceito' | 'rejeitado' | 'amostra_insuficiente'
  amostras: number
  media: number | null
  desvio_padrao: number | null
  k: number | null
  k_tabelado_na_norma: boolean | null
  media_menos_ks: number | null
  valor_minimo: number
  valores_abaixo_do_minimo: number[]
}

// Só para exibir; a decisão é feita na API sem arredondamento.
const fmt = (n: number | null, casas = 4) =>
  n === null ? '—' : n.toLocaleString('pt-BR', { minimumFractionDigits: casas, maximumFractionDigits: casas })

const ROTULO = { aceito: 'ACEITO', rejeitado: 'REJEITADO', amostra_insuficiente: 'AMOSTRA INSUFICIENTE' }

export default function App() {
  const [texto, setTexto] = useState('')
  const [minimo, setMinimo] = useState('100')
  const [resultado, setResultado] = useState<Resultado | null>(null)
  const [erros, setErros] = useState<string[]>([])
  const [carregando, setCarregando] = useState(false)

  async function avaliar() {
    setResultado(null)
    const { valores, invalidas } = linhasParaNumeros(texto)
    const valorMinimo = paraNumero(minimo)
    const problemas = invalidas.map((l) => `"${l}" não é um número.`)
    if (valorMinimo === null) problemas.push('Informe um valor mínimo numérico.')
    if (valores.length === 0) problemas.push('Informe ao menos um valor.')
    setErros(problemas)
    if (problemas.length > 0) return

    setCarregando(true)
    try {
      const resposta = await fetch('/api/lotes/avaliar', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ valores, valor_minimo: valorMinimo }),
      })
      const corpo = await resposta.json()
      if (resposta.ok) setResultado(corpo)
      else setErros(Object.values(corpo.errors ?? { erro: [corpo.message] }).flat() as string[])
    } catch {
      setErros(['Não foi possível falar com a API. Ela está rodando?'])
    } finally {
      setCarregando(false)
    }
  }

  const avisos: string[] = []
  if (resultado?.situacao === 'amostra_insuficiente')
    avisos.push(`A norma exige pelo menos 5 ensaios; o lote tem ${resultado.amostras}.`)
  if (resultado?.k_tabelado_na_norma === false)
    avisos.push(`n = ${resultado.amostras} não está na Tabela 1: usado o k do menor n tabelado (decisão do projeto).`)
  if (resultado && resultado.valores_abaixo_do_minimo.length > 0)
    avisos.push(`Valores individuais abaixo do mínimo: ${resultado.valores_abaixo_do_minimo.map((v) => fmt(v, 1)).join('; ')}.`)

  return (
    <main>
      <h1>Aceitação de lote</h1>
      <p className="sub">Controle estatístico · DNER-PRO 277/97 · aceita se média − k·s ≥ mínimo</p>

      <label>
        Valores dos ensaios (um por linha)
        <textarea rows={10} value={texto} onChange={(e) => setTexto(e.target.value)} placeholder={'100,8\n101,2\n100,5'} />
      </label>
      <label>
        Valor mínimo
        <input value={minimo} onChange={(e) => setMinimo(e.target.value)} inputMode="decimal" />
      </label>
      <button onClick={avaliar} disabled={carregando}>{carregando ? 'Avaliando…' : 'Avaliar lote'}</button>

      {erros.length > 0 && <ul className="erros">{erros.map((e) => <li key={e}>{e}</li>)}</ul>}

      {resultado && (
        <section className={`resultado ${resultado.situacao}`}>
          <div className="veredito">{ROTULO[resultado.situacao]}</div>
          <dl>
            {[
              ['n', String(resultado.amostras), 'número de ensaios do lote'],
              ['média', fmt(resultado.media), 'média dos valores'],
              ['s', fmt(resultado.desvio_padrao), 'desvio padrão: o quanto os valores se espalham'],
              ['k', fmt(resultado.k, 2), 'fator de segurança da norma (Tabela 1): menos ensaios, maior k'],
              ['média − k·s', fmt(resultado.media_menos_ks), 'média descontada a irregularidade; é o que se compara'],
              ['mínimo', fmt(resultado.valor_minimo, 2), 'valor mínimo exigido pela especificação'],
            ].map(([simbolo, valor, significado]) => (
              <div className="linha" key={simbolo}>
                <dt>{simbolo}</dt>
                <dd>{valor}</dd>
                <dd className="significado">{significado}</dd>
              </div>
            ))}
          </dl>
          {avisos.length > 0 && <ul className="avisos">{avisos.map((a) => <li key={a}>{a}</li>)}</ul>}
        </section>
      )}
    </main>
  )
}
