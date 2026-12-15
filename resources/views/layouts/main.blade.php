<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>TERRITORIUM</title>
    <link rel="icon" type="image/png" href="/assets/territorium_logo.png">

    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400..900&family=Inter:wght@300;400;600;700&family=Raleway:wght@300;400;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')

    <script src="/js/javascript.js"></script>
</head>
<body>

<header class="header">
    <a href="/" class="logo">
        <img src="/assets/territorium_logo.png" alt="Logo Territorium">
        <span>TERRITORIUM</span>
    </a>

    {{-- Controlo CSS puro do menu hambúrguer (Tablet e Telemóvel) --}}
    <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-hidden="true" />
    <label for="nav-toggle" class="hamburger-btn" aria-label="Abrir ou fechar menu">
        <span class="hamburger-line"></span>
        <span class="hamburger-line"></span>
        <span class="hamburger-line"></span>
    </label>

    <div class="menu-area">
        <nav class="nav">
            <a href="/">INÍCIO</a>

            @auth
                <a href="{{ url('/create_map') }}">CRIAR MAPA</a>
            @else
                <a href="{{ url('/login') }}">CRIAR MAPA</a>
            @endauth

            <a href="/about">SOBRE</a>
            <a href="#como-citar" data-open-citation-toast>COMO CITAR</a>
            <a href="/contacts">CONTACTOS</a>
        </nav>
        <div class="auth">
            @auth
                <a href="{{ route('user.page') }}" class="btn-area-pessoal">ÁREA PESSOAL - {{ Auth::user()->firstname }} {{ Auth::user()->lastname }}</a>

                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="btn-sair">SAIR</button>
                </form>
            @else
                <a href="/login" class="btn-login">LOGIN</a>
                @if (config('app.registration_enabled'))
                    <a href="/register" class="btn-registar">REGISTAR</a>
                @endif
            @endauth
        </div>
    </div>
</header>

<main class="main">
    @yield('content')
</main>

<footer class="footer">
    <div class="footer-top">
        <span class="footer-titulo">TERRITORIUM — MAPEAMENTO DE FORAIS MEDIEVAIS PORTUGUESES</span>
        <nav class="footer-links">
            <a href="/">INÍCIO</a> |

            @auth
                <a href="{{ url('/create_map') }}">CRIAR MAPA</a>
            @else
                <a href="{{ url('/login') }}">CRIAR MAPA</a>
            @endauth

            <a href="/about">SOBRE</a> |
            <a href="#como-citar" data-open-citation-toast>COMO CITAR</a>
            <a href="/contacts">CONTACTOS</a>
        </nav>
    </div>
    <p class="copyright">© 2026 Universidade dos Açores — Programação Web & História Medieval de Portugal. | Todos os direitos reservados.</p>
</footer>
<script src="{{ asset('js/citation_toast.js') }}"></script>

</body>
</html>
