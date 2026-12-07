@extends('layouts.main')

@section('content')
    <div class="main-register">
        <div class="main-register">
            <h1>CRIAR CONTA</h1>

            @if ($errors->any())
                <div style="background: #fde8e8; color: #8B2628; padding: 12px; border-radius: 6px; margin-bottom: 18px; font-size: 13px;">
                    <ul style="margin-left: 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/register" method="POST">
                @csrf

                <div class="form-group">
                    <label for="primeiro_nome">PRIMEIRO NOME</label>
                    <input type="text" id="primeiro_nome" name="primeiro_nome" required>
                </div>

                <div class="form-group">
                    <label for="ultimo_nome">ULTIMO NOME</label>
                    <input type="text" id="ultimo_nome" name="ultimo_nome" required>
                </div>

                <div class="form-group">
                    <label for="username">USERNAME</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="form-group">
                    <label for="email">E-MAIL</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="password">PASSWORD</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">PASSWORD CONFIRMATION</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                </div>

                <button type="submit" class="btn-submit">CONCLUIR REGISTO</button>
            </form>
        </div>
    </div>
@endsection
