<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Academia Boa Forma') | Tema 07</title>
    <style>
        :root {
            --bg-page: #f1f5f9;
            --bg-surface: #ffffff;
            --bg-dark: #0f172a;
            --bg-dark-alt: #1e293b;
            --border-subtle: #e2e8f0;
            --text-main: #0f172a;
            --text-muted: #475569;
            --text-light: #94a3b8;
            --accent: #2563eb;
            --accent-hover: #1d4ed8;
            --accent-soft: #eff6ff;
            --success-bg: #ecfdf5;
            --success-border: #a7f3d0;
            --success-text: #065f46;
            --danger: #dc2626;
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --shadow-sm: 0 1px 3px rgba(15, 23, 42, 0.06), 0 1px 2px rgba(15, 23, 42, 0.04);
            --shadow-md: 0 10px 25px -5px rgba(15, 23, 42, 0.08), 0 4px 10px -4px rgba(15, 23, 42, 0.04);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Inter, sans-serif;
            background: var(--bg-page);
            color: var(--text-main);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: var(--bg-dark);
            color: #ffffff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .topbar-inner {
            max-width: 1080px;
            margin: 0 auto;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            text-decoration: none;
            color: #ffffff;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--accent), #0ea5e9);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
        }

        .brand-text h1 {
            font-size: 1.15rem;
            font-weight: 700;
            letter-spacing: -0.01em;
            line-height: 1.2;
        }

        .brand-text p {
            font-size: 0.78rem;
            color: var(--text-light);
            letter-spacing: 0.02em;
        }

        nav ul {
            list-style: none;
            display: flex;
            align-items: center;
            gap: 0.35rem;
            flex-wrap: wrap;
        }

        nav ul li a {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            padding: 0.5rem 0.85rem;
            border-radius: var(--radius-sm);
            transition: all 0.15s ease;
        }

        nav ul li a:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }

        nav ul li a.active {
            background: var(--accent);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.35);
        }

        main {
            flex: 1;
            width: 100%;
            max-width: 1080px;
            margin: 2.25rem auto;
            padding: 0 1.5rem;
        }

        .alert-sucesso {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background: var(--success-bg);
            border: 1px solid var(--success-border);
            color: var(--success-text);
            padding: 0.9rem 1.15rem;
            border-radius: var(--radius-md);
            margin-bottom: 1.75rem;
            font-size: 0.925rem;
            font-weight: 500;
            box-shadow: var(--shadow-sm);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.65rem 1.25rem;
            border-radius: var(--radius-sm);
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-primary {
            background: var(--accent);
            color: #ffffff;
        }

        .btn-primary:hover {
            background: var(--accent-hover);
            transform: translateY(-1px);
        }

        .btn-dark {
            background: var(--bg-dark);
            color: #ffffff;
        }

        .btn-dark:hover {
            background: var(--bg-dark-alt);
            transform: translateY(-1px);
        }

        .btn-outline {
            background: var(--bg-surface);
            color: var(--text-main);
            border: 1px solid var(--border-subtle);
        }

        .btn-outline:hover {
            background: var(--bg-page);
            border-color: #cbd5e1;
        }

        footer {
            background: var(--bg-dark);
            color: var(--text-light);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding: 1.5rem;
            font-size: 0.825rem;
        }

        .footer-inner {
            max-width: 1080px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .icon-svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }
    </style>
    @stack('styles')
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ route('inicio') }}" class="brand">
                <span class="brand-icon">
                    <svg class="icon-svg" style="width:22px;height:22px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6.5 6.5h11"/>
                        <path d="M6.5 17.5h11"/>
                        <path d="M6 20v-2a6 6 0 1 1 12 0v2"/>
                        <path d="M6 4v2a6 6 0 1 0 12 0V4"/>
                    </svg>
                </span>
                <div class="brand-text">
                    <h1>Academia Boa Forma</h1>
                    <p>Planos Mensal · Trimestral · Anual</p>
                </div>
            </a>

            @include('partials.menu')
        </div>
    </header>

    <main>
        @if(session('sucesso'))
            <div class="alert-sucesso">
                <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                <span>{{ session('sucesso') }}</span>
            </div>
        @endif

        @yield('conteudo')
    </main>

    <footer>
        <div class="footer-inner">
            <span>&copy; {{ date('Y') }} Ivamilton Junior — Academia Boa Forma</span>
            <span>Laravel {{ app()->version() }} · PHP {{ phpversion() }}</span>
        </div>
    </footer>
</body>
</html>
