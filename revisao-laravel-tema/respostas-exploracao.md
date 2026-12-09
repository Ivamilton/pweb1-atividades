# Respostas — Atividade de exploração Laravel

## Bloco A — O caminho de uma requisição

### A1. Caminho de `GET /planos`

1. O navegador envia `GET /planos` para o servidor.
2. `public/index.php` é a entrada da requisição; carrega o autoload do Composer e inicializa a aplicação.
3. `bootstrap/app.php` registra `routes/web.php` para as rotas do site. O middleware `web` prepara recursos como sessão e CSRF.
4. Em `routes/web.php`, o resource `planos` encontra `GET /planos`, nome `planos.index`, e chama `PlanoController@index`.
5. `app/Http/Controllers/PlanoController.php`, no método `index()`, obtém os planos e retorna `view('planos.index', ['planos' => ...])`.
6. Laravel localiza `resources/views/planos/index.blade.php`. Essa view estende `resources/views/layouts/app.blade.php`, que inclui `resources/views/partials/menu.blade.php` e insere o conteúdo em `@yield('conteudo')`.
7. Blade monta o HTML final, que o servidor devolve ao navegador.

### A2. `public/index.php`

`public/index.php` é o front controller: recebe as requisições que o servidor web encaminha para a aplicação, carrega `vendor/autoload.php`, inicializa `bootstrap/app.php` e entrega a requisição ao Laravel. A URL `/planos` não precisa corresponder a `public/planos.php`: o roteador compara o verbo e o caminho com `routes/web.php` e chama a ação declarada.

### A3. Exemplo de rota improvisada, comparado aos planos

**a) Caminho de uma página de detalhe:** para `GET /planos/1`, o resource em `routes/web.php` chama `PlanoController@show`. O Laravel fornece `1` ao parâmetro `$indice`; o controller seleciona o plano, prepara `plano` e `indice` e retorna `resources/views/planos/show.blade.php`. Essa view usa o layout e o menu comuns.

**b) Problemas de colocar tudo numa closure que monta HTML:**

- mistura roteamento, dados, regra de negócio e apresentação no `web.php`;
- acessar diretamente um índice que não existe pode causar aviso/erro em vez de uma resposta controlada;
- não valida o formato do parâmetro;
- concatenar dados em HTML dificulta escapar a saída e aumenta o risco de injeção;
- dificulta reaproveitar layout, menu e view;
- não separa o comportamento num controller e numa classe de domínio.

Na Academia, os dados e cálculos ficam em `PlanoController` e nas classes `app/Domain/Academia/Plano*.php`; a rota limita o parâmetro e a view monta a tela.

**c) Resultado dos caminhos equivalentes:** `/planos/abc` retorna **404**, porque `Route::pattern('indice', '[0-9]+')` só aceita números. `/planos/999` também retorna **404**: o formato é válido, mas não há plano naquele índice e `PlanoController::show()` executa `abort(404)`. `/planos/0` mostra o primeiro plano.

**d) Arquivos que fazem o trabalho:** `routes/web.php` declara o resource; `app/Http/Controllers/PlanoController.php` implementa `show()`; `app/Domain/Academia/Plano.php` e suas subclasses representam e calculam os planos; `resources/views/planos/show.blade.php` apresenta o detalhe.

### A4. HTML recebido em `/sobre`

Primeiras dez linhas capturadas do HTML servido:

```html
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre | Tema 07</title>
    <style>
        :root {
            --bg-page: #f1f5f9;
            --bg-surface: #ffffff;
```

`resources/views/sobre.blade.php` contém `@extends('layouts.app')` e as sections. `resources/views/layouts/app.blade.php` tem os `@yield` e o `@include('partials.menu')`. Blade interpreta essas diretivas no servidor; o navegador recebe o HTML resultante, não o código Blade.

## Bloco B — Criar e rodar um projeto Laravel

### B1. Ferramentas e verificação

- **PHP:** executa o Laravel; `php -v` mostrou PHP 8.2.33.
- **Composer:** instala as dependências PHP; `composer --version` não foi reconhecido neste PowerShell, embora as dependências do projeto já estejam em `vendor`.
- **Git:** controla versões; `git --version` mostrou Git 2.54.0.
- **Node.js/npm:** `node --version` mostrou v24.19.0 e `npm.cmd --version` mostrou 11.19.0. O comando `npm --version` foi bloqueado pela política de execução do PowerShell; o estilo atual da Academia está nas views e não depende de um build do Vite para ser servido.

