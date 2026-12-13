@extends('layouts.main')

@section('content')
    @vite('resources/css/user_page.css')
    @vite('resources/css/admin_page.css')

    <div class="area-wrap">
        <div class="area-top-bar">
            <div>
                <h1>ÁREA PESSOAL DO ADMINISTRADOR</h1>
                <p class="area-subtitle">
                    Sessão iniciada como {{ Auth::user()->firstname ?? Auth::user()->username ?? 'Administrador' }} {{ Auth::user()->lastname ?? '' }}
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
            <div class="admin-feedback-ok">{{ session('status') }}</div>
        @endif

        {{-- 4 Cartões de Métricas Globais --}}
        <div class="admin-stats-grid">
            <div class="stat-card">
                <strong class="stat-number">{{ number_format($totalUsers ?? 0, 0, ',', '.') }}</strong>
                <span class="stat-label">UTILIZADORES REGISTADOS</span>
            </div>

            <div class="stat-card">
                <strong class="stat-number">{{ number_format($totalEditors ?? 0, 0, ',', '.') }}</strong>
                <span class="stat-label">EDITORES AUTORIZADOS</span>
            </div>

            <div class="stat-card">
                <strong class="stat-number">{{ number_format($totalEdicoes ?? 0, 0, ',', '.') }}</strong>
                <span class="stat-label">EDIÇÕES NA BASE DE DADOS</span>
            </div>

            <div class="stat-card">
                <strong class="stat-number">{{ number_format($totalDownloads ?? 0, 0, ',', '.') }}</strong>
                <span class="stat-label">DOWNLOADS TOTAIS (MAPAS/CSV)</span>
            </div>
        </div>

        {{-- Gestão de Permissões e Perfis de Utilizadores --}}
        <section class="admin-card">
            <h2 class="admin-section-title">GESTÃO DE PERMISSÕES E PERFIS DE UTILIZADORES</h2>

            <div class="perm-list">
                @forelse($users ?? [] as $u)
                    @php
                        $currentRole = strtolower(trim((string) ($u->role ?? 'researcher')));
                        $fullName = trim(($u->firstname ?? $u->username ?? 'Utilizador') . ' ' . ($u->lastname ?? ''));
                    @endphp

                    <form method="POST" action="{{ route('admin.users.role', $u->id) }}" class="perm-row">
                        @csrf
                        @method('PUT')

                        <div class="perm-user-info">
                            <strong>{{ $fullName }}@if($currentRole === 'researcher') (Investigador)@endif</strong>
                            <span>{{ $u->email }}</span>
                        </div>

                        <div class="perm-controls">
                            <select name="role" class="perm-select" aria-label="Permissão de {{ $fullName }}">
                                <option value="researcher" @selected($currentRole === 'researcher')>Investigador</option>
                                <option value="editor" @selected($currentRole === 'editor')>Editor</option>
                                <option value="admin" @selected($currentRole === 'admin')>Administrador</option>
                            </select>

                            <button type="submit" class="btn-perm-save">GUARDAR PERMISSÃO</button>
                        </div>
                    </form>
                @empty
                    <div class="perm-row">
                        <div class="perm-user-info">
                            <span>Nenhum utilizador encontrado na base de dados.</span>
                        </div>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Duas Colunas: Histórico Global de Edições e Histórico Global de Downloads --}}
        <div class="admin-two-cols">
            <section class="admin-card">
                <h2 class="admin-section-title">HISTÓRICO GLOBAL DE EDIÇÕES</h2>

                <div class="global-feed-list">
                    @forelse($historicoEdicoes ?? [] as $edicao)
                        <div class="global-feed-item">
                            <strong class="feed-title-crimson">{{ $edicao['titulo'] }}</strong>
                            <span class="feed-meta">Autor: {{ $edicao['autor'] }}</span>
                            <span class="feed-time">{{ $edicao['data'] }}</span>
                        </div>
                    @empty
                        <div class="global-feed-item">
                            <span class="feed-meta">Ainda não existem edições registadas na base de dados.</span>
                        </div>
                    @endforelse
                </div>
            </section>

            <section class="admin-card">
                <h2 class="admin-section-title">HISTÓRICO GLOBAL DE DOWNLOADS</h2>

                <div class="global-feed-list">
                    @forelse($historicoDownloads ?? [] as $dl)
                        <div class="global-feed-item">
                            <strong class="feed-title-teal">{{ $dl['titulo'] }}</strong>
                            <span class="feed-meta">Utilizador: {{ $dl['utilizador'] }}</span>
                            <span class="feed-time">{{ $dl['data'] }}</span>
                        </div>
                    @empty
                        <div class="global-feed-item">
                            <span class="feed-meta">Ainda não existem downloads registados.</span>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection
