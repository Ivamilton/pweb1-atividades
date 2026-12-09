# Respostas — Atividade Final da Revisão (Tema 07: Academia)

**Estudante:** Ivamilton Júnior  
**Projeto:** Academia Boa Forma (`revisao-laravel-tema`)

---

## Tarefa 01: o ponto de partida

### a) Por que não copiar o `vendor` e o `.env`? O que fazem o `composer install` e o `key:generate`?

Não copiamos a pasta `vendor` porque ela contém todas as dependências de terceiros baixadas pelo Composer (centenas de megabytes) e pode ser reconstruída exatamente igual a partir do `composer.json` e `composer.lock` em qualquer máquina. Também não copiamos o `.env` porque ele guarda configurações locais e sensíveis de cada ambiente (como a chave da aplicação, credenciais de banco e modo de debug), devendo ficar fora do versionamento.

- **`composer install`**: lê o `composer.lock` (ou `composer.json`) e baixa exatamente as versões travadas dos pacotes para a pasta `vendor/`, gerando o autoloader do projeto.
- **`php artisan key:generate`**: gera uma chave criptográfica aleatória segura e grava em `APP_KEY` no `.env`, usada pelo Laravel para criptografia, cookies e sessões.

### b) Pelo `rotas-antes.txt`: quantas rotas o projeto tem? Quais são atendidas por closure e quais por controller?

O projeto de partida possui **12 rotas** (`Showing [12] routes`):

- **7 rotas atendidas por closure (`routes/web.php`):**
  1. `GET|HEAD /` (`inicio`) — `routes/web.php:42`
  2. `GET|HEAD /inicio` (`inicio.redirect`) — `routes/web.php:37`
  3. `GET|HEAD /manutencao` (`manutencao`) — `routes/web.php:32`
  4. `GET|HEAD /simular/{mensalidade}` (`simular`) — `routes/web.php:23`
  5. `GET|HEAD /sobre` (`sobre`) — `routes/web.php:8`
  6. `GET|HEAD /status` (`status`) — `routes/web.php:13`
  7. `GET|HEAD {fallbackPlaceholder}` (fallback 404) — `routes/web.php:65`

- **5 rotas atendidas por controller (`PlanoController`):**
  1. `GET|HEAD /planos` (`planos.index`) — `PlanoController@index`
  2. `POST /planos` (`planos.store`) — `PlanoController@store`
  3. `GET|HEAD /planos/json` (`planos.json`) — `PlanoController@json`
  4. `GET|HEAD /planos/novo` (`planos.create`) — `PlanoController@create`
  5. `GET|HEAD /planos/{indice}` (`planos.show`) — `PlanoController@show`

### c) Se você precisou terminar algo do sábado, diga o quê.

Não foi necessário terminar nenhuma pendência do sábado: a listagem (`/planos`), o detalhe (`/planos/0`), a rota JSON (`/planos/json`) e o cadastro (`/planos/novo`) já estavam completos e funcionando normalmente.

---

## Tarefa 02: lendo o mapa de rotas

### a) As quatro saídas

1. `php artisan route:list --except-vendor --method=POST`
```text
  POST       planos ............................................................. planos.store › PlanoController@store

                                                                                                    Showing [1] routes
```

2. `php artisan route:list --except-vendor --name=planos`
```text
  GET|HEAD   planos ............................................................. planos.index › PlanoController@index
  POST       planos ............................................................. planos.store › PlanoController@store
  GET|HEAD   planos/json .......................................................... planos.json › PlanoController@json
  GET|HEAD   planos/novo ...................................................... planos.create › PlanoController@create
  GET|HEAD   planos/{indice} ...................................................... planos.show › PlanoController@show

                                                                                                    Showing [5] routes
```

3. `php artisan route:list --except-vendor --path=planos`
```text
  GET|HEAD   planos ............................................................. planos.index › PlanoController@index
  POST       planos ............................................................. planos.store › PlanoController@store
  GET|HEAD   planos/json .......................................................... planos.json › PlanoController@json
  GET|HEAD   planos/novo ...................................................... planos.create › PlanoController@create
  GET|HEAD   planos/{indice} ...................................................... planos.show › PlanoController@show

                                                                                                    Showing [5] routes
```

4. `php artisan route:list --except-vendor -v`
```text
  GET|HEAD   / ............................................................................ inicio › routes/web.php:42
             ⇂ web
  GET|HEAD   inicio .............................................................. inicio.redirect › routes/web.php:37
             ⇂ web
  GET|HEAD   manutencao ............................................................... manutencao › routes/web.php:32
             ⇂ web
  GET|HEAD   planos ............................................................. planos.index › PlanoController@index
             ⇂ web
  POST       planos ............................................................. planos.store › PlanoController@store
             ⇂ web
  GET|HEAD   planos/json .......................................................... planos.json › PlanoController@json
             ⇂ web
  GET|HEAD   planos/novo ...................................................... planos.create › PlanoController@create
             ⇂ web
  GET|HEAD   planos/{indice} ...................................................... planos.show › PlanoController@show
             ⇂ web
  GET|HEAD   simular/{mensalidade} ....................................................... simular › routes/web.php:23
             ⇂ web
  GET|HEAD   sobre .......................................................................... sobre › routes/web.php:8
             ⇂ web
  GET|HEAD   status ....................................................................... status › routes/web.php:13
             ⇂ web
  GET|HEAD   {fallbackPlaceholder} ................................................................. routes/web.php:65
             ⇂ web

                                                                                                   Showing [12] routes
```

### b) Qual a diferença entre `--name` e `--path`? Dê um exemplo da sua saída em que os dois filtros dão resultados diferentes (ou explique por que deram o mesmo).

O filtro `--name` busca rotas cujo **nome (apelido)** definido em `->name(...)` contenha o texto informado, enquanto `--path` busca rotas cujo **caminho da URL** contenha o texto informado.

Na minha saída, `--name=planos` e `--path=planos` deram exatamente os mesmos 5 resultados porque todas as rotas de planos possuem `"planos"` tanto na URL (`/planos`, `/planos/json`, `/planos/novo`, `/planos/{indice}`) quanto no nome (`planos.index`, `planos.store`, `planos.json`, `planos.create`, `planos.show`). Já se filtrarmos por `inicio`, `--name=inicio` retornaria duas rotas (`/` com nome `inicio` e `/inicio` com nome `inicio.redirect`), enquanto `--path=inicio` retornaria apenas `/inicio`, pois a rota `/` não contém `"inicio"` no seu caminho de URL.

### c) No `-v`, qual middleware aparece nas suas rotas? Que três coisas que você já usou dependem dele?

O middleware que aparece em todas as rotas é o **`web`** (`⇂ web`). Três recursos já utilizados no projeto (especialmente no R08 do sábado) que dependem desse grupo de middlewares são:
1. **Sessão (`session()`):** usada para armazenar os planos cadastrados (`session()->push('planos', $dados)` e `session('planos', [])`), além das mensagens flash (`->with('sucesso', ...)`) e erros de validação (`withErrors()`, `withInput()`).
2. **Proteção CSRF (`@csrf`):** valida o token oculto enviado no formulário `POST /planos` para impedir envios forjados de fora do site.
3. **Cookies:** o middleware gerencia os cookies da requisição, incluindo o cookie de sessão criptografado que identifica o visitante entre requisições.

---

## Tarefa 03: `Route::view` e redirecionamento permanente

### a) `curl.exe -I` de `/catalogo` e de `/inicio` (o 302 do sábado): primeira linha e `Location`. Qual a diferença entre os dois códigos? Por que `/catalogo` merece um 301?

- **`/catalogo`:**
```text
HTTP/1.1 301 Moved Permanently
Location: /planos
```

- **`/inicio`:**
```text
HTTP/1.1 302 Found
Location: http://127.0.0.1:8010
```

**Diferença entre 301 e 302:** o código `301 Moved Permanently` indica que a URL mudou **em definitivo** para o novo endereço (os navegadores e mecanismos de busca guardam o redirecionamento em cache e passam a ir direto ao destino). Já o `302 Found` indica um redirecionamento **temporário**, fazendo o navegador consultar o endereço original novamente em acessos futuros.