### B2. Versões do projeto

`composer.json` declara PHP `^8.2` e `laravel/framework` `^12.0`. No ambiente verificado, `php -v` informou **PHP 8.2.33** e `php artisan --version` informou **Laravel Framework 12.74.0**. A versão do PHP precisa atender à faixa exigida pelo Laravel e pelas dependências.

### B3. Criação e servidor local

Para criar um projeto novo chamado `academia`, o comando é:

```powershell
composer create-project laravel/laravel academia
```

Ele cria a pasta do projeto, baixa o esqueleto Laravel, instala as dependências em `vendor` e executa os scripts de criação configurados pelo projeto. Neste repositório a Academia já existe, então não se deve executar esse comando sobre a pasta atual.

Para iniciar o servidor de desenvolvimento, dentro da pasta do projeto:

```powershell
php artisan serve
```

O servidor ocupa o terminal enquanto está ativo; um segundo terminal fica disponível para comandos Artisan, Git e `curl`.

### B4. `.env`

`.env` guarda configurações locais, como `APP_NAME`, `APP_DEBUG`, `APP_URL`, conexão de banco e `APP_KEY`. Ele é ignorado pelo Git porque pode conter chaves e valores específicos da máquina. Um clone começa por `.env.example`: copie-o para `.env`, ajuste os valores locais e gere a chave com `php artisan key:generate`.

### B5. Comandos da revisão

| Comando | Para que serve |
|---|---|
| `php -v` | Confere a versão do PHP. |
| `composer --version` | Confere o Composer; neste terminal, não está disponível no `PATH`. |
| `composer install` | Instala as dependências registradas em `composer.lock`. |
| `composer create-project laravel/laravel academia` | Cria um novo projeto Laravel chamado `academia`. |
| `php artisan --version` | Mostra a versão do Laravel instalado. |
| `php artisan serve` | Inicia o servidor local de desenvolvimento. |
| `php artisan route:list --except-vendor` | Lista as rotas da aplicação sem as rotas de pacotes/framework. |
| `php artisan route:list --name=planos` | Filtra pelo nome das rotas. |
| `php artisan route:list --path=admin` | Filtra pelos caminhos que contêm `admin`. |
| `php artisan route:cache` | Compila e grava o cache de rotas. |
| `php artisan route:clear` | Remove o cache de rotas. |
| `php artisan optimize:clear` | Limpa os caches de otimização da aplicação. |
| `php artisan make:controller PlanoController --resource` | Gera um controller com as ações convencionais de resource. |
| `php artisan make:view planos.show` | Gera uma view Blade no caminho correspondente ao nome pontuado. |
| `curl.exe -I http://127.0.0.1:8000/catalogo` | Consulta somente os cabeçalhos HTTP da URL. |
| `git status --short` | Mostra arquivos alterados e não rastreados. |
| `git diff --no-index rotas-antes.txt rotas-depois.txt` | Compara dois arquivos fora da comparação normal do Git. |
| `git add <arquivo>` | Prepara arquivos para o próximo commit. |
| `git commit -m "mensagem"` | Registra as alterações preparadas. |
| `git push` | Envia commits locais para o remoto. |

## Bloco C — Pastas do Laravel

### C1. Pastas e arquivos

| Caminho | Finalidade e relação com a Academia |
|---|---|
| `app/Http/Controllers` | Controllers. A revisão usa `PaginaController`, `PlanoController`, `InstrutorController` e `AdminController`. |
| `app/Models` | Models Eloquent. Há um `User.php` padrão; não há `Plano.php` Eloquent. |
| `app/Domain/Academia` | Classes de domínio `Plano`, `PlanoMensal`, `PlanoTrimestral` e `PlanoAnual`; foram usadas para calcular os planos. |
| `routes/web.php` | Rotas do site; foi o principal arquivo da revisão de rotas. |
| `routes/console.php` | Comandos Artisan definidos pelo projeto; não foi alterado. |
| `resources/views` | Views Blade; contém páginas de planos, instrutores, contato, administração e layout. |
| `public` | Raiz pública e front controller `index.php`; contém arquivos estáticos públicos. |
| `database` | SQLite, migrations, factories e seeders. Os cadastros de planos desta atividade ficam na sessão, não em uma tabela de planos. |
| `vendor` | Dependências instaladas pelo Composer; não editar manualmente. |
| `bootstrap` | Inicialização da aplicação; `bootstrap/app.php` registra as rotas web e a rota de health check. |
| `config` | Configurações padrão do Laravel; não foi alterado na revisão. |
| `tests` | Testes automatizados; existe um teste básico da resposta da página inicial. |
| `composer.json` | Dependências e scripts Composer do projeto. |
| `.env` | Configurações locais; não deve ser enviado ao Git. |
| `.env.example` | Modelo de configuração versionado para quem clonar o projeto. |
| `storage/logs` | Logs da aplicação; consultei `storage/logs/laravel.log` para o erro mais recente. |

### C2. Arquivo de log

O arquivo é `storage/logs/laravel.log` (o projeto usa canal de log em arquivo). A primeira linha da entrada de erro mais recente no checkout consultado foi:

```text
[2026-12-09 16:18:09] local.ERROR: Unable to prepare route [planos] for serialization. Another route has already been assigned name [planos.index].
```

Ela registra a demonstração temporária de nome duplicado; o nome foi removido de `routes/web.php` depois do teste.

### C3. Models e dados de planos

`app/Models/User.php` representa o usuário padrão do Laravel e usa Eloquent. A Academia não tem um model Eloquent `Plano`: os planos são objetos de domínio em `app/Domain/Academia`. Os três planos fixos são criados em `PlanoController::itens()` e os novos cadastros ficam na sessão. Portanto, a lista não é carregada de uma tabela de planos.

### C4. CSS e `asset()`

Este projeto não tem `public/css/estilo.css`: grande parte do CSS está em `<style>` nas views e no layout `resources/views/layouts/app.blade.php`. Se o estilo for separado, o arquivo público pode ficar em `public/css/estilo.css`, e o layout pode referenciá-lo com `<link rel="stylesheet" href="{{ asset('css/estilo.css') }}">`. `asset()` monta a URL pública do recurso sem fixar o host/caminho manualmente.

### C5. Página 404 do framework

A página padrão do framework está em `vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/views/404.blade.php`. Ela não deve ser editada, pois `vendor` é gerado pelo Composer e pode ser substituído numa instalação/atualização. A Academia tem sua própria página em `resources/views/nao-encontrada.blade.php`, usada por `Route::fallback` em `routes/web.php`.

### C6. Arquivo de rotas e health check

Em `bootstrap/app.php`, `withRouting()` aponta as páginas do site para `routes/web.php` e os comandos para `routes/console.php`. O parâmetro `health: '/up'` registra o endpoint de saúde `/up` sem uma rota escrita manualmente em `web.php`.

## Bloco D — Rotas

### D1. Onde ficam as rotas

As páginas do site ficam em `routes/web.php`; comandos de console ficam em `routes/console.php`. Não há `routes/api.php` configurado neste projeto novo Laravel 12. Se a Academia precisar de uma API, pode-se instalar a estrutura com `php artisan install:api`.

### D2. Rota Sobre e métodos HTTP

Exemplo da rota atual:

```php
Route::view('/sobre', 'sobre', [
    'sistema' => 'Academia Boa Forma',
    'tema' => 'Tema 07 — Academia',
    'versao' => '2.0',
])->name('sobre');
```

O verbo é `GET` (também atende `HEAD`), o endereço é `/sobre`, a ação entrega a view `resources/views/sobre.blade.php` com os dados e o nome é `sobre`. `GET` consulta/exibe; `POST` envia dados. Por exemplo, `/contato` aceita ambos: GET exibe o formulário e POST valida a mensagem.

### D3. Parâmetros e restrições

O detalhe usa `/planos/{indice}`. `Route::pattern('indice', '[0-9]+')` em `AppServiceProvider` restringe o parâmetro a dígitos. Acessar `/planos/0` mostra o Plano Básico; `/planos/abc` não combina com o padrão e retorna 404; `/planos/999` combina com o formato, mas não existe esse índice, então o controller também retorna 404. `/planos` sem parâmetro atende a rota de listagem.

### D4. Parâmetro opcional

A simulação está em `/planos/{indice}/simular/{quantidade?}`. O `?` torna `quantidade` opcional e o método `PlanoController::simular(Request $request, int $indice, float $quantidade = 1)` fornece o padrão `1`. Sem esse padrão, chamar `/planos/0/simular` deixaria o método sem um argumento obrigatório e causaria `ArgumentCountError`.

