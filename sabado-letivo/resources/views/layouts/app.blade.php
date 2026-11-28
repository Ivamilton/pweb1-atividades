<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Academia Boa Forma')</title>
</head>
<body>
    @include('partials.menu')
    <main>
        @yield('conteudo')
    </main>
    <footer>Ivamilton Junior</footer>
</body>
</html>
