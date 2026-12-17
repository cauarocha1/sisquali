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
            <dt>n</dt><dd>{resultado.amostras}</dd>
            <dt>média</dt><dd>{fmt(resultado.media)}</dd>
            <dt>s</dt><dd>{fmt(resultado.desvio_padrao)}</dd>
            <dt>k</dt><dd>{fmt(resultado.k, 2)}</dd>
            <dt>média − k·s</dt><dd>{fmt(resultado.media_menos_ks)}</dd>
            <dt>mínimo</dt><dd>{fmt(resultado.valor_minimo, 2)}</dd>
          </dl>
          {avisos.length > 0 && <ul className="avisos">{avisos.map((a) => <li key={a}>{a}</li>)}</ul>}
        </section>
      )}
      <footer>Projeto de estudo · dados fictícios</footer>
    </main>
  )
}