### D5. `Route::view`, controller e redirecionamento

`Route::view` é adequada para uma página direta como `/sobre`; `PaginaController` é usado quando há lógica, como validar o POST de `/contato`. `/catalogo` é um redirecionamento permanente para `/planos`: `curl.exe -I http://127.0.0.1:8766/catalogo` respondeu **301 Moved Permanently**. Um redirecionamento 302 seria temporário; o 301 comunica que o destino mudou permanentemente.

### D6. Verbos em `/contato`

`routes/web.php` declara `Route::match(['get', 'post'], '/contato', 'contato')`. Nos testes locais:

| Requisição | Resultado | Motivo |
|---|---:|---|
| `GET /contato` | 200 | Verbo permitido; mostra o formulário. |
| `POST /contato` sem token | 419 | CSRF do middleware `web` bloqueia a requisição. |
| `DELETE /contato` | 405 | A rota não aceita DELETE. |

`Route::any` aceitaria DELETE na etapa de roteamento, mas não desativaria a proteção CSRF para verbos que alteram estado.

### D7. Nomes de rota

O nome `sobre` permite gerar o link pelo menu com `route('sobre')`, sem escrever `/sobre` manualmente. Se o caminho da rota mudar para `/quem-somos` mantendo `name('sobre')`, o helper passa a gerar `/quem-somos`; os templates que chamam `route('sobre')` continuam iguais. Ao fazer uma demonstração desse tipo, deve-se restaurar o caminho original após o teste.

### D8. O helper `route()`

`route()` recebe o nome da rota e, quando necessário, os valores dos parâmetros. No Tinker deste projeto:

```text
route('planos.show', 2)
http://localhost/planos/2

route('planos.simular', ['indice' => 0, 'quantidade' => 2.5])
http://localhost/planos/0/simular/2.5
```

Sem o parâmetro obrigatório, por exemplo `route('planos.show')`, Laravel informa que falta `indice`. No Tinker, o host vem de `APP_URL=http://localhost`; durante uma requisição web, a URL pode usar o host e a porta da requisição, como `127.0.0.1:8000`.

### D9. `route:list` e filtros

`php artisan route:list --except-vendor` mostra método, URI, nome e ação da rota. `-v` também detalha middleware. `--name=planos` filtra nomes; `--path=admin` filtra caminhos; `--method=POST` filtra pelo verbo. Os filtros ajudam a localizar rotas por diferentes critérios sem ler todo o arquivo.

### D10. Grupos de rotas

O grupo de `PaginaController` evita repetir a classe nas rotas de início e contato. O grupo de planos combina `Route::controller(PlanoController::class)`, `prefix('planos')` e `name('planos.')`: concentra o controller e evita repetir o prefixo do caminho e dos nomes. O grupo administrativo usa `prefix('admin')`, `name('admin.')` e `AdminController`, produzindo caminhos `/admin/...` e nomes `admin.*`. Sem grupos, as rotas ainda poderiam funcionar, mas repetiriam essas configurações.

### D11. Cache de rotas

`php artisan route:cache` compila as rotas para `bootstrap/cache/routes-v7.php`; `route:clear` remove esse arquivo; `optimize:clear` limpa os caches de otimização. O cache acelera a aplicação publicada, mas durante o desenvolvimento uma rota nova pode não aparecer até limpar o cache. Na demonstração, a rota temporária retornou 404 com o cache antigo e 200 depois do `route:clear`.

## Bloco E — Controllers

### E1. Criar e localizar um controller

O comando é `php artisan make:controller PlanoController`. O arquivo fica em `app/Http/Controllers/PlanoController.php`, no namespace `App\Http\Controllers`, e a classe herda de `Controller`. Para gerar os métodos convencionais de resource, pode-se usar `php artisan make:controller PlanoController --resource`. O controller de planos já existe neste projeto.

### E2. Como a rota escolhe controller e método

O grupo atual começa com `Route::controller(PaginaController::class)`. Dentro dele, `'contato'` indica o método `contato()` de `app/Http/Controllers/PaginaController.php`. Sem o import `use App\Http\Controllers\PaginaController;` no topo de `routes/web.php`, a classe poderia ser resolvida no namespace errado e Laravel apresentaria erro de classe não encontrada.

### E3. Parâmetro da URL para o controller

