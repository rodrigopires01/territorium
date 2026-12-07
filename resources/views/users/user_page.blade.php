@extends('layouts.main')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/user_page.css') }}" />

    {{--
    @php
        $role = strtolower(trim((string) (Auth::user()->role ?? 'user')));
        $hasPrivilegedAccess = in_array($role, ['editor', 'admin'], true);
    @endphp
    --}}

    <div class="area-wrap">
        <div class="area-top-bar">
            <div>
                <h1>ÁREA PESSOAL DO UTILIZADOR</h1>
                <p class="area-subtitle">
                    Sessão iniciada como {{ Auth::user()->firstname ?? Auth::user()->name ?? 'Utilizador' }} {{ Auth::user()->lastname ?? '' }}
                </p>
            </div>

            <div class="area-actions-row">
                <a href="{{ route('editor.page') }}" class="btn-panel-teal">ÁREA DE EDIÇÃO</a>
                <a href="{{ route('admin.page') }}" class="btn-panel-crimson">ÁREA DE ADMINISTRAÇÂO</a>
                <a href="{{ url('/profile') }}" class="btn-panel-amber">EDITAR PERFIL</a>
            </div>

                {{--
                @if($hasPrivilegedAccess)
                    <div class="area-actions-row">
                        @if(in_array($role, ['editor', 'admin'], true))
                            <a href="{{ route('editor.page') }}" class="btn-panel-teal">IR PARA ÁREA DE EDIÇÃO</a>
                        @endif

                        @if($role === 'admin')
                            <a href="{{ route('admin.page') }}" class="btn-panel-crimson">IR PARA ÁREA DE ADMINISTRAÇÃO</a>
                        @endif
                    </div>
                @endif
                --}}
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <strong class="stat-number">{{ $totalDownloads ?? 18 }}</strong>
                <span class="stat-label">TOTAL DE DOWNLOADS</span>
            </div>

            <div class="stat-card">
                <strong class="stat-number">{{ $totalMapas ?? 10 }}</strong>
                <span class="stat-label">MAPAS (PNG / SVG)</span>
            </div>

            <div class="stat-card">
                <strong class="stat-number">{{ $totalDados ?? 8 }}</strong>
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
                        <a href="{{ $item['url'] ?? url('/create_map') }}" class="history-link">Transferir Novamente</a>
                    </div>
                @empty
                    <div class="history-item">
                        <span>17/11/2026</span>
                        <span class="history-dot">•</span>
                        <span>Prancha Cartográfica (PNG)</span>
                        <span class="history-dot">•</span>
                        <span>Outorgante: D. Manuel I</span>
                        <span class="history-dot">•</span>
                        <a href="{{ url('/create_map') }}" class="history-link">Transferir Novamente</a>
                    </div>

                    <div class="history-item">
                        <span>16/11/2026</span>
                        <span class="history-dot">•</span>
                        <span>Dados do Mapa (CSV)</span>
                        <span class="history-dot">•</span>
                        <span>Distrito: Coimbra</span>
                        <span class="history-dot">•</span>
                        <a href="{{ url('/create_map') }}" class="history-link">Transferir Novamente</a>
                    </div>

                    <div class="history-item">
                        <span>17/11/2026</span>
                        <span class="history-dot">•</span>
                        <span>Prancha Cartográfica (PNG)</span>
                        <span class="history-dot">•</span>
                        <span>Outorgante: D. Manuel I</span>
                        <span class="history-dot">•</span>
                        <a href="{{ url('/create_map') }}" class="history-link">Transferir Novamente</a>
                    </div>

                    <div class="history-item">
                        <span>16/11/2026</span>
                        <span class="history-dot">•</span>
                        <span>Dados do Mapa (CSV)</span>
                        <span class="history-dot">•</span>
                        <span>Distrito: Coimbra</span>
                        <span class="history-dot">•</span>
                        <a href="{{ url('/create_map') }}" class="history-link">Transferir Novamente</a>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