O `/catalogo` merece um `301` porque representa um endereço antigo que foi substituído permanentemente pela rota oficial da listagem de planos (`/planos`).

### b) `curl.exe -i` de `/manutencao`: primeira linha e `Content-Type`. O que mudou em relação ao sábado?

```text
HTTP/1.1 503 Service Unavailable
Content-Type: text/html; charset=utf-8
```

Em relação ao sábado, o código de status continua sendo `503 Service Unavailable` e o `Content-Type` segue como `text/html; charset=utf-8`, porém agora a rota não precisa mais de uma closure com `response(...)`: o próprio `Route::view('/manutencao', 'manutencao', [], 503)` entrega uma view Blade completa usando o layout do sistema (`layouts.app`), mantendo o menu, o CSS e o rodapé mesmo na tela de manutenção.

### c) Quando usar `Route::view` e quando é preciso um controller?

Usa-se `Route::view` para **páginas fixas ou simples** que apenas renderizam um template Blade (com ou sem dados estáticos e um código de status HTTP), sem lógica de negócio, cálculos, validação ou consulta a dados dinâmicos. Quando a rota precisa **processar entrada do usuário, validar dados, consultar sessão/banco, calcular regras de negócio ou decidir qual resposta devolver**, é necessário usar um **controller**.

---

## Tarefa 04: uma rota, vários verbos

### a) No navegador: o envio vazio e um envio certo no `/contato`. Pelo terminal: `curl.exe -i -X DELETE` e `curl.exe -i -X POST` no `/contato` (primeira linha de cada).

- **No navegador (envio vazio):** a validação `required|min:10` barra o envio, redireciona de volta para `/contato` e exibe abaixo do campo a mensagem `The mensagem field is required.` (mantendo o valor digitado via `old('mensagem')`).
- **No navegador (envio certo, ex.: `"Quero saber sobre o plano anual"`):** passa na validação e retorna para `/contato` exibindo a mensagem flash de sucesso `Mensagem recebida!`.
- **Pelo terminal (`curl.exe -i -X DELETE http://127.0.0.1:8010/contato`):**
```text
HTTP/1.1 405 Method Not Allowed
```
- **Pelo terminal (`curl.exe -i -X POST http://127.0.0.1:8010/contato`):**
```text
HTTP/1.1 419 unknown status
```

### b) `curl.exe -i "http://127.0.0.1:8000/eco?x=1"` e `curl.exe -i -X PUT http://127.0.0.1:8000/eco`. Se o `any` aceita todos os verbos, por que o `PUT` não chegou à closure?

- **Saída do `GET /eco?x=1`:**
```text
HTTP/1.1 200 OK
Content-Type: application/json
{"verbo":"GET","dados":{"x":"1"}}
```
- **Saída do `PUT /eco`:**
```text
HTTP/1.1 419 unknown status
```

Embora `Route::any` aceite todos os verbos HTTP, todas as rotas declaradas em `routes/web.php` passam pelo grupo de middlewares `web`, que inclui a verificação de token **CSRF** para métodos que alteram estado (`POST`, `PUT`, `PATCH`, `DELETE`). Como o `curl` não enviou sessão nem `_token`, o middleware bloqueou a requisição com status `419` **antes** de ela chegar à closure.

### c) Por que o `DELETE` no `/contato` deu um código e o `POST` pelo `curl` deu outro?

O `/contato` foi definido com `Route::match(['get', 'post'], ...)`, então o verbo `DELETE` **não está na lista de métodos permitidos** pela rota — por isso o roteador do Laravel respondeu `405 Method Not Allowed`. Já o verbo `POST` **está** na lista do `match`, então a rota aceita o método, mas a requisição é barrada logo em seguida pelo middleware de CSRF porque o `curl` não enviou o token `@csrf`, resultando em `419`.

---

## Tarefa 05: parâmetros para o controller

