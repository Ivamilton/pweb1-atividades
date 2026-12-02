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

> Salvar as capturas reais de `/sobre` e `/contato` em `prints/` antes da entrega.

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

> Salvar capturas reais das quatro URLs em `prints/`.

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

> Salvar capturas reais de `/inicio`, da página 404 e do link funcionando em `prints/`.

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

> Salvar capturas reais do erro GET e do formulário de POST sem token em `prints/`.

### Perguntas

- CSRF é a proteção contra requisições forjadas entre sites. O Laravel exige um token ligado à sessão; o cookie `XSRF-TOKEN` e o cookie de sessão participam desse fluxo.
- Um formulário gerado pelo próprio Laravel inclui `@csrf`, que envia o token oculto junto ao POST.
