# Diário do LLM (R09)

LLM(s) usado(s): Antigravity (Claude / Gemini)

Classificação:
- **A** Funcionou de primeira
- **B** Funcionou com ajuste (diga o que corrigiu)
- **C** Não funcionou (cole o erro)
- **D** Inventou algo (arquivo, método, comando ou versão que não existe)

---

## Interação 1

- **Item:** R02 — Classes do domínio
- **LLM:** Antigravity
- **Prompt:**
  > Adapte as classes Plano, PlanoMensal, PlanoTrimestral e PlanoAnual do meu trabalho de OO (pweb1-trabalho-oo) para Laravel em app/Domain/Academia, com namespace App\Domain\Academia, declare(strict_types=1), atributos private e InvalidArgumentException.
- **Resumo da resposta:** Removeu os `require_once`, adicionou o namespace PSR-4, alterou os atributos de `protected` para `private` usando getters nas filhas e trocou `Exception` por `InvalidArgumentException`.
- **Classificação:** A
- **O que aconteceu / o que corrigi:** Funcionou de primeira; os testes em PHP CLI e tinker validaram todos os cálculos e exceções.
- **O que aprendi:** No Laravel, o autoload PSR-4 do Composer elimina a necessidade de `require_once`, desde que o namespace corresponda à pasta e ao nome do arquivo.

## Interação 2

- **Item:** R03 — Rotas rápidas
- **LLM:** Antigravity
- **Prompt:**
  > Crie no routes/web.php as rotas /sobre, /status (JSON), /simular/{mensalidade} usando PlanoTrimestral com filtro numérico, /manutencao (503), /inicio redirecionando para / e fallback 404.
- **Resumo da resposta:** Gerou todas as rotas com closures, aplicou `->where('mensalidade', '[0-9]+(\.[0-9]+)?')` para aceitar inteiros e decimais e posicionou o `Route::fallback` por último.
- **Classificação:** A
- **O que aconteceu / o que corrigi:** Funcionou perfeitamente; `/simular/abc` caiu no fallback 404 como esperado e `/simular/100` simulou o plano trimestral com 10% de desconto.
- **O que aprendi:** A ordem das rotas e as restrições regex (`where`) garantem que rotas estáticas como `/planos/json` e `/planos/novo` não sejam capturadas por `/planos/{indice}`.

## Interação 3

- **Item:** R04 — Layout, menu e página inicial
- **LLM:** Antigravity
- **Prompt:**
  > Crie o layout Blade (layouts/app.blade.php), menu (partials/menu.blade.php) e página inicial (inicio.blade.php) para Academia Boa Forma, usando @yield('titulo'), @yield('conteudo'), @include('partials.menu') e route(), sem emojis e com ícones SVG.
- **Resumo da resposta:** Criou o layout responsivo com variáveis CSS, cabeçalho, barra de navegação com ícones SVG e destaque de rota ativa, além dos cards das três modalidades.
- **Classificação:** A
- **O que aconteceu / o que corrigi:** Funcionou de primeira, todas as páginas herdaram o layout sem erros.
- **O que aprendi:** `@extends`, `@section` e `@include` permitem reutilizar cabeçalho, menu e rodapé em todas as views sem duplicar HTML.

## Interação 4

- **Item:** R05, R06 e R07 — Controller, detalhe, 404 e JSON
- **LLM:** Antigravity
- **Prompt:**
  > Crie PlanoController com criar(), itens() (fixos + session('planos', [])), index() com @forelse, show(int $indice) com abort(404) e json() usando paraArray().
- **Resumo da resposta:** Implementou `PlanoController` com `match` no método `criar()`, unindo objetos fixos e cadastrados da sessão, `abort(404)` no `show` e `array_map` com `paraArray()` no `json()`.
- **Classificação:** B
- **O que aconteceu / o que corrigi:** Funcionou com ajuste: inicialmente a rota `show` não tinha `whereNumber('indice')` e precisou garantir que `/planos/json` ficasse antes de `/planos/{indice}`.
- **O que aprendi:** Sem `paraArray()`, `response()->json()` sobre objetos com atributos `private` devolve `{}` porque o PHP não serializa propriedades privadas por padrão.

## Interação 5

- **Item:** R08 — Formulário de cadastro e validação em duas camadas
- **LLM:** Antigravity
- **Prompt:**
  > Crie create() e store() no PlanoController para cadastrar planos na sessão com @csrf, old(), @error, validate() e try/catch capturando InvalidArgumentException da classe Plano.
