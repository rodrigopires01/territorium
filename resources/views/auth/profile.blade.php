@extends('layouts.main')

@section('content')
    @vite('resources/css/user_page.css')

    <div class="area-wrap">
        <div class="area-top-bar">
            <div>
                <h1>EDITAR PERFIL</h1>
                <p class="area-subtitle">Consulte e atualize os seus dados de conta.</p>
            </div>

            @php
                $role = strtolower(trim((string) (Auth::user()?->role ?? 'researcher')));
            @endphp

            <div class="area-actions">
                <a href="{{ route('user.page') }}"
                   class="btn-panel-outline {{ request()->routeIs('user.page') ? 'is-active' : '' }}">
                    ÁREA DO UTILIZADOR
                </a>

                @if(in_array($role, ['editor', 'admin'], true))
                    <a href="{{ route('editor.page') }}"
                       class="btn-panel-teal {{ request()->routeIs('editor.page') ? 'is-active' : '' }}">
                        ÁREA DE EDIÇÃO
                    </a>
                @endif

                @if($role === 'admin')
                    <a href="{{ route('admin.page') }}"
                       class="btn-panel-crimson {{ request()->routeIs('admin.page') ? 'is-active' : '' }}">
                        ÁREA DE ADMINISTRAÇÃO
                    </a>
                @endif

                <a href="{{ route('profile.edit') }}"
                   class="btn-panel-amber {{ request()->routeIs('profile.edit') ? 'is-active' : '' }}">
                    EDITAR PERFIL
                </a>
            </div>
        </div>

        @if(session('status'))
            <div class="contact-feedback-ok max-w-[640px] mx-auto mt-0 mb-4">{{ session('status') }}</div>
        @endif

        <section class="history-card max-w-[640px] mx-auto my-0">
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="firstname">NOME</label>
                    <input id="firstname" name="firstname" type="text"
                           value="{{ old('firstname', $user->firstname ?? $user->username ?? '') }}" required />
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
