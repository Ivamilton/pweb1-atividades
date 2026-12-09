# Atividade Final da Revisão — Academia Boa Forma (Tema 07)

**Disciplina:** Programação Web I  
**Curso:** Tecnologia em Análise e Desenvolvimento de Sistemas (ADS)  
**Instituição:** IFCE Campus Boa Viagem  
**Professor:** Prof. Dr. Renato William Rodrigues de Souza  
**Estudante:** Ivamilton Júnior  
**Tema:** 07 — Academia (`Academia Boa Forma`)

---

## Sobre o Projeto

Evolução do projeto do sábado letivo (`sabado-letivo`), reorganizando rotas com grupos (`Route::controller`, `prefix`, `name`), adicionando `Route::view`, redirecionamento permanente (`301`), rotas multiverbo (`match` e `any`), simulação com dois parâmetros no controller, área administrativa, `Route::resource` para planos e `InstrutorController` somente leitura.

---

## Mapa de Rotas Final

Saída de `php artisan route:list --except-vendor`, após limpar o cache de rotas:

```text
  GET|HEAD   / ...................................................................... inicio › PaginaController@inicio
  GET|HEAD   admin ............................................................. admin.painel › AdminController@painel
  GET|HEAD   admin/ajuda ................................................................................. admin.ajuda
  POST       admin/limpar ...................................................... admin.limpar › AdminController@limpar
  ANY        catalogo ........................................................ Illuminate\Routing › RedirectController
  GET|POST|HEAD contato ........................................................... contato › PaginaController@contato
  ANY        eco ................................................................................... routes/web.php:40
  GET|HEAD   inicio .............................................................. inicio.redirect › routes/web.php:26
  GET|HEAD   instrutores ............................................... instrutores.index › InstrutorController@index
  GET|HEAD   instrutores/{instrutor} ..................................... instrutores.show › InstrutorController@show
  GET|HEAD   manutencao ................................................................................... manutencao
  GET|HEAD   planos ............................................................. planos.index › PlanoController@index
  POST       planos ............................................................. planos.store › PlanoController@store
  GET|HEAD   planos/create .................................................... planos.create › PlanoController@create
  GET|HEAD   planos/json .......................................................... planos.json › PlanoController@json
  ANY        planos/novo ..................................................... Illuminate\Routing › RedirectController
  GET|HEAD   planos/{indice} ...................................................... planos.show › PlanoController@show
  GET|HEAD   planos/{indice}/simular/{quantidade?} .......................... planos.simular › PlanoController@simular
  GET|HEAD   sobre ............................................................................................. sobre
  GET|HEAD   status ....................................................................... status › routes/web.php:31
  GET|HEAD   {fallbackPlaceholder} ................................................................. routes/web.php:78

                                                                                                   Showing [21] routes
```
