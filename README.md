# Aceitação de lote por controle estatístico

> **Projeto de estudo**, com dados fictícios. Não tem relação com o código nem com os produtos da Sisquali.

[![Testes](https://github.com/cauarocha1/sisquali/actions/workflows/testes.yml/badge.svg)](https://github.com/cauarocha1/sisquali/actions/workflows/testes.yml)

## Problema

Em obra, um lote de serviço (por exemplo, uma camada compactada) é aprovado pelos ensaios das suas amostras. Olhar só a média engana: um lote com média boa mas muito irregular pode ter trechos ruins. O controle estatístico pune a variabilidade.

## Regra (DNER-PRO 277/97)

O lote é **aceito** quando

```
média − k·s ≥ valor mínimo
```

- `s`: desvio padrão amostral (divisor `n − 1`);
- `k`: coeficiente da Tabela 1 da norma, que depende do número de ensaios `n`;
- `n < 5`: não há avaliação; o resultado é `amostra_insuficiente`.

A regra fica em `app/Domain/Aceitacao`, em PHP puro: não depende de Laravel, HTTP nem banco.

## Casos de referência (mínimo = 100)

| Caso | Valores | Resultado | média − k·s |
|---|---|---|---|
| A | 12 valores, de 99,8 a 102,6 | **rejeitado**: caso limite, arredondado seria aceito | 99,9972 |
| B | 12 valores, média 101,58 | **rejeitado** pela variabilidade | 98,8585 |
| C | 100,8 · 101,2 · 100,5 · 101,0 · 100,9 | **aceito** | 100,4788 |
| — | menos de 5 valores | `amostra_insuficiente` | — |

## Como rodar

Requisito: Docker. Não é preciso instalar PHP nem Node.

Na primeira vez, depois de clonar:

```bash
cp .env.example .env
docker compose run --rm api composer install
docker compose run --rm api php artisan key:generate
```

No dia a dia:

```bash
docker compose up -d                          # API em http://localhost:8000
docker compose exec api ./vendor/bin/pest     # testes PHP (unitários e de feature)

docker compose --profile web up -d            # também sobe a tela: http://localhost:5173
docker compose exec web npm test              # testes da tela (Vitest)

docker compose down                           # desliga tudo
```

No Windows (PowerShell), troque `cp` por `copy`.

### API

`POST /api/lotes/avaliar`

```json
{ "valores": [100.8, 101.2, 100.5, 101.0, 100.9], "valor_minimo": 100 }
```

- **200**: `situacao` é `aceito`, `rejeitado` ou `amostra_insuficiente`; a resposta traz também média, s, k e média − k·s.
- **422**: entrada inválida, por exemplo `"98,5"` com vírgula. Quem converte a vírgula é a tela, antes de enviar.

## Estrutura

| Onde | O quê |
|---|---|
| `app/Domain/Aceitacao` | regra de negócio, sem framework |
| `app/Http` | Form Request (validação) e Controller (só chama o domínio) |
| `tests/Unit`, `tests/Feature` | Pest: regra e endpoint |
| `web/` | Vite + React + TS: tela e conversão de vírgula (Vitest) |
| `.github/workflows` | CI: Pest e Vitest a cada push |

## Decisões e perguntas em aberto

Estas são **decisões deste projeto, não da norma**. Eu validaria cada uma com quem conhece o processo:

1. **n que a Tabela 1 não traz (11, 18, 20):** uso o k do maior n tabelado abaixo dele. O k fica maior, portanto mais conservador. A resposta avisa com `k_tabelado_na_norma: false`. *Pergunta: interpolar seria mais correto?*
2. **n > 21:** uso k = 1,01, o de n = 21. *Pergunta: existe tabela estendida ou outro critério para lotes grandes?*
3. **Arredondamento:** a comparação usa os valores sem arredondar. No caso A, 99,9972 arredondado para duas casas daria 100,00 e o lote seria aceito. *Pergunta: a norma ou o cliente definem casas decimais para essa comparação?*
4. **Valores individuais abaixo do mínimo:** não mudam a decisão; só geram aviso. *Pergunta: deveriam reprovar o lote ou o trecho?*
