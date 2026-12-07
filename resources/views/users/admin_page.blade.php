@extends('layouts.main')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/user_page.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/admin_page.css') }}" />

    <div class="area-wrap">
        <div class="area-top-bar">
            <div>
                <h1>ÁREA PESSOAL DO ADMINISTRADOR</h1>
                <p class="area-subtitle">
                    Sessão iniciada como {{ Auth::user()->firstname ?? Auth::user()->name ?? 'Administrador' }} {{ Auth::user()->lastname ?? '' }}
                </p>
            </div>

            <div class="area-actions">
                <a href="{{ route('user.page') }}" class="btn-panel-outline">ÁREA DO UTILIZADOR</a>
                <a href="{{ route('editor.page') }}" class="btn-panel-teal">ÁREA DE EDIÇÃO</a>
            </div>
        </div>

        @if(session('status'))
            <div class="admin-feedback-ok">{{ session('status') }}</div>
        @endif

        {{-- 4 Cartões de Métricas Globais --}}
        <div class="admin-stats-grid">
            <div class="stat-card">
                <strong class="stat-number">{{ $totalUsers ?? 184 }}</strong>
                <span class="stat-label">UTILIZADORES REGISTADOS</span>
            </div>

            <div class="stat-card">
                <strong class="stat-number">{{ $totalEditors ?? 12 }}</strong>
                <span class="stat-label">EDITORES AUTORIZADOS</span>
            </div>

            <div class="stat-card">
                <strong class="stat-number">{{ $totalEdicoes ?? 643 }}</strong>
                <span class="stat-label">EDIÇÕES NA BASE DE DADOS</span>
            </div>

            <div class="stat-card">
                <strong class="stat-number">{{ number_format($totalDownloads ?? 1240, 0, ',', '.') }}</strong>
                <span class="stat-label">DOWNLOADS TOTAIS (MAPAS/CSV)</span>
            </div>
        </div>

        {{-- Gestão de Permissões e Perfis de Utilizadores --}}
        <section class="admin-card">
            <h2 class="admin-section-title">GESTÃO DE PERMISSÕES E PERFIS DE UTILIZADORES</h2>

            <div class="perm-list">
                @forelse($users ?? [] as $u)
                    @php
                        $currentRole = strtolower(trim((string) ($u->role ?? 'user')));
                        $fullName = trim(($u->firstname ?? $u->name ?? 'Utilizador') . ' ' . ($u->lastname ?? ''));
                    @endphp

                    <form method="POST" action="{{ route('admin.users.role', $u->id) }}" class="perm-row">
                        @csrf
                        @method('PUT')

                        <div class="perm-user-info">
                            <strong>{{ $fullName }}@if($currentRole === 'user') (Investigador)@endif</strong>
                            <span>{{ $u->email }}</span>
                        </div>

                        <div class="perm-controls">
                            <select name="role" class="perm-select" aria-label="Permissão de {{ $fullName }}">
                                <option value="user" @selected($currentRole === 'user')>Investigador</option>
                                <option value="editor" @selected($currentRole === 'editor')>Editor</option>
                                <option value="admin" @selected($currentRole === 'admin')>Administrador</option>
                            </select>

                            <button type="submit" class="btn-perm-save">GUARDAR PERMISSÃO</button>
                        </div>
                    </form>
                @empty
                    <div class="perm-row">
                        <div class="perm-user-info">
                            <strong>Daniela Gabriel</strong>
                            <span>daniela.gabriel@uac.pt</span>
                        </div>
                        <div class="perm-controls">
                            <select class="perm-select">
                                <option selected>Editor</option>
                                <option>Investigador</option>
                                <option>Administrador</option>
                            </select>
                            <button type="button" class="btn-perm-save">GUARDAR PERMISSÃO</button>
                        </div>
                    </div>

                    <div class="perm-row">
                        <div class="perm-user-info">
                            <strong>Prof. Doutor Mário Viana</strong>
                            <span>mario.viana@uac.pt</span>
                        </div>
                        <div class="perm-controls">
                            <select class="perm-select">
                                <option selected>Editor</option>
                                <option>Investigador</option>
                                <option>Administrador</option>
                            </select>
                            <button type="button" class="btn-perm-save">GUARDAR PERMISSÃO</button>
                        </div>
                    </div>

                    <div class="perm-row">
                        <div class="perm-user-info">
                            <strong>Rodrigo Pires</strong>
                            <span>rodrigo.pires@uac.pt</span>
                        </div>
                        <div class="perm-controls">
                            <select class="perm-select">
                                <option>Investigador</option>
                                <option>Editor</option>
                                <option selected>Administrador</option>
                            </select>
                            <button type="button" class="btn-perm-save">GUARDAR PERMISSÃO</button>
                        </div>
                    </div>

                    <div class="perm-row">
                        <div class="perm-user-info">
                            <strong>João Silva (Investigador)</strong>
                            <span>j.silva@fcsh.unl.pt</span>
                        </div>
                        <div class="perm-controls">
                            <select class="perm-select">
                                <option selected>Investigador</option>
                                <option>Editor</option>
                                <option>Administrador</option>
                            </select>
                            <button type="button" class="btn-perm-save">GUARDAR PERMISSÃO</button>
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
                            <strong class="feed-title-crimson">Editou Foral de Coimbra -- 1179</strong>
                            <span class="feed-meta">Autor: Daniela Gabriel (Editor)</span>
                            <span class="feed-time">20/11/2026 11:42</span>
                        </div>

                        <div class="global-feed-item">
                            <strong class="feed-title-crimson">Criou Emissor: Ordem de Avis</strong>
                            <span class="feed-meta">Autor: Prof. Mário Viana (Editor)</span>
                            <span class="feed-time">19/11/2026 18:10</span>
                        </div>

                        <div class="global-feed-item">
                            <strong class="feed-title-crimson">Criou Localidade: Montemor-o-Velho</strong>
                            <span class="feed-meta">Autor: Daniela Gabriel (Editor)</span>
                            <span class="feed-time">19/11/2026 17:15</span>
                        </div>

                        <div class="global-feed-item">
                            <strong class="feed-title-crimson">Alterou permissão de João Silva</strong>
                            <span class="feed-meta">Autor: Rodrigo Pires (Admin)</span>
                            <span class="feed-time">18/11/2026 14:30</span>
                        </div>

                        <div class="global-feed-item">
                            <strong class="feed-title-crimson">Removeu registo duplicado: Foral de Silves</strong>
                            <span class="feed-meta">Autor: Prof. Mário Viana (Editor)</span>
                            <span class="feed-time">17/11/2026 10:05</span>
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
                            <strong class="feed-title-teal">Mapa - Distritos: Coimbra, Évora</strong>
                            <span class="feed-meta">Utilizador: João Silva (j.silva@fcsh.unl.pt)</span>
                            <span class="feed-time">20/11/2026 12:18</span>
                        </div>

                        <div class="global-feed-item">
                            <strong class="feed-title-teal">Dados - Outorgante: Rei</strong>
                            <span class="feed-meta">Utilizador: Ana Martins (ana.m@letras.up.pt)</span>
                            <span class="feed-time">20/11/2026 09:50</span>
                        </div>

                        <div class="global-feed-item">
                            <strong class="feed-title-teal">Mapa - Período: 1150-1300</strong>
                            <span class="feed-meta">Utilizador: Daniela Gabriel (daniela.gabriel@uac.pt)</span>
                            <span class="feed-time">19/11/2026 21:04</span>
                        </div>

                        <div class="global-feed-item">
                            <strong class="feed-title-teal">Dados - Ordens Militares</strong>
                            <span class="feed-meta">Utilizador: Carlos Mendes (c.mendes@uevora.pt)</span>
                            <span class="feed-time">19/11/2026 16:40</span>
                        </div>

                        <div class="global-feed-item">
                            <strong class="feed-title-teal">Mapas - Forais de D. Dinis</strong>
                            <span class="feed-meta">Utilizador: Sofia Costa (sofia.costa@uc.pt)</span>
                            <span class="feed-time">18/11/2026 15:12</span>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection
