@extends('layouts.main')

@section('title', 'Iniciar Sessão — Territorium')

@section('content')
    <div class="main-login">
        <div class="login-card">
            <h1>Iniciar Sessão</h1>
            <p class="auth-subtitle">Aceda à sua conta para explorar e gerar mapas históricos.</p>

            @if (session('status'))
                <div class="auth-status">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ Route::has('login') ? route('login') : url('/login') }}" novalidate>
                @csrf

                {{-- Campo Nome de Utilizador --}}
                <div class="form-group">
                    <label for="username">Nome de Utilizador</label>
                    <input
                        id="username"
                        type="text"
                        name="username"
                        value="{{ old('username') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Introduza o seu nome de utilizador"
                        class="@error('username') input-error @enderror"
                    >
                </div>

                {{-- Campo Palavra-passe --}}
                <div class="form-group form-group-compact">
                    <label for="password">Palavra-passe</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Introduza a sua palavra-passe"
                        class="@error('password') input-error @enderror"
                    >
                </div>

                {{-- Link: Esqueci-me da palavra-passe --}}
                <div class="auth-forgot-row">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="auth-link">
                            Esqueci-me da palavra-passe
                        </a>
                    @else
                        <a href="{{ url('/login') }}" class="auth-link">
                            Esqueci-me da palavra-passe
                        </a>
                    @endif
                </div>

                {{-- Mostra de erros ENTRE o campo da palavra-passe e o botão de login --}}
                @if ($errors->any())
                    <div class="auth-errors" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Botão de Login --}}
                <button type="submit" class="btn-submit">
                    Entrar
                </button>

                {{-- Link: Não tem conta? Cria uma agora! --}}
                @if (config('app.registration_enabled'))
                    <p class="auth-switch">
                        Não tem conta?
                        <a href="{{ Route::has('register') ? route('register') : url('/register') }}" class="auth-link">
                            Cria uma agora!
                        </a>
                    </p>
                @endif
            </form>
        </div>
    </div>
@endsection