### a) O resultado de `/planos/0/simular`, `/planos/0/simular/2.5`, `/planos/0/simular/2.5?formato=json` e `/planos/99/simular/2`.

- **`/planos/0/simular`:** status `200 OK`, renderiza a view `planos.simular` com `Plano Básico` (Mensal), quantidade padrão `1` e total `R$ 120,00`.
- **`/planos/0/simular/2.5`:** status `200 OK`, renderiza a view `planos.simular` com `Plano Básico`, quantidade `2.5` e total `R$ 300,00`.
- **`/planos/0/simular/2.5?formato=json`:** status `200 OK` (`Content-Type: application/json`), retorna:
```json
{"plano":"Plano Básico","tipo":"Mensal","quantidade":2.5,"total":300}
```
- **`/planos/99/simular/2`:** status `404 Not Found` (o índice `99` não existe em `$this->itens()`, então o método dispara `abort(404)`).

### b) Explique como cada pedaço da URL chegou a cada parâmetro do método. O `Request` é o primeiro parâmetro e não está na URL: de onde ele vem?

Na rota `/planos/{indice}/simular/{quantidade?}`:
- O segmento `{indice}` da URL é extraído pelo roteador (validado por `whereNumber('indice')`), convertido para `int` pelo type-hint e passado para `$indice`.
- O segmento opcional `{quantidade?}` (validado pela regex `[0-9]+(\.[0-9]+)?`) é convertido para `float` e passado para `$quantidade`; quando omitido na URL, assume o valor padrão `1`.
- O parâmetro `Request $request` **não vem da URL**: ele é injetado automaticamente pelo **Service Container** do Laravel (injeção de dependência), que detecta o tipo `Illuminate\Http\Request` na assinatura do método e entrega o objeto da requisição HTTP atual (contendo query string, método, headers, etc.).

### c) Tire o `= 1` do método e acesse `/planos/0/simular`. Copie o erro, explique e devolva o valor padrão.

**Erro obtido (`500 Internal Server Error`):**
```text
ArgumentCountError
Too few arguments to function App\Http\Controllers\PlanoController::simular(), 2 passed in C:\Users\sian0\Documents\pweb1-atividades\revisao-laravel-tema\vendor\laravel\framework\src\Illuminate\Routing\ControllerDispatcher.php on line 46 and exactly 3 expected
```

**Explicação:** como `{quantidade?}` é opcional na rota, a URL `/planos/0/simular` combina com a rota, mas o Laravel só consegue passar 2 argumentos para o método (`$request` e `$indice`). Sem o valor padrão `= 1`, o PHP exige 3 argumentos obrigatórios e lança `ArgumentCountError`. Após o teste, o valor padrão `= 1` foi devolvido.

---

## Tarefa 06: agrupando as rotas

### a) A saída do `git diff --no-index`. Quais linhas mudaram e por quê?

```diff
diff --git a/rotas-t05.txt b/rotas-t06.txt
index 6c3a4b2..e24df1c 100644
--- a/rotas-t05.txt
+++ b/rotas-t06.txt
@@ -1,9 +1,9 @@
 
-  GET|HEAD   / ............................................................................ inicio › routes/web.php:51
+  GET|HEAD   / ...................................................................... inicio › PaginaController@inicio
   ANY        catalogo ........................................................ Illuminate\Routing › RedirectController
-  GET|POST|HEAD contato .................................................................. contato › routes/web.php:31
-  ANY        eco ................................................................................... routes/web.php:41
-  GET|HEAD   inicio .............................................................. inicio.redirect › routes/web.php:46
+  GET|POST|HEAD contato ........................................................... contato › PaginaController@contato
+  ANY        eco ................................................................................... routes/web.php:38
+  GET|HEAD   inicio .............................................................. inicio.redirect › routes/web.php:24
   GET|HEAD   manutencao ................................................................................... manutencao
   GET|HEAD   planos ............................................................. planos.index › PlanoController@index
   POST       planos ............................................................. planos.store › PlanoController@store
@@ -12,8 +12,8 @@
   GET|HEAD   planos/{indice} ...................................................... planos.show › PlanoController@show
   GET|HEAD   planos/{indice}/simular/{quantidade?} .......................... planos.simular › PlanoController@simular
   GET|HEAD   sobre ............................................................................................. sobre
-  GET|HEAD   status ....................................................................... status › routes/web.php:15
-  GET|HEAD   {fallbackPlaceholder} ................................................................. routes/web.php:80
+  GET|HEAD   status ....................................................................... status › routes/web.php:29
+  GET|HEAD   {fallbackPlaceholder} ................................................................. routes/web.php:59
 
                                                                                                    Showing [15] routes
```

