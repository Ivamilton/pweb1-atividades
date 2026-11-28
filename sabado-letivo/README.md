# Sábado letivo (28/11/2026): do PHP ao Laravel com apoio de LLM

**Aluno(a):** Ivamilton Junior
**Tema:** 07 - Academia
**Problema que o sistema resolve:** Permite visualizar, simular, detalhar e cadastrar planos de academia (mensal, trimestral e anual) com cálculo polimórfico de descontos.
**Versão do Laravel:** Laravel Framework 12.74.0

## Como rodar

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Classes do domínio (R02)

Pasta: `app/Domain/Academia`

| Classe | Mãe ou filha | O que o método polimórfico faz nela |
|---|---|---|
| `Plano` | mãe (abstrata) | declara `getTipo(): string` e `calcularValorTotal(): float` como métodos abstratos |
| `PlanoMensal` | filha | `calcularValorTotal()`: retorna o preço-base integral (1 mês, sem desconto) |
| `PlanoTrimestral` | filha | `calcularValorTotal()`: preço-base × 3 meses com 10% de desconto |
| `PlanoAnual` | filha | `calcularValorTotal()`: preço-base × 12 meses com 20% de desconto |

## Rotas (R10)

| Verbo | Endereço | Nome | Quem atende |
|---|---|---|---|
| GET | / | inicio | closure + view `inicio` |
| GET | /sobre | sobre | closure → texto sobre o sistema |
| GET | /status | status | closure → JSON com sistema, tema, autor e versão |
| GET | /simular/{mensalidade} | simular | closure + `PlanoTrimestral` → texto com simulação (só números) |
| GET | /manutencao | manutencao | closure → HTTP 503 |
| GET | /inicio | inicio.redirect | closure → redirect 302 para `/` |
| GET | /planos | planos.index | `PlanoController@index` + view `planos.index` |
| GET | /planos/json | planos.json | `PlanoController@json` → JsonResponse com `paraArray()` |
| GET | /planos/novo | planos.create | `PlanoController@create` + view `planos.create` |
| POST | /planos | planos.store | `PlanoController@store` → validação + sessão + redirect |
| GET | /planos/{indice} | planos.show | `PlanoController@show` + view `planos.show` (`whereNumber`) |
| ANY | /* | — | `Route::fallback` → view `nao-encontrada` (HTTP 404) |
