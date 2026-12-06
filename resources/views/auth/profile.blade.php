@extends('layouts.main')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/user_page.css') }}" />

    <div class="area-wrap">
        <div class="area-top-bar" style="max-width: 640px; margin: 0 auto 24px;">
            <div>
                <h1>EDITAR PERFIL</h1>
                <p class="area-subtitle">Consulte e atualize os seus dados de conta.</p>
            </div>
        </div>

        @if(session('status'))
            <div class="contact-feedback-ok" style="max-width: 640px; margin: 0 auto 16px;">{{ session('status') }}</div>
        @endif

        <section class="history-card" style="max-width: 640px; margin: 0 auto;">
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="firstname">NOME</label>
                    <input id="firstname" name="firstname" type="text"
                           value="{{ old('firstname', $user->firstname ?? $user->name ?? '') }}" required />
                </div>

                <div class="form-group">
                    <label for="lastname">APELIDO</label>
                    <input id="lastname" name="lastname" type="text"
                           value="{{ old('lastname', $user->lastname ?? '') }}" />
                </div>

                <div class="form-group">
                    <label for="email">E-MAIL</label>
                    <input id="email" name="email" type="email"
                           value="{{ old('email', $user->email) }}" required />
                </div>

                <button type="submit" class="btn-submit">GUARDAR ALTERAÇÕES</button>
            </form>
        </section>
    </div>
@endsection