- **Resumo da resposta:** Gerou o formulário em `planos/create.blade.php` com `<select name="tipo">`, inputs `nome` e `precoBase`, e no `store()` manteve `precoBase` como `required|numeric` para que o valor `0` seja recusado pela classe `Plano` no `try/catch`.
- **Classificação:** A
- **O que aconteceu / o que corrigi:** Funcionou de primeira; testamos vazio, `abc`, `0` (recusado pela classe) e cadastro válido salvo na sessão.
- **O que aprendi:** Guardar o array `$dados` na sessão e reconstruir o objeto via `$this->criar($dados)` evita problemas de serialização JSON de objetos privados.

---

## Tarefa obrigatória 1: casos de teste da minha regra

**Regra testada:** `PlanoTrimestral::calcularValorTotal()` — `round($precoBase * 3 * (1 - $desconto), 2)` com validação no construtor (`precoBase > 0`, `0 <= desconto <= 1`).

**Prompt usado:**
> Sugira 5 casos de teste para esta classe PHP (Plano e PlanoTrimestral), com entrada e resultado esperado.

| Nº | Entrada (o que criei/chamei no tinker) | Resultado que o LLM esperava | Resultado real | Acertou? |
|---|---|---|---|---|
| 1 | `(new PlanoTrimestral('Teste 1', 100.0))->calcularValorTotal()` | 270.0 | 270.0 | ✅ |
| 2 | `(new PlanoTrimestral('Teste 2', 120.0))->calcularValorTotal()` | 324.0 | 324.0 | ✅ |
| 3 | `(new PlanoTrimestral('Teste 3', 100.0, 0.25))->calcularValorTotal()` | 225.0 | 225.0 | ✅ |
| 4 | `(new PlanoTrimestral('Teste 4', 99.90))->calcularValorTotal()` | 269.73 | 269.73 | ✅ |
| 5 | `new PlanoTrimestral('Teste 5', 0)` | `InvalidArgumentException` | `InvalidArgumentException: O preço-base deve ser maior que zero.` | ✅ |
| 6 (meu) | `new PlanoTrimestral('Teste 6', 100.0, 1.5)` | — | `InvalidArgumentException: O desconto deve estar entre 0 e 1.` | — |

**Saída do tinker / PHP CLI:**
```
Case 1 (100, 0.10): 270
Case 2 (120, 0.10): 324
Case 3 (100, 0.25): 225
Case 4 (99.90, 0.10): 269.73
Case 5 (preco 0): InvalidArgumentException O preço-base deve ser maior que zero.
Case 6 (desconto 1.5): InvalidArgumentException O desconto deve estar entre 0 e 1.
```

## Tarefa obrigatória 2: verificação de uma explicação

- **Pergunta feita ao LLM:** Qual a diferença entre `abort(404)` e `Route::fallback()` no Laravel?
- **Resumo da explicação do LLM:** `abort(404)` interrompe a execução dentro de um controller ou rota existente quando um recurso específico não existe (ex.: índice inexistente), enquanto `Route::fallback()` define uma rota final executada apenas quando nenhuma outra rota da aplicação correspondeu à URL requisitada.
- **Trecho da documentação oficial (com o link):** "Using the `Route::fallback` method, you may define a route that will be executed when no other route matches the incoming request." — [https://laravel.com/docs/routing#fallback-routes](https://laravel.com/docs/routing#fallback-routes)
- **Veredito:** Correta — a explicação confere com a documentação oficial do Laravel e explica exatamente por que `/planos/99` (`abort(404)`) e `/qualquer-coisa` (`Route::fallback`) exibem respostas 404 diferentes.

---

## Resumo

| Classificação | Quantidade |
|---|---|
| A. Funcionou de primeira | 4 |
| B. Funcionou com ajuste | 1 |
| C. Não funcionou | 0 |
| D. Inventou algo | 0 |
| **Total** | **5** |

**Conclusão (3 a 5 linhas): quando o LLM ajudou e quando atrapalhou?**
O LLM acelerou bastante a adaptação das classes de OO do tema Academia para a estrutura do Laravel, a criação do controller e a montagem das views com Blade e ícones SVG. Ele também gerou casos de teste coerentes para o `PlanoTrimestral` e explicou corretamente conceitos como `paraArray()`, CSRF e `Route::fallback`. O ponto que exigiu atenção foi conferir manualmente a ordem das rotas e as restrições (`whereNumber`), além de verificar que o `validate()` não bloqueasse o preço `0` antes da classe de domínio.