- **Nenhuma rota de `PlanoController` mudou**: o grupo com `controller`, `prefix('planos')` e `name('planos.')` gerou exatamente os mesmos verbos, caminhos, nomes e ações.
- **Mudaram apenas:**
  1. `/` e `/contato`, porque saíram de closures (`routes/web.php:51` e `routes/web.php:31`) e passaram para `PaginaController@inicio` e `PaginaController@contato`.
  2. `eco`, `inicio`, `status` e `{fallbackPlaceholder}`, apenas porque o número da linha onde cada closure está declarada mudou com a redução do arquivo.

### b) O que deixou de se repetir no `web.php`? Quantas linhas ele tinha antes e quantas tem agora?

Deixaram de se repetir:
- A referência ao controller `[PaginaController::class, ...]` nas rotas `/` e `/contato` e `[PlanoController::class, ...]` nas 6 rotas de planos.
- O prefixo de URL `/planos` em todas as 6 rotas do `PlanoController`.
- O prefixo de nome `planos.` em cada `->name(...)` do grupo de planos.

O arquivo `routes/web.php` tinha **82 linhas** antes da refatoração e passou a ter **61 linhas** agora.

---

## Tarefa 07: uma área administrativa

### a) A saída de `php artisan route:list --path=admin`.

```text
  GET|HEAD   admin ............................................................. admin.painel › AdminController@painel
  GET|HEAD   admin/ajuda ................................................................................. admin.ajuda
  POST       admin/limpar ...................................................... admin.limpar › AdminController@limpar

                                                                                                    Showing [3] routes
```

### b) Cadastre dois itens, abra o painel, limpe e abra a lista de novo. O que aconteceu em cada passo?

1. **Cadastro de dois itens (`Plano Plus` mensal e `Plano VIP` anual):** os dados foram validados por `PlanoController@store` e salvos na chave `planos` da sessão atual.
2. **Abertura do painel (`/admin`):** o `AdminController@painel` leu os 2 itens de `session('planos', [])` e exibiu `Total de planos cadastrados na sessão: 2`, detalhando `Mensal: 1` e `Anual: 1`.
3. **Limpeza (`POST /admin/limpar`):** o formulário com `@csrf` enviou a requisição para `AdminController@limpar`, que executou `session()->forget('planos')`, redirecionou para `/admin` com a mensagem flash `Cadastros apagados.` e o contador voltou para `0`.
4. **Abertura da lista (`/planos` / `/planos/json`):** os planos cadastrados na sessão desapareceram da listagem, restando apenas os 3 planos fixos (`Plano Básico`, `Plano Fit` e `Plano Black`).

### c) Tire o ponto de `name('admin.')` e rode o `route:list` de novo. O que mudou? O que quebrou no menu? Devolva o ponto.

**Saída do `php artisan route:list --path=admin` sem o ponto:**
```text
  GET|HEAD   admin .............................................................. adminpainel › AdminController@painel
  GET|HEAD   admin/ajuda .................................................................................. adminajuda
  POST       admin/limpar ....................................................... adminlimpar › AdminController@limpar
```

- **O que mudou:** o Laravel concatenou o prefixo diretamente com o nome de cada rota sem o ponto separador, gerando `adminpainel`, `adminajuda` e `adminlimpar` em vez de `admin.painel`, `admin.ajuda` e `admin.limpar`.
- **O que quebrou no menu:** ao acessar o site (`/`), o menu chamou `route('admin.painel')`, que não existia mais, lançando o erro `500 Internal Server Error` (`Symfony\Component\Routing\Exception\RouteNotFoundException: Route [admin.painel] not defined.`). Após o teste, o ponto em `name('admin.')` foi devolvido.

