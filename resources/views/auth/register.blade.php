@extends('layouts.main')

@section('title', 'Criar Conta — Territorium')

@section('content')
    <div class="main-registo">
        <div class="registo-card">
            <h1>Criar Conta</h1>
            <p class="auth-subtitle">Registe-se na plataforma Territorium para aceder aos mapas e dados.</p>

            <form method="POST" action="{{ Route::has('register') ? route('register') : url('/register') }}" novalidate>
                @csrf

                <div class="form-row">
                    {{-- Primeiro Nome --}}
                    <div class="form-group">
                        <label for="firstname">Primeiro Nome</label>
                        <input
                            id="firstname"
                            type="text"
                            name="firstname"
                            value="{{ old('firstname') }}"
                            required
                            autofocus
                            autocomplete="given-name"
                            placeholder="Ex.: Maria"
                            class="@error('firstname') input-error @enderror"
                        >
                        @error('firstname')
                        <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Apelido --}}
                    <div class="form-group">
                        <label for="lastname">Apelido</label>
                        <input
                            id="lastname"
                            type="text"
                            name="lastname"
                            value="{{ old('lastname') }}"
                            required
                            autocomplete="family-name"
                            placeholder="Ex.: Silva"
                            class="@error('lastname') input-error @enderror"
                        >
                        @error('lastname')
                        <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Nome de Utilizador --}}
                <div class="form-group">
                    <label for="username">Nome de Utilizador</label>
                    <input
                        id="username"
                        type="text"
                        name="username"
                        value="{{ old('username') }}"
                        required
                        autocomplete="username"
                        placeholder="Ex.: mariasilva"
                        class="@error('username') input-error @enderror"
                    >
                    @error('username')
                    <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- E-mail --}}
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="exemplo@uac.pt"
                        class="@error('email') input-error @enderror"
                    >
                    @error('email')
                    <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Palavra-passe --}}
                <div class="form-group">
                    <label for="password">Palavra-passe</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="Mínimo de 8 caracteres"
                        class="@error('password') input-error @enderror"
                    >
                    @error('password')
                    <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Confirmar Palavra-passe --}}
                <div class="form-group">
                    <label for="password_confirmation">Confirmar Palavra-passe</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Repita a palavra-passe"
                    >
                </div>

                {{-- Botão de Registo --}}
                <button type="submit" class="btn-submit">
                    Registar
                </button>

                {{-- Link: Já tem conta? Faça login --}}
                <p class="auth-switch">
                    Já tem conta?
                    <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="auth-link">
                        Faça login
                    </a>
                </p>
            </form>
        </div>
    </div>
@endsection
