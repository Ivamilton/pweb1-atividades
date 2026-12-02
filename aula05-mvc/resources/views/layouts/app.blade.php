<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') — FitBoa Viagem</title>
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
</head>
<body>
    @include('partials.menu')

    <main>
        @if (session('sucesso'))
            <div class="mensagem sucesso" role="status">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                <span>{{ session('sucesso') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mensagem erro" role="alert">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <span>Confira os campos destacados e tente novamente.</span>
            </div>
        @endif

        @yield('conteudo')
    </main>

    <footer>
        <p>&copy; {{ now()->year }} <strong>FitBoa Viagem</strong> — Sistema Web Orientado a Objetos em PHP | IFCE Campus Boa Viagem</p>
    </footer>
</body>
</html>