---

## Tarefa 08: do grupo ao `resource`

### a) `php artisan route:list --name=planos`. Sem o `->parameters`, qual seria o nome do parâmetro? Teste e diga.

```text
  GET|HEAD   planos ............................................................. planos.index › PlanoController@index
  POST       planos ............................................................. planos.store › PlanoController@store
  GET|HEAD   planos/create .................................................... planos.create › PlanoController@create
  GET|HEAD   planos/json .......................................................... planos.json › PlanoController@json
  GET|HEAD   planos/{indice} ...................................................... planos.show › PlanoController@show
  GET|HEAD   planos/{indice}/simular/{quantidade?} .......................... planos.simular › PlanoController@simular

                                                                                                    Showing [6] routes
```

Sem o `->parameters(['planos' => 'indice'])`, o Laravel usa o singular do nome do recurso e cria a rota de detalhe como **`planos/{plano}`** (parâmetro `{plano}` em vez de `{indice}`).

### b) O link "Cadastrar" do menu continuou funcionando, mesmo com o endereço novo. Por quê? E o `curl.exe -I` de `/planos/novo`?

O link "Cadastrar" do menu usa `{{ route('planos.create') }}`, ou seja, ele gera a URL pelo **nome da rota** (`planos.create`), não pelo caminho fixo `/planos/novo`. Como o `Route::resource` manteve o nome `planos.create`, o link passou a apontar automaticamente para `/planos/create` sem alterar o menu.

Saída de `curl.exe -I http://127.0.0.1:8010/planos/novo`:
```text
HTTP/1.1 301 Moved Permanently
Location: /planos/create
```

### c) O que apareceu em `/planos/abc` antes e depois do `Route::pattern`? Por que o problema apareceu agora, e não no sábado?

- **Antes do `Route::pattern('indice', '[0-9]+')`:** retornou `500 Internal Server Error` com `TypeError: App\Http\Controllers\PlanoController::show(): Argument #1 ($indice) must be of type int, string given`.
- **Depois do `Route::pattern('indice', '[0-9]+')`:** retornou `404 Not Found` (pela rota de fallback).

O problema apareceu agora porque, no sábado, a rota `/planos/{indice}` tinha `->whereNumber('indice')` na própria declaração. Ao trocar pela rota gerada por `Route::resource`, ela veio sem restrição numérica, aceitando `'abc'` e tentando passar uma string para `show(int $indice)`. Com `Route::pattern('indice', '[0-9]+')` no `AppServiceProvider`, todo parâmetro `{indice}` voltou a aceitar apenas dígitos.

### d) Antes do `Route::pattern`, por que o redirecionamento de `/planos/novo` precisava ficar acima do resource? E depois do `Route::pattern`, ainda precisa? Teste mudando a linha de lugar.

- **Antes do `Route::pattern`:** a rota `planos/{indice}` do resource aceitava qualquer texto (inclusive `'novo'`). Se o `permanentRedirect('/planos/novo', '/planos/create')` ficasse abaixo do resource, o Laravel casava `/planos/novo` primeiro com `planos/{indice}` e tentava executar `PlanoController@show('novo')`, gerando `TypeError`.
- **Depois do `Route::pattern`:** ao mover o `permanentRedirect` para baixo do resource e testar `/planos/novo`, ele **continuou respondendo `301 Moved Permanently` para `/planos/create`**, pois `'novo'` não casa com a expressão `[0-9]+` de `{indice}`, fazendo o roteador seguir para a rota de redirecionamento abaixo. Ainda assim, manter o redirecionamento acima do resource é uma boa prática de legibilidade e segurança.

---

## Tarefa 09: um segundo `resource`, só de leitura

### a) `php artisan route:list --name=instrutores`.

```text
  GET|HEAD   instrutores ............................................... instrutores.index › InstrutorController@index
  GET|HEAD   instrutores/{instrutor} ..................................... instrutores.show › InstrutorController@show

                                                                                                    Showing [2] routes
```

