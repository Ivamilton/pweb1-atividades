<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') | Academia Energia</title>
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
</head>
<body>
    @include('partials.menu')

    @if (session('sucesso'))
        <p class="mensagem-sucesso">{{ session('sucesso') }}</p>
    @endif

    <main class="container">
        @yield('conteudo')
    </main>

    <footer>Programação Web I | IFCE Campus Boa Viagem</footer>
</body>
</html>
