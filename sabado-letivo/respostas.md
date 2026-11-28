# Respostas: sábado letivo (28/11/2026)

Nome: Ivamilton Junior
Tema: 07 - Academia

## R02: Classes do domínio

### Saída do tinker
```
>>> $m = new App\Domain\Academia\PlanoMensal('Plano Básico', 120.0);
>>> $m->calcularValorTotal();
= 120.0
>>> $m->paraArray();
= [
    "tipo" => "Mensal",
    "nome" => "Plano Básico",
    "precoBase" => 120.0,
    "duracaoMeses" => 1,
    "valorTotal" => 120.0,
  ]
>>> $t = new App\Domain\Academia\PlanoTrimestral('Plano Fit', 110.0);
>>> $t->calcularValorTotal();
= 297.0
>>> $a = new App\Domain\Academia\PlanoAnual('Plano Black', 100.0);
>>> $a->calcularValorTotal();
= 960.0
>>> new App\Domain\Academia\PlanoMensal('Plano Inválido', 0);
InvalidArgumentException O preço-base deve ser maior que zero.
```

a) Saída colada acima.
b) Tabela de classes preenchida no README.md: sim
c) O autoloader PSR-4 do Composer mapeia o namespace diretamente para a estrutura de diretórios (`App\` → `app/`). Quando o PHP referencia `App\Domain\Academia\PlanoMensal`, o Composer procura exatamente o arquivo `app/Domain/Academia/PlanoMensal.php`. Se o nome do arquivo ou da pasta divergir da classe ou do namespace, o autoload não encontra a classe.

## R03: Rotas rápidas

### Saídas
```
# GET /status
HTTP/1.1 200 OK
Content-Type: application/json
{"sistema":"Academia Boa Forma","tema":"Tema 07 \u2014 Academia","autor":"Ivamilton Junior","versao":"12.74.0"}

# GET /manutencao
HTTP/1.1 503 Service Unavailable
Content-Type: text/html; charset=utf-8
Sistema em manutenção. Tente mais tarde.

# GET /inicio
HTTP/1.1 302 Found
Location: http://127.0.0.1:8097
Content-Type: text/html; charset=utf-8
```

a) Content-Type do /status: `application/json` — Location do /inicio: `http://127.0.0.1:8097` (apontando para `/`)
b) Ao acessar `/simular/abc`, o status retornado é **404 Not Found**. A closure nem chegou a rodar porque a restrição `->where('mensalidade', '[0-9]+(\.[0-9]+)?')` impede que textos não numéricos correspondam à rota, fazendo a requisição cair no `Route::fallback()`.
c) Em `/simular/{mensalidade}`, participam o roteamento/Controller (via closure em `routes/web.php`) e a classe do domínio `PlanoTrimestral` (camada Model — regra de cálculo com 10% de desconto), retornando texto simples sem usar View Blade.

## R04: Layout, menu e página inicial

a) O Blade juntou três arquivos para montar a página inicial: `resources/views/inicio.blade.php` (`@extends('layouts.app')` e `@section('conteudo')`), `resources/views/layouts/app.blade.php` (`@yield('titulo')`, `@include('partials.menu')` e `@yield('conteudo')`) e `resources/views/partials/menu.blade.php`.
b) Os links usam `route('inicio')` em vez de `href="/"` porque, ao referenciar pelo nome da rota, qualquer alteração futura na URL em `routes/web.php` é refletida automaticamente em todos os links sem precisar editar as views.

## R05: A lista pelo controller

a) Na view `planos/index.blade.php`, a mesma chamada `$plano->calcularValorTotal()` produz valores calculados de formas diferentes para cada item porque cada objeto no array é instância de uma subclasse distinta (`PlanoMensal`, `PlanoTrimestral` ou `PlanoAnual`), e cada filha implementa `calcularValorTotal()` com sua própria regra de duração e desconto: isso é **polimorfismo**.
b) Caminho da requisição `GET /planos`: requisição chega em `routes/web.php` → é roteada para `PlanoController@index` → o controller executa `$this->itens()`, que instancia os objetos de `app/Domain/Academia/` (`PlanoMensal`, `PlanoTrimestral`, `PlanoAnual`) + os cadastrados na sessão → passa o array para a view `planos.index` → Blade renderiza o HTML e devolve HTTP 200.

## R06: Detalhe, abort(404) e fallback

### Saídas
```
# GET /planos/99
HTTP/1.1 404 Not Found
Content-Type: text/html; charset=utf-8

# GET /qualquer-coisa
HTTP/1.1 404 Not Found
Content-Type: text/html; charset=utf-8
```

a) Em `/planos/99`, a rota `/planos/{indice}` correspondeu e executou `PlanoController@show(99)`; como o índice `99` não existe no array, o controller chamou `abort(404)` (página 404 padrão do Laravel). Em `/qualquer-coisa`, nenhuma rota correspondeu e a requisição caiu no `Route::fallback()`, que devolveu a view personalizada `nao-encontrada.blade.php` com status 404.
b) Saídas coladas acima.

## R07: JSON pelo controller

### Saídas
```
# GET /planos/json
HTTP/1.1 200 OK
Content-Type: application/json

[{"tipo":"Mensal","nome":"Plano B\u00e1sico","precoBase":120,"duracaoMeses":1,"valorTotal":120},{"tipo":"Trimestral","nome":"Plano Fit","precoBase":110,"duracaoMeses":3,"valorTotal":297},{"tipo":"Anual","nome":"Plano Black","precoBase":100,"duracaoMeses":12,"valorTotal":960}]
```

a) Saída colada acima.
b) Ao devolver `response()->json($this->itens())` sem o `paraArray()`, o JSON retorna objetos vazios (`[{},{},{}]`), pois `json_encode()` do PHP só serializa propriedades `public`, e os atributos de `Plano` e suas filhas são `private`. O `paraArray()` expõe os dados em um array associativo para serialização correta.

## R08: Formulário de cadastro

a) Testes:
1. Enviar vazio: o `validate()` recusou e exibiu erros nos campos obrigatórios (`tipo`, `nome` e `precoBase`).
2. Preço `abc`: o `validate()` recusou com `"The preco base field must be a number."`, mantendo `abc` no campo via `old('precoBase')`.
3. Preço `0`: o `validate()` aceitou (pois `0` é numérico), mas a classe `Plano` lançou `InvalidArgumentException` (`"O preço-base deve ser maior que zero."`) e o `catch` devolveu o erro para a tela.
4. Cadastro certo (ex.: Plano Família, Trimestral, 130.00): redirecionou para `/planos` com a mensagem `"Plano Família (Trimestral) cadastrado com sucesso!"` e o novo plano apareceu na lista.

b) No teste (3), quem recusou foi a **classe de domínio** (`Plano`), e não o `validate()`. O `store()` valida apenas `required|numeric`; ao chamar `$this->criar($dados)` dentro do `try/catch`, o construtor de `Plano` lançou `InvalidArgumentException`, o `catch` capturou `$e->getMessage()` e retornou `back()->withErrors(['precoBase' => $e->getMessage()])->withInput()`, exibindo a mensagem via `@error('precoBase')`.

c)
```
HTTP/1.1 419 unknown status
```
O status é 419 porque o Laravel exige um token CSRF válido em requisições POST. Como o `curl` enviou o POST sem o `_token` da sessão, o middleware de proteção CSRF rejeitou a requisição com 419.

d) A sessão guarda o array `$dados` em vez do objeto `$plano` porque, em versões novas do Laravel (a partir do Laravel 13, que grava sessões em JSON — neste projeto estamos no `Laravel Framework 12.74.0`, cujo `config/session.php` ainda não traz a chave `'serialization'`), objetos com atributos `private` não são serializados corretamente em JSON. Guardar o array `$dados` e remontar o objeto via `$this->criar($dados)` garante compatibilidade.

e) Caminho completo do teste (4): ao clicar em **Cadastrar plano**, o navegador envia `POST /planos` com `@csrf` e os campos → `PlanoController@store` valida com `$request->validate()` → instancia o objeto com `$this->criar($dados)` dentro do `try/catch` → grava `$dados` na sessão com `session()->push('planos', $dados)` → devolve HTTP 302 para `route('planos.index')` com flash `sucesso` → o navegador faz uma segunda requisição `GET /planos` → `PlanoController@index` remonta os objetos fixos + sessão e renderiza `planos.index` com a mensagem no layout (HTTP 200). Ao todo aconteceram **2 requisições** (POST seguido de GET).