Em `GET /planos/2`, o valor do segmento `{indice}` chega ao argumento `$indice` de `PlanoController::show(int $indice)`. A restrição global exige dígitos e o tipo `int` expressa o tipo esperado pelo método. Valores da query string, como `?formato=json`, são dados separados dos segmentos do caminho.

### E4. Dados do controller para a view

`PlanoController::index()` retorna `view('planos.index', ['planos' => $this->itens()])`; a chave `planos` fica disponível como `$planos` na view. `show()` passa `plano` e `indice`, usados como `$plano` e `$indice` em `resources/views/planos/show.blade.php`. Se a chave não for enviada ou tiver outro nome, a view que espera `$plano`/`$planos` acusará variável indefinida.

### E5. Caminho de um plano até a view

Para `GET /planos/1`, a rota resource passa `1` como `$indice` a `PlanoController::show()`. O controller seleciona o segundo elemento da lista (índices começam em zero), o Plano Fit, e retorna `view('planos.show', ['plano' => ..., 'indice' => 1])`. A view não lê a URL por conta própria: recebe os dados do controller.

| Etapa | Arquivo e linhas | Variável/dado |
|---|---|---|
| Rota | `routes/web.php:58` | Resource `planos`; o parâmetro foi configurado como `{indice}`. |
| Controller | `app/Http/Controllers/PlanoController.php:60, 69-70` | `$indice` localiza o objeto e as chaves `plano` e `indice` são enviadas à view. |
| View | `resources/views/planos/show.blade.php:3, 159` | `$plano` fornece o título e o nome exibido; `$indice` também gera os links de simulação. |

### E6. `Route::resource`

Um resource padrão cria `index`, `create`, `store`, `show`, `edit`, `update` e `destroy`; `make:controller --resource` gera os métodos correspondentes. A Academia limita planos com `only(['index', 'create', 'store', 'show'])` e instrutores com `except(['create', 'store', 'edit', 'update', 'destroy'])`. `/planos/create` abre o formulário; `/instrutores/create` não tem rota `create`, então é interpretado como `{instrutor}` e o controller retorna 404 para esse valor.

### E7. Métodos privados

`PlanoController::itens()` é privado porque é um auxiliar interno usado pelos métodos públicos `index`, `show`, `json` e `simular`; não é uma ação que deva ser chamada diretamente por uma rota. `show()` chama `abort(404)` quando o índice não existe, para não exibir um plano inexistente.

### E8. Cadastro de plano (`store`)

Em `PlanoController::store(Request $request)`, o `Request` contém os dados enviados; `$request->validate(...)` valida modalidade, nome e preço; `session()->push('planos', $dados)` guarda os dados na sessão; por fim, `redirect()->route('planos.index')->with(...)` redireciona à lista e exibe uma mensagem flash. O redirect segue o padrão Post/Redirect/Get e evita reenviar o formulário ao atualizar a página. O formulário `resources/views/planos/create.blade.php` envia para `route('planos.store')` e contém `@csrf`.

## Bloco F — Views e Blade

### F1. Localização das views

As views ficam em `resources/views` e usam a extensão `.blade.php`. Por exemplo, `view('planos.show')` corresponde a `resources/views/planos/show.blade.php`; os pontos representam pastas. `php artisan make:view planos.show` pode gerar essa view (ela já existe na Academia).

### F2. Layout e diretivas

`resources/views/planos/index.blade.php` usa `@extends('layouts.app')`, define `@section('titulo', 'Planos')` e preenche `@section('conteudo')`. `resources/views/layouts/app.blade.php` tem `@yield('titulo')`, `@yield('conteudo')` e inclui o menu com `@include('partials.menu')`. Os nomes de `section` e `yield` precisam corresponder; se forem diferentes, o espaço esperado fica vazio.

### F3. Rodapé e menu

O rodapé comum está em `resources/views/layouts/app.blade.php`; alterá-lo ali afeta todas as páginas que estendem esse layout. O menu fica em `resources/views/partials/menu.blade.php`, incluído pelo layout. O item Contato já existe e usa `route('contato')`; a rota e a view correspondente também já existem.

### F4. Acrescentar um campo ao cadastro

Exemplo de campo adicional: `objetivo` do plano. Seria preciso:

