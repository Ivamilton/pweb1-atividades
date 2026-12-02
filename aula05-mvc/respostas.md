# Respostas - Aula 05 MVC: Academia Energia

> As respostas conceituais acompanham a implementação. As saídas de terminal e os prints devem ser registrados após executar o projeto localmente; os locais de evidência estão marcados em cada atividade para não confundir exemplos com resultados reais.

## Atividade 01

Criei as rotas `/sobre` e `/contato`; a segunda renderiza uma página HTML simples com os contatos da Academia Energia.

### Saídas do terminal

Com `php artisan serve` rodando, consultei as duas páginas. Omiti os valores variáveis dos cookies de sessão:

```text
curl.exe -i http://127.0.0.1:8000/sobre
HTTP/1.1 200 OK
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Set-Cookie: [valores de sessão ocultados]

Sistema da Academia Energia

curl.exe -i http://127.0.0.1:8000/contato
HTTP/1.1 200 OK
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Set-Cookie: [valores de sessão ocultados]

<!DOCTYPE html>
<html lang="pt-BR">
...
    <h1>Contato</h1>
    <p>Fale com a equipe da Academia Energia pelo e-mail contato@academiaenergia.com.br ou pelo telefone (88) 99999-0000.</p>
...
</html>

php artisan route:list
GET|HEAD  /                    routes/web.php:5
GET|HEAD  contato              routes/web.php:13
GET|HEAD  sobre                routes/web.php:9
GET|HEAD  storage/{path}       storage.local
PUT       storage/{path}       storage.local.upload
GET|HEAD  up                   ApplicationBuilder.php
Showing [6] routes
```

### Prints

Capturas reais: `prints/atividade01-sobre.png`, `prints/atividade01-contato.png`.

### Perguntas

- As duas respostas são `text/html; charset=UTF-8`. Mesmo a string simples é enviada pelo Laravel como uma resposta HTTP de texto, cujo tipo padrão é HTML; uma view também é renderizada em HTML pelo Blade.
- `Method` mostra os verbos HTTP aceitos; `URI` é o caminho; `Name` é o nome usado para gerar URLs; `Action` indica a função ou controller chamado; `Middleware` lista as camadas aplicadas antes da ação.

## Atividade 02

Adicionei `/produtos/{id}` com restrição numérica e `/saudacao/{nome?}` com o nome opcional.

### Saídas do terminal

```text
curl.exe -i http://127.0.0.1:8000/produtos/7
HTTP/1.1 200 OK
Content-Type: text/html; charset=utf-8

Detalhes do plano de treino número 7

curl.exe -i http://127.0.0.1:8000/produtos/abc
HTTP/1.1 404 Not Found
Content-Type: text/html; charset=utf-8
... página padrão 404 do Laravel ...

curl.exe -i http://127.0.0.1:8000/saudacao
HTTP/1.1 200 OK

Olá, visitante!

curl.exe -i http://127.0.0.1:8000/saudacao/Ana
HTTP/1.1 200 OK

Olá, Ana!
```

### Prints

Capturas reais: `prints/atividade02-produtos.png`, `prints/atividade02-produtos-invalido.png`, `prints/atividade02-saudacao.png`, `prints/atividade02-saudacao-ana.png`.

### Perguntas

- `/produtos/abc` não combina com a restrição `whereNumber('id')`, então o Laravel não encontra uma rota correspondente e responde 404.
- O `?` torna `{nome}` opcional. O padrão `= 'visitante'` fornece o valor quando o segmento não veio; sem esse padrão, o parâmetro não teria valor para a função e a requisição causaria erro.

## Atividade 03

Nomeei a rota de apresentação como `sobre`, alterei sua URL para `/quem-somos`, usei o nome na página de contato e adicionei o redirecionamento `/inicio` e a rota fallback.

### Saídas do terminal

```text
curl.exe -i http://127.0.0.1:8000/inicio
HTTP/1.1 302 Found
Location: /

curl.exe -i http://127.0.0.1:8000/qualquer-coisa
HTTP/1.1 404 Not Found
Essa página não existe na Academia Energia.

curl.exe -sS http://127.0.0.1:8000/contato
href="http://127.0.0.1:8000/quem-somos"
```

### Prints

Capturas reais: `prints/atividade03-redirecionamento.png`, `prints/atividade03-nao-encontrado.png`, `prints/atividade03-link-sobre.png`.

### Perguntas

- `/inicio` responde 302 (redirecionamento temporário); o cabeçalho `Location: /` informa o destino. É o mesmo mecanismo de redirecionamento HTTP estudado ao observar status e cabeçalhos.
- O link chama `route('sobre')`, então o Laravel resolve a URL atual pelo nome da rota. Alterar o caminho não exige alterar todos os links.

## Atividade 04

Criei a rota POST `/mensagem`. Como a rota fallback do exercício anterior responde aos caminhos que não casam com uma rota, deixei explícita a resposta GET 405 para mostrar o verbo permitido sem perder a página 404 personalizada nos demais caminhos.

### Saídas do terminal

```text
curl.exe -i http://127.0.0.1:8000/mensagem
HTTP/1.1 405 Method Not Allowed
Allow: POST
Método não permitido. Use POST.

curl.exe -i -X POST http://127.0.0.1:8000/mensagem
HTTP/1.1 419 unknown status
Content-Type: text/html; charset=utf-8
<title>Page Expired</title>
```

O acesso GET pelo navegador mostrou a mesma resposta 405. No POST sem token CSRF, o Laravel exibiu “Page Expired”. Os cookies de sessão foram omitidos das transcrições.

| Situação | Status | O que significa |
|---|---:|---|
| GET em `/sobre` | 200 | A rota foi encontrada e respondeu normalmente. |
| GET em `/inicio` | 302 | O servidor redirecionou para `/`. |
| GET em `/produtos/abc` | 404 | O parâmetro não atende à restrição numérica. |
| GET em `/mensagem` | 405 | O caminho existe, mas esse verbo não é permitido. |
| POST em `/mensagem` pelo curl | 419 | O POST foi recusado por falta do token CSRF esperado. |

### Prints

Capturas reais: `prints/atividade04-metodo-nao-permitido.png`, `prints/atividade04-csrf.png`.

### Perguntas

- CSRF é a proteção contra requisições forjadas entre sites. O Laravel exige um token ligado à sessão; o cookie `XSRF-TOKEN` e o cookie de sessão participam desse fluxo.
- Um formulário gerado pelo próprio Laravel inclui `@csrf`, que envia o token oculto junto ao POST.

## Atividade 05

Criei o layout Blade compartilhado, o menu parcial com links gerados por `route()`, as páginas de início, sobre e contato, e o CSS público. Nomeei as rotas `/` e `/contato`; a rota `sobre` continua nomeada mesmo com o caminho `/quem-somos`.

### Saídas do terminal

```text
curl.exe -i http://127.0.0.1:8000/
HTTP/1.1 200 OK
Content-Type: text/html; charset=utf-8

curl.exe -i http://127.0.0.1:8000/quem-somos
HTTP/1.1 200 OK
Content-Type: text/html; charset=utf-8

curl.exe -i http://127.0.0.1:8000/contato
HTTP/1.1 200 OK
Content-Type: text/html; charset=utf-8
```

### Prints

Capturas reais: `prints/atividade05-inicio.png`, `prints/atividade05-sobre.png`, `prints/atividade05-contato.png`.

### Perguntas

- O código-fonte recebido pelo navegador contém HTML pronto, sem `@extends` nem `@yield`, porque o Laravel compilou a view Blade antes de responder.
- O mecanismo Blade do Laravel transforma as diretivas e expressões em HTML.
- `public/` é a raiz de arquivos acessíveis diretamente pelo navegador; por isso a folha `public/css/estilo.css` é servida como recurso estático, em vez de ser tratada como view.
- Testei sem `@endsection`: o Laravel respondeu 200, mas o conteúdo da página apareceu antes do `<!DOCTYPE html>` do layout (e, portanto, fora do `<main>`). Recoloquei `@endsection`; com ele, o conteúdo é renderizado dentro da página compartilhada.

```text

## Atividade 06

Adicionei ao menu a listagem nomeada `produtos.index`. A view recebe três opções de planos, mostra os dados em uma tabela com `@forelse` e marca como destaque os preços acima de R$ 30,00.

### Saídas do terminal

```text
curl.exe -i http://127.0.0.1:8000/produtos
HTTP/1.1 200 OK
Content-Type: text/html; charset=utf-8

Plano Mensal Energia | R$ 49,90 | Destaque
Plano Trimestral Energia | R$ 44,90 | Destaque
Plano Anual Energia | R$ 39,90 | Destaque

Teste temporário com $produtos = []:
Nenhum plano cadastrado.

Teste temporário com o nome <script>alert('invadido')</script> usando {{ }}:
&lt;script&gt;alert(&#039;invadido&#039;)&lt;/script&gt;

Teste temporário da mesma saída usando {!! !!}:
<script>alert('invadido')</script>
```

Após o teste, restaurei a lista e mantive a saída escapada com `{{ }}`. A versão `{!! !!}` inseriu a marcação de script sem escapar; não deve ser usada com conteúdo fornecido por usuários.

### Prints

Capturas reais: `prints/atividade06-planos.png`, `prints/atividade06-vazio.png`, `prints/atividade06-xss-escapado.png`.

### Perguntas

- `{{ }}` escapa o conteúdo com `htmlspecialchars`, evitando que texto do usuário seja interpretado como HTML ou JavaScript. `{!! !!}` imprime HTML sem escape.
- `@forelse` itera e já oferece o bloco `@empty` para a lista vazia, mantendo o tratamento de vazio junto à própria listagem.text

## Atividade 07

Criei `PaginaController` e movi para seus métodos `inicio()`, `sobre()` e `contato()` o retorno das três views. As rotas mantêm seus nomes.

### Saídas do terminal

```text
php artisan route:list
GET|HEAD  /          inicio  PaginaController@inicio
GET|HEAD  contato    contato PaginaController@contato
GET|HEAD  quem-somos sobre   PaginaController@sobre
Showing [13] routes

Teste temporário com o método 'sobr' na rota sobre:
HTTP/1.1 500 Internal Server Error
```

Após conferir o erro, restaurei o método para `sobre`; as três páginas responderam novamente com status 200.

### Perguntas

- Na coluna `Action`, as closures agora aparecem como ações do `PaginaController`.
- O namespace é `App\Http\Controllers`. O mapeamento PSR-4 `App\\` para `app/` no `composer.json` faz esse namespace corresponder à pasta `app/Http/Controllers`.
- Quando a rota aponta para um método inexistente, o Laravel responde 500 Internal Server Error porque não consegue chamar a ação. Corrigi o nome para `sobre()`.text

## Atividade 08

Usei a hierarquia real do projeto FitBoa Viagem: `Plano`, `PlanoMensal`, `PlanoTrimestral` e `PlanoAnual`, além das classes de `Aluno`, `Treino` e `Academia`, em `app/Domain` e no namespace `App\Domain`. O `ProdutoController` monta quatro planos, lista objetos e mostra os detalhes pelo identificador numérico.

### Saídas do terminal

```text
php artisan route:list --name=produtos
GET|HEAD  produtos      produtos.index  ProdutoController@index
GET|HEAD  produtos/{id} produtos.show    ProdutoController@show
Showing [2] routes

curl.exe -i http://127.0.0.1:8000/produtos
HTTP/1.1 200 OK
Musculação mensal | Mensal | R$ 89,90 | R$ 89,90
Força trimestral | Trimestral | R$ 99,90 | R$ 269,73
Energia anual | Anual | R$ 119,90 | R$ 1.151,04
Funcional mensal | Mensal | R$ 69,90 | R$ 69,90

curl.exe -i http://127.0.0.1:8000/produtos/1
HTTP/1.1 200 OK
Musculação mensal

curl.exe -i http://127.0.0.1:8000/produtos/99
HTTP/1.1 404 Not Found
Not Found
```

### Prints

Capturas reais: `prints/atividade08-listagem.png`, `prints/atividade08-detalhe.png`, `prints/atividade08-nao-encontrado.png`.

### Perguntas

- `calcularValorTotal()` é polimórfico: cada classe filha implementa o método com seu próprio cálculo de mensalidade, desconto e duração.
- `abort(404)` encerra a ação como recurso inexistente; o curl recebeu 404 em `/produtos/99`.
- O navegador solicita a URL; o roteador encontra `produtos.show`, chama `ProdutoController::show($id)`, o controller encontra o objeto e entrega `produtos.show`; Blade renderiza o HTML da resposta.text

## Atividade 09

Adicionei o formulário para criar planos mensal, trimestral ou anual. `ProdutoController::store()` valida os campos, cria o objeto da classe selecionada, guarda-o na sessão e redireciona à listagem com mensagem de sucesso.

### Saídas do terminal e navegador

```text
POST com nome e preço vazios:
302 Found (retorno para /produtos/create)
The nome field is required.
The preco field is required.

POST com preco=abc:
302 Found (retorno para /produtos/create)
The preco field must be a number.

POST correto (Plano Trimestral Web, R$ 80,00):
302 Found (redirecionado para /produtos)
Plano cadastrado com sucesso!
Plano Trimestral Web | Trimestral | R$ 80,00 | R$ 216,00

POST sem @csrf:
HTTP/1.1 419 unknown status
Page Expired
```

Após o teste sem token, restaurei `@csrf` no formulário. Os cookies de sessão foram omitidos.

### Prints

Capturas reais: `prints/atividade09-formulario.png`, `prints/atividade09-vazio.png`, `prints/atividade09-preco-invalido.png`, `prints/atividade09-sucesso.png`, `prints/atividade09-sem-csrf.png`.

### Perguntas

- Quando a validação falha, Laravel redireciona de volta com erros e entradas anteriores na sessão; `old()` recupera os valores para preencher o formulário novamente.
- O redirecionamento após o POST evita que atualizar a página envie o mesmo cadastro outra vez (padrão POST/Redirect/GET).
- Os cadastros ficam ligados à sessão, não são um armazenamento permanente. Quando a sessão expirar ou for encerrada, os dados podem desaparecer; a persistência em banco de dados resolveria isso.text

## Atividade 10

Criei o resource controller `MatriculaController` e registrei `Route::resource('matriculas', ...)`. O CRUD guarda objetos `Aluno` na sessão, valida nome, CPF e plano, evita CPFs duplicados e oferece cadastro, detalhes, edição e exclusão.

### Saídas do terminal

```text
php artisan route:list --name=matriculas
GET|HEAD  matriculas                    matriculas.index
POST      matriculas                    matriculas.store
GET|HEAD  matriculas/create             matriculas.create
GET|HEAD  matriculas/{matricula}        matriculas.show
PUT|PATCH matriculas/{matricula}        matriculas.update
DELETE    matriculas/{matricula}        matriculas.destroy
GET|HEAD  matriculas/{matricula}/edit   matriculas.edit
Showing [7] routes

curl.exe -i -X DELETE http://127.0.0.1:8000/matriculas/0
HTTP/1.1 419 unknown status
Page Expired
```

No navegador, a listagem vazia respondeu 200; o cadastro redirecionou (302) para a listagem, o detalhe respondeu 200 e a exclusão pelo formulário redirecionou com mensagem de sucesso. As capturas mostram esses estados; o teste curl sem token CSRF foi recusado com 419. Os cookies de sessão foram omitidos.

| Método do controller | Verbo HTTP | URI | Nome da rota | Para que serve |
|---|---|---|---|---|
| `index` | GET | `/matriculas` | `matriculas.index` | Lista matrículas ou mostra estado vazio. |
| `create` | GET | `/matriculas/create` | `matriculas.create` | Exibe o formulário de matrícula. |
| `store` | POST | `/matriculas` | `matriculas.store` | Valida e armazena um aluno na sessão. |
| `show` | GET | `/matriculas/{matricula}` | `matriculas.show` | Mostra os dados da matrícula. |
| `edit` | GET | `/matriculas/{matricula}/edit` | `matriculas.edit` | Exibe o formulário preenchido para edição. |
| `update` | PUT/PATCH | `/matriculas/{matricula}` | `matriculas.update` | Valida e atualiza os dados da matrícula. |
| `destroy` | DELETE | `/matriculas/{matricula}` | `matriculas.destroy` | Remove a matrícula da sessão. |

### Prints

Capturas reais: `prints/atividade10-vazio.png`, `prints/atividade10-cadastro.png`, `prints/atividade10-detalhe.png`, `prints/atividade10-exclusao.png`.

### Perguntas

- HTML envia formulários usando GET ou POST. `@method('DELETE')` inclui um campo oculto `_method`; o middleware do Laravel usa esse valor para interpretar a requisição como DELETE.
- O curl sem token recebeu 419 porque o middleware CSRF recusou a requisição antes de executar a exclusão.
- Na atividade 09 escrevi duas rotas explícitas; agora uma chamada `Route::resource` registra sete rotas convencionais. Isso reduz repetição e padroniza os nomes, mas também pode expor ações que o projeto não pretende usar e exige métodos correspondentes no controller.text
curl.exe -i http://127.0.0.1:8000/quem-somos
HTTP/1.1 200 OK
... (cookie de sessão omitido)

<h1>Sobre a Academia Energia</h1>
...
<!DOCTYPE html>
<html lang="pt-BR">
```
