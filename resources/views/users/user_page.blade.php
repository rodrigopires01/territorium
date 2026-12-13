@extends('layouts.main')

@section('content')
    @vite('resources/css/user_page.css')

    <div class="area-wrap">
        <div class="area-top-bar">
            <div>
                <h1>ÁREA PESSOAL DO UTILIZADOR</h1>
                <p class="area-subtitle">
                    Sessão iniciada como {{ Auth::user()->firstname ?? Auth::user()->username ?? 'Utilizador' }} {{ Auth::user()->lastname ?? '' }}
                </p>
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
            <div class="contact-feedback-ok mb-4">{{ session('status') }}</div>
        @endif

        <div class="stats-grid">
            <div class="stat-card">
                <strong class="stat-number">{{ number_format($totalDownloads ?? 0, 0, ',', '.') }}</strong>
                <span class="stat-label">TOTAL DE DOWNLOADS</span>
            </div>

            <div class="stat-card">
                <strong class="stat-number">{{ number_format($totalMapas ?? 0, 0, ',', '.') }}</strong>
                <span class="stat-label">MAPAS (PNG / SVG)</span>
            </div>

            <div class="stat-card">
                <strong class="stat-number">{{ number_format($totalDados ?? 0, 0, ',', '.') }}</strong>
                <span class="stat-label">DATASETS (CSV / XLS)</span>
            </div>
        </div>

        <section class="history-card">
            <h2 class="history-title">HISTÓRICO DE MAPAS E DADOS</h2>

            <div class="history-list">
                @forelse($historico ?? [] as $item)
                    <div class="history-item">
                        <span>{{ $item['data'] }}</span>
                        <span class="history-dot">•</span>
                        <span>{{ $item['tipo'] }}</span>
                        <span class="history-dot">•</span>
                        <span>{{ $item['filtro'] }}</span>
                        <span class="history-dot">•</span>
                        <a href="{{ $item['url'] ?? route('create_map') }}" class="history-link">Transferir Novamente</a>
                    </div>
                @empty
                    <div class="history-item">
                        <span>Ainda não efetuaste nenhum download de mapas ou datasets.</span>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
