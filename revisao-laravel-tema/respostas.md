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
