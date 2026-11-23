@extends('layouts.main')

@section('content')
    <div class="main-login">
        <div class="login-card">
            <h1>ENTRAR NA CONTA</h1>

            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            @endif

            <form method="POST" action="/login">
                @csrf
                <div class="form-group">
                    <label for="username">USERNAME</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">PASSWORD</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn-submit">FAZER LOGIN</button>
            </form>
        </div>
    </div>
@endsection