### b) Aqui você usou `except`; na Tarefa 08, `only`. Reescreva cada um com o outro método. Quando cada um fica mais curto?

- **Tarefa 08 (`planos`) reescrita com `->except(...)`:**
```php
Route::resource('planos', PlanoController::class)
    ->except(['edit', 'update', 'destroy'])
    ->parameters(['planos' => 'indice']);
```

- **Tarefa 09 (`instrutores`) reescrita com `->only(...)`:**
```php
Route::resource('instrutores', InstrutorController::class)
    ->only(['index', 'show'])
    ->parameters(['instrutores' => 'instrutor']);
```

**Quando cada um fica mais curto:** `->only([...])` fica mais curto quando queremos **poucas rotas** das 7 (como apenas `index` e `show`, 2 nomes em vez de 5 no `except`). Já `->except([...])` fica mais curto quando queremos **a maioria das 7 rotas** e precisamos remover apenas 1, 2 ou 3 delas (como remover `edit`, `update` e `destroy` nos planos).

### c) Acesse `/instrutores/create`: qual rota atendeu? (Veja o `route:list`.) Na Aula 05 (A10), o resource tinha as 7 rotas. Por que não deixar as 7 aqui, com os métodos vazios?

Ao acessar `/instrutores/create`, a rota que atendeu foi **`instrutores/{instrutor}` (`InstrutorController@show`)**, passando `$instrutor = 'create'`. Como `'create'` não existe no array de instrutores (`1`, `2`, `3`), o `show()` disparou `abort(404)`.

Não devemos deixar as 7 rotas com métodos vazios porque rotas inexistentes ou não suportadas (como cadastrar, editar ou excluir instrutores que estão em um array fixo) **não devem existir no sistema**: se ficassem declaradas, `/instrutores/create` responderia `200 OK` com uma página em branco em vez de `404 Not Found`, além de poluir o `route:list` com rotas falsas.

---

## Tarefa 10: cache e mapa final

### a) O que aconteceu ao gerar e limpar o cache de rotas?

Primeiro rodei `php artisan route:cache` e recebi `Routes cached successfully.`. Depois acrescentei temporariamente `GET /cache-temporario` ao `web.php`: enquanto o cache antigo estava ativo, o acesso retornou **404**. Após `php artisan route:clear`, o mesmo endereço retornou **200** e o texto da rota. Isso mostra que, com cache, o Laravel usa a lista salva e não percebe novas definições até limpar o cache.

Também atribuí temporariamente o nome já usado `planos.index` ao redirecionamento de `/catalogo`. `route:cache` falhou com `Another route has already been assigned name [planos.index]`. Após limpar o cache, o helper usado no menu (`route('planos.index')`) gerou `/catalogo`, pois esse nome duplicado foi registrado primeiro; removi o nome repetido e o menu voltou a apontar para `/planos`. O cache é útil em produção, mas atrapalha o desenvolvimento porque alterações no `web.php` ficam invisíveis até executar `route:clear`.

### b) Mapa final