## R10: Testes finais e explicações

### route:list
```
  GET|HEAD   / ............................................................................ inicio › routes/web.php:42
  GET|HEAD   inicio .............................................................. inicio.redirect › routes/web.php:37
  GET|HEAD   manutencao ............................................................... manutencao › routes/web.php:32
  GET|HEAD   planos ............................................................. planos.index › PlanoController@index
  POST       planos ............................................................. planos.store › PlanoController@store
  GET|HEAD   planos/json .......................................................... planos.json › PlanoController@json
  GET|HEAD   planos/novo ...................................................... planos.create › PlanoController@create
  GET|HEAD   planos/{indice} ...................................................... planos.show › PlanoController@show
  GET|HEAD   simular/{mensalidade} ....................................................... simular › routes/web.php:23
  GET|HEAD   sobre .......................................................................... sobre › routes/web.php:8
  GET|HEAD   status ....................................................................... status › routes/web.php:13
  GET|HEAD   {fallbackPlaceholder} ................................................................. routes/web.php:65
```

### Caminho de três requisições
1. **Closure:** `GET /simular/100` → rota (`routes/web.php`) → closure → objeto `App\Domain\Academia\PlanoTrimestral` → texto HTTP 200
2. **Controller e view:** `GET /planos` → rota (`routes/web.php`) → `PlanoController@index` → objetos de `App\Domain\Academia` → view `planos.index` → HTML HTTP 200
3. **JSON:** `GET /planos/json` → rota (`routes/web.php`) → `PlanoController@json` → objetos de `App\Domain\Academia` convertidos com `paraArray()` → JSON HTTP 200

### Perguntas de revisão
1. **Diferença entre GET e POST:**
   - **GET** solicita dados sem alterar estado (parâmetros na URL). Ex.: `GET /planos` lista os planos.
   - **POST** envia dados no corpo da requisição para criar/alterar estado (exige `@csrf`). Ex.: `POST /planos` cadastra um novo plano.

2. **`declare(strict_types=1);`** ativa a tipagem estrita no PHP. Com ele ligado, passar `'12'` (string) para um parâmetro `float` lança `TypeError` imediatamente, em vez de converter a string em número.

3. Os atributos são `private` para garantir o **encapsulamento**, impedindo alterações diretas fora da classe sem passar pelas validações do construtor. A view exibe os dados chamando os getters `public` (`getNome()`, `getTipo()`, `getPrecoBase()`, `getDuracaoMeses()`, `calcularValorTotal()`).

4. `{{ $x }}` escapa automaticamente caracteres HTML, protegendo contra XSS. `{!! $x !!}` imprime o HTML bruto sem escapar. `{{ $x }}` é mais seguro e deve ser o padrão sempre.

5. No projeto:
   - **Model** (domínio): `app/Domain/Academia/` (`Plano`, `PlanoMensal`, `PlanoTrimestral`, `PlanoAnual`) — sem banco ainda.
   - **View**: `resources/views/` (`layouts/app.blade.php`, `partials/menu.blade.php`, `inicio.blade.php`, `nao-encontrada.blade.php`, `planos/*.blade.php`).
   - **Controller**: `app/Http/Controllers/PlanoController.php`.

6. Uma rota escrita **abaixo** do `Route::fallback()` **nunca será alcançada**, pois o fallback captura qualquer URL que não tenha sido atendida pelas rotas acima dele.

7. Códigos HTTP no sistema:
   - **200** OK: `/`, `/sobre`, `/status`, `/planos`, `/planos/json` — sucesso.
   - **302** Found: `/inicio` redirecionando para `/`, e `POST /planos` redirecionando para `/planos`.
   - **404** Not Found: `/planos/99` (`abort(404)`), `/simular/abc` e `/qualquer-coisa` (`Route::fallback`).
   - **419** Unknown Status: `POST /planos` enviado sem token CSRF válido.
   - **503** Service Unavailable: `/manutencao`.