1. adicionar o campo e sua mensagem de erro em `resources/views/planos/create.blade.php`, usando `old('objetivo')`;
2. validar `objetivo` em `PlanoController::store()`;
3. decidir se o campo faz parte do domínio: se sim, acrescentar propriedade/construtor/getter a `Plano` e subclasses e incluí-lo em `paraArray()`;
4. atualizar a reconstrução de objetos em `PlanoController::criar()`, que hoje consome somente `tipo`, `nome` e `precoBase`;
5. exibir o campo nas views de listagem/detalhe e no JSON, se esse for o comportamento desejado.

Os dados cadastrados ficam na sessão, não numa tabela. Embora a sessão guarde o array validado, `itens()` reconstrói objetos e `criar()` atualmente descarta atributos desconhecidos. Se não atualizar esse caminho, o campo poderá ser aceito no formulário e não aparecer na lista. Os planos fixos também precisam de um valor padrão ou o campo deve ser opcional.

### F5. Escape de saída

`{{ $nome }}` escapa HTML. Se o valor for `<i>Ana</i>`, o navegador mostra as tags como texto, sem formatar o nome como itálico. `{!! $nome !!}` imprime HTML sem escape e pode executar conteúdo malicioso; só deve ser usado para HTML confiável. O escape padrão ajuda a prevenir XSS.

### F6. `@forelse`, `@empty` e condições

`resources/views/planos/index.blade.php` usa `@forelse ($planos as $indice => $plano)` e `@empty` para mostrar “Nenhum plano cadastrado” caso a lista esteja vazia. `@foreach` sozinho não fornece esse bloco vazio. A view também usa `@if` para mostrar o desconto quando o objeto oferece `getDesconto()`. Não há um texto “Esgotado” no projeto da Academia; isso exigiria um atributo/condição de disponibilidade.

### F7. Partes do formulário

Em `resources/views/planos/create.blade.php`, `action="{{ route('planos.store') }}"` aponta para a rota de cadastro; `@csrf` gera o token oculto; `old('nome')` repõe o valor após falha de validação; `@error('nome')` mostra a mensagem. O token pode ser visto no código-fonte HTML como um campo `_token`. Remover `@csrf` faz o POST ser recusado pelo middleware e retornar 419.

## Bloco G — Convenções

### G1. Tabela de convenções da Academia

| Item | Exemplo |
|---|---|
| Controller | `PlanoController`, em `app/Http/Controllers/PlanoController.php`. |
| Classe de domínio | `Plano`, `PlanoMensal`, `PlanoTrimestral`, em `app/Domain/Academia`. |
| View | `planos.index` corresponde a `resources/views/planos/index.blade.php`. |
| Nome de rota | `planos.index`, `planos.show`, `planos.create`. |
| Endereço | `/planos`, `/planos/create`, `/planos/{indice}`. |
| Ações resource | `index`, `create`, `store`, `show`; as outras foram excluídas neste caso. |
| Parâmetro resource | O parâmetro convencional foi explicitado como `indice` com `->parameters(['planos' => 'indice'])`; padrão numérico aplicado em `Route::pattern`. |

### G2. Por que seguir convenções?

Convenções tornam os arquivos previsíveis para quem conhece Laravel e reduzem diferenças entre o nome usado pela rota, controller e view. Por exemplo, `Route::resource('planos', PlanoController::class)` gera nomes `planos.index`/`planos.show`; `view('planos.index')` aponta para a pasta e arquivo esperados. O parâmetro `indice` foi declarado explicitamente e precisa ser consistente na rota, no controller e nos links.

## Bloco H — Erros comuns

### H1. Causa, camada e correção