A saída completa de `php artisan route:list --except-vendor`, com **21 rotas**, está no [README do projeto](README.md#mapa-de-rotas-final) e em `rotas-depois.txt`.

### c) Comparação entre os mapas

O mapa inicial tinha **12 rotas**, das quais **7 eram closures**. O mapa final tem **21 rotas**, das quais **4 continuam como closures**: `/inicio`, `/eco`, `/status` e o fallback. O `git diff --no-index rotas-antes.txt rotas-depois.txt` mostrou as rotas adicionadas e as mudanças de caminho/ação. Entre elas, a simulação saiu de `/simular/{mensalidade}` para `/planos/{indice}/simular/{quantidade?}`; o formulário, antes em `/planos/novo`, agora é servido por `/planos/create`, enquanto `/planos/novo` redireciona para esse endereço. O nome `planos.create` continuou igual, então os links que usam `route('planos.create')` acompanham o novo caminho sem precisar ser reescritos. O nome da simulação passou a ser `planos.simular`.

### d) As 12 perguntas de revisão

1. **O que é uma rota e por que usá-la?** É uma regra que associa um verbo HTTP e um endereço a uma ação, como `GET /planos` para `PlanoController@index`. O Laravel encaminha as requisições pelo `public/index.php`; assim, a URL não precisa corresponder a um arquivo e caminhos não declarados podem retornar 404.
2. **O que vai em `routes/web.php`? E o `routes/api.php`?** `web.php` declara as rotas do site e usa o middleware `web`, que oferece sessão, cookies e proteção CSRF. Neste projeto Laravel 12, o arquivo de API não foi instalado; quando necessário, `php artisan install:api` instala a estrutura de API, incluindo `routes/api.php`.
3. **Qual a diferença entre `{nome}` e `{nome?}`?** `{nome}` é obrigatório; `{quantidade?}` pode faltar. O parâmetro correspondente no método também precisa de valor padrão, como `$quantidade = 1`, para que a chamada sem esse segmento seja válida.
4. **Quando usar `Route::view` ou `Route::redirect`? O que muda entre 301 e 302?** `Route::view` entrega diretamente uma página fixa, como `/sobre`. `Route::redirect` envia o navegador a outro endereço; 301 indica mudança permanente, enquanto 302 indica redirecionamento temporário. Aqui `/catalogo` usa redirecionamento permanente para `/planos`.
5. **Para que servem `Route::any` e `Route::match`? Por que um POST no curl pode dar 419?** `any` aceita todos os verbos; `match` aceita somente os verbos listados, como GET e POST em `/contato`. Um POST sem sessão e token CSRF válido é bloqueado pelo middleware `web` e pode receber 419.
6. **Por que nomear rotas e o que faz `route()`?** O nome é um identificador estável para gerar URLs sem fixar o caminho no template. Por exemplo, o menu usa `route('planos.index')`; se o caminho mudar, o helper gera o endereço atual. Nomes repetidos são perigosos porque podem apontar para uma rota inesperada, e o `route:cache` os rejeita.
7. **Por que usar controllers? Como a rota indica o método?** Controllers mantêm a lógica organizada por assunto e deixam o arquivo de rotas mais enxuto. Uma rota pode indicar `[PlanoController::class, 'index']`; no grupo `Route::controller`, a classe é declarada uma vez e cada rota informa o método.
8. **Como o parâmetro da URL chega à view?** Em `/planos/{indice}/simular/{quantidade?}`, o Laravel entrega os segmentos ao método `simular` de `PlanoController`. O controller busca o plano, calcula o total e passa `plano`, `indice`, `quantidade` e `total` à view; a view usa esses dados para montar a página.
9. **O que fazem `@extends`, `@section`, `@yield` e `@include`?** `@extends` escolhe o layout; `@section` preenche uma área que o layout disponibiliza com `@yield`. `@include` insere um fragmento reutilizável, como o menu em `partials.menu`. Assim, páginas compartilham a estrutura sem duplicar o cabeçalho e a navegação.
10. **O que os grupos economizam?** Eles evitam repetir configurações comuns. `Route::controller` compartilha o controller, `prefix` acrescenta um trecho ao caminho e `name` acrescenta um prefixo aos nomes; por exemplo, o grupo administrativo gera caminhos `/admin/...` e nomes `admin.*`.
11. **O que cria `Route::resource`? Para que servem `make:controller --resource`, `only` e `except`?** Um resource declara as sete ações convencionais de CRUD; `make:controller --resource` cria um controller com esses métodos. `only` mantém apenas as ações escolhidas e `except` remove as indicadas. Aqui, planos usa `only` e instrutores usa `except` para expor somente as rotas suportadas.
12. **Para que servem `route:cache` e `route:clear`?** `route:cache` grava a lista de rotas compilada para acelerar a aplicação em produção; `route:clear` remove esse arquivo para o Laravel voltar a ler `web.php`. No desenvolvimento, o cache pode esconder alterações, como demonstrado pelo 404 antes da limpeza e pelo 200 depois.