| Mensagem | Causa/camada | Como corrigir na Academia |
|---|---|---|
| `'php' não é reconhecido` | Terminal: PHP não instalado ou fora do `PATH`. | Instalar PHP compatível, adicionar ao `PATH` e confirmar com `php -v`. |
| `Failed to listen on 127.0.0.1:8000` | Servidor: porta ocupada por outro `artisan serve`. | Encerrar o servidor anterior ou iniciar com `php artisan serve --port=8001`. |
| `404 Not Found` | Rota/recurso inexistente ou parâmetro sem correspondência. | Conferir `route:list`, caminho e restrições; `/planos/abc` é 404 por não ser numérico. |
| `405 Method Not Allowed` | Roteamento: caminho existe, mas o verbo não é aceito. | Usar o verbo declarado ou declarar outro; `/contato` aceita GET e POST, não DELETE. |
| `419 Page Expired` | Middleware web/CSRF: token ou sessão ausente/inválida. | Incluir `@csrf` no form e enviar a sessão/token; o POST de `curl` sem token recebe 419. |
| `Target class [PaginaController] does not exist` | Resolução de classe/namespace. | Conferir arquivo, namespace e `use App\Http\Controllers\PaginaController;`. |
| `Route [horario] not defined` | Geração de URL: nome não existe. | Usar um nome registrado, como `route('planos.index')` ou `route('contato')`. |
| `Missing required parameter for [Route: planos.show]` | Geração de URL sem o parâmetro obrigatório. | Passar o índice, por exemplo `route('planos.show', $indice)`. |
| `ArgumentCountError: Too few arguments` | Controller recebeu menos parâmetros do que exige. | Tornar o segmento opcional com valor padrão, como `$quantidade = 1`, ou fornecer o parâmetro. |
| `Undefined variable $planos` | Controller/view: a view não recebeu a chave esperada. | Retornar `view('planos.index', ['planos' => ...])`. |
| `View [planos.lista] not found` | Nome/caminho da view incorreto. | Usar `planos.index` para `resources/views/planos/index.blade.php`. |
| Página sem estilo | View/layout ou recurso CSS não carregado. | Conferir se a página estende `layouts.app`; se CSS for externo, conferir arquivo em `public` e URL criada por `asset()`. |

### H2. Três erros provocados no projeto

As requisições foram feitas contra o servidor local da Academia, sem deixar mudanças no código:

| Teste | Primeira linha/status | Causa e correção |
|---|---|---|
| `GET /planos/abc` | `HTTP/1.1 404 Not Found` | `indice` só aceita números; usar um índice numérico existente. |
| `DELETE /contato` | `HTTP/1.1 405 Method Not Allowed` | `/contato` só aceita GET e POST; enviar um desses verbos ou declarar DELETE se o sistema realmente precisar. |
| `POST /contato` sem CSRF | `HTTP/1.1 419 unknown status` (`Page Expired`) | Falta token/sessão; enviar o formulário da view, que inclui `@csrf`. |

## Bloco I — Síntese: página Contato

### I1. Passo a passo baseado na Academia Boa Forma

A página de contato da Academia já existe; não é necessário duplicar a rota:

1. Em `routes/web.php`, o grupo `Route::controller(PaginaController::class)` declara `Route::match(['get', 'post'], '/contato', 'contato')->name('contato')`.
2. `app/Http/Controllers/PaginaController.php`, método `contato(Request $request)`, mostra `resources/views/contato.blade.php` no GET e valida `mensagem` no POST.
3. `resources/views/contato.blade.php` estende `layouts.app`, envia o formulário para `route('contato')`, inclui `@csrf` e mostra erros/valores anteriores.
4. `resources/views/partials/menu.blade.php` já tem o link Contato com `route('contato')`; o layout inclui esse menu em todas as páginas.
5. Para incluir um telefone, passe o número real da Academia do controller à view e renderize-o com `{{ $telefone }}`. O telefone não está definido nos arquivos atuais, então não inventei um número.
6. Confira `php artisan route:list --name=contato`, inicie `php artisan serve` e abra `/contato`. Teste um GET, um POST válido pelo formulário e uma mensagem curta para conferir a validação. Um POST manual sem token deve retornar 419.

## 12 perguntas de revisão

### 1. O que é uma rota, e por que o Laravel usa rotas em vez de deixar a URL acessar os arquivos direto?

Uma rota é uma regra que associa um verbo HTTP e um endereço a uma ação. Na Academia, `GET /planos` chama `PlanoController@index`. O Laravel encaminha as requisições pelo front controller `public/index.php`, então o endereço não precisa corresponder a um arquivo PHP; o que não foi declarado pode retornar 404, e a lógica de acesso fica centralizada.

### 2. O que vai no `routes/web.php`? Por que o projeto novo não tem o `routes/api.php`, e como criá-lo?

`routes/web.php` declara as rotas do site, como `/`, `/contato` e `/planos`, e usa o middleware `web`, que oferece sessão, cookies e proteção CSRF. Em projetos Laravel 11 ou 12, `routes/api.php` não precisa vir instalado, pois nem todo projeto tem API. Quando a Academia precisar de endpoints de API, `php artisan install:api` instala a estrutura de API e cria esse arquivo.

### 3. Qual a diferença entre `{nome}` e `{nome?}` numa rota? O que mais o parâmetro opcional exige?

`{nome}` é obrigatório; `{quantidade?}` pode ser omitido. Na simulação dos planos, `PlanoController::simular()` declara `$quantidade = 1`, valor padrão necessário para a chamada funcionar quando o segmento opcional não vier na URL.

### 4. Quando usar `Route::view` e quando usar `Route::redirect`? Qual a diferença entre os códigos 302 e 301?

`Route::view` entrega diretamente uma view para páginas simples, como `/sobre`. `Route::redirect` envia o navegador para outro endereço. O código 302 indica um redirecionamento temporário; 301 indica que a mudança é permanente. Na Academia, `/catalogo` redireciona permanentemente para `/planos`.

### 5. Para que servem `Route::any` e `Route::match`? Por que um POST feito pelo `curl` recebe 419?

`Route::any` aceita todos os verbos HTTP; `Route::match` aceita somente os verbos listados. A rota `/contato` usa `match` com GET e POST: GET mostra o formulário e POST valida a mensagem. Um POST feito pelo `curl` sem sessão e token CSRF válido pode receber 419 porque o middleware `web` bloqueia a requisição antes de chegar ao controller.

### 6. Por que dar nome às rotas? O que a função `route()` faz?

O nome é um identificador estável para gerar URLs sem escrever o caminho manualmente nos templates. `route('planos.index')`, por exemplo, gera o endereço atual da listagem; se o caminho mudar, os links que usam esse nome continuam corretos. Nomes repetidos devem ser evitados porque podem apontar para uma rota inesperada e fazem `route:cache` falhar.

### 7. Por que tirar a lógica da rota e colocar num controller? Como a rota indica qual método chamar?

Separar a lógica em controllers deixa `routes/web.php` como mapa de endereços e agrupa o comportamento por assunto, facilitando manutenção e reutilização. Uma rota pode indicar `[PlanoController::class, 'index']`; no grupo `Route::controller(PaginaController::class)`, a classe é declarada uma vez e cada rota informa o método, como `'contato'`.

### 8. Como um parâmetro da URL chega ao controller e, depois, à view?

Em `/planos/1`, o Laravel captura `1` do segmento `{indice}` e o passa ao argumento `$indice` de `PlanoController::show(int $indice)`. O controller busca o plano correspondente e retorna `view('planos.show', ['plano' => ..., 'indice' => $indice])`. A view recebe esses valores como `$plano` e `$indice`; ela não precisa ler a URL diretamente.

### 9. O que fazem `@extends`, `@section`, `@yield` e `@include`?

`@extends('layouts.app')` faz a página usar o layout comum. A página preenche áreas desse layout com `@section`, e o layout define onde elas aparecem com `@yield`. `@include('partials.menu')` insere o menu reutilizável. Assim, as páginas da Academia compartilham cabeçalho, navegação e rodapé sem duplicar o HTML.

### 10. O que um grupo de rotas economiza? O que fazem `Route::controller`, `prefix` e `name` num grupo?

Um grupo evita repetir configurações compartilhadas. `Route::controller` define o controller usado pelas rotas; `prefix` acrescenta um trecho aos caminhos, como `admin`; `name` acrescenta um prefixo aos nomes, como `admin.`. O grupo administrativo da Academia, por exemplo, gera `/admin`, `/admin/ajuda` e nomes `admin.painel` e `admin.ajuda`.

### 11. O que o `Route::resource` cria? E o comando `make:controller --resource`? Para que servem `->only` e `->except`?

`Route::resource` declara as sete ações convencionais de um recurso: `index`, `create`, `store`, `show`, `edit`, `update` e `destroy`. `php artisan make:controller PlanoController --resource` gera um controller com métodos para essas ações. `->only([...])` mantém somente as ações indicadas; `->except([...])` remove as indicadas. A Academia usa `only` para limitar as rotas de planos e `except` para deixar instrutores somente para consulta.

### 12. Para que servem `route:cache` e `route:clear`? Por que não usar o cache durante o desenvolvimento?

`php artisan route:cache` compila e salva as rotas em `bootstrap/cache` para acelerar a aplicação em produção; `php artisan route:clear` remove esse arquivo e faz o Laravel voltar a ler `routes/web.php`. Em desenvolvimento, mudanças feitas no arquivo podem não aparecer enquanto o cache antigo estiver ativo. Na demonstração da Academia, a rota temporária respondeu 404 antes de limpar o cache e 200 depois.
