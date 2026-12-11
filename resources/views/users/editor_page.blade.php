@extends('layouts.main')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/user_page.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/editor_page.css') }}" />

    <div class="area-wrap">
        <div class="area-top-bar">
            <div>
                <h1>ÁREA PESSOAL DO EDITOR</h1>
                <p class="area-subtitle">
                    Sessão iniciada como {{ Auth::user()->firstname ?? Auth::user()->name ?? 'Editor' }} {{ Auth::user()->lastname ?? '' }}
                </p>
            </div>

            <div class="area-actions">
                <a href="{{ route('user.page') }}" class="btn-panel-outline">ÁREA DO UTILIZADOR</a>
                <a href="{{ route('admin.page') }}" class="btn-panel-crimson">ÁREA DE ADMINISTRAÇÃO</a>
            </div>
        </div>

        {{-- 4 Cartões de Estatísticas --}}
        <div class="editor-stats-grid">
            <div class="stat-card">
                <strong class="stat-number">{{ $totalForais ?? 428 }}</strong>
                <span class="stat-label">FORAIS REGISTADOS</span>
            </div>
            <div class="stat-card">
                <strong class="stat-number">{{ $totalLocalidades ?? 312 }}</strong>
                <span class="stat-label">LOCALIDADES</span>
            </div>
            <div class="stat-card">
                <strong class="stat-number">{{ $totalEmissores ?? 46 }}</strong>
                <span class="stat-label">EMISSORES (ISSUERS)</span>
            </div>
            <div class="stat-card">
                <strong class="stat-number">{{ $minhasEdicoes ?? 29 }}</strong>
                <span class="stat-label">AS MINHAS EDIÇÕES</span>
            </div>
        </div>

        {{-- 1. CRUD DE FORAIS --}}
        <section class="editor-card">
            <div class="editor-card-header">
                <h2>1. GESTÃO DE FORAIS (TITLE -- YEAR)</h2>
                <a href="{{ route('editor.forais.create') }}" class="btn-panel-crimson">ADICIONAR FORAL</a>
            </div>

            <div class="crud-row">
                <label>VER FORAL:</label>
                <select class="crud-select">
                    <option>Foral de Coimbra -- 1179</option>
                </select>
                <button type="button" class="btn-teal-sm">VER</button>
            </div>

            <div class="crud-row">
                <label>EDITAR FORAL:</label>
                <select class="crud-select">
                    <option>Selecionar foral (title -- year)...</option>
                </select>
                <button type="button" class="btn-gold-sm">EDITAR</button>
            </div>

            <div class="crud-row">
                <label>APAGAR FORAL:</label>
                <select class="crud-select">
                    <option>Selecionar foral (title -- year)...</option>
                </select>
                <button type="button" class="btn-crimson-sm">APAGAR</button>
            </div>

            <div class="ficha-box">
                <div class="ficha-title">FICHA SELECIONADA: FORAL DE COIMBRA -- 1179</div>
                <div class="ficha-meta">
                    <strong>Localidade: Coimbra (Distrito de Coimbra)</strong> |
                    <strong>Emissor: D. Afonso Henriques (Rei / Coroa)</strong> |
                    <strong>Data: 1179-05-01</strong>
                </div>
                <div class="ficha-sub">
                    Fonte Documental: ANTT, Gaveta 15, mç. 3, n.º 12 • Palavras-chave: portagem, concelho, foro, privilégio.
                </div>
                <div class="ficha-foot">
                    Coordenadas: 40.2033, -8.4103 • Última revisão: Hoje às 11:42 por {{ Auth::user()->firstname ?? 'Editor' }} {{ Auth::user()->lastname ?? '' }}
                </div>
            </div>
        </section>

        {{-- 2. CRUD LOCALIDADES e 3. CRUD EMISSOR --}}
        <div class="editor-two-cols">
            <section class="editor-card">
                <div class="editor-card-header">
                    <h2>2. GESTÃO DE LOCALIDADES (NAME)</h2>
                    <a href="{{ route('editor.localidades.create') }}" class="btn-panel-amber">ADICIONAR LOCALIDADE</a>
                </div>

                <div class="crud-row">
                    <label>VER:</label>
                    <select class="crud-select">
                        <option>Montemor-o-Velho</option>
                    </select>
                    <button type="button" class="btn-teal-sm">VER</button>
                </div>

                <div class="crud-row">
                    <label>EDITAR:</label>
                    <select class="crud-select">
                        <option>Selecionar localidade (name)...</option>
                    </select>
                    <button type="button" class="btn-gold-sm">EDITAR</button>
                </div>

                <div class="crud-row">
                    <label>APAGAR:</label>
                    <select class="crud-select">
                        <option>Selecionar localidade (name)...</option>
                    </select>
                    <button type="button" class="btn-crimson-sm">APAGAR</button>
                </div>

                <div class="ficha-box">
                    <div class="ficha-title">LOCALIDADE: MONTEMOR-O-VELHO</div>
                    <div class="ficha-meta"><strong>Distrito Atual: Coimbra</strong></div>
                    <div class="ficha-foot">Coordenadas GPS: 40.1758, -8.6836 • 2 Forais associados</div>
                </div>
            </section>

            <section class="editor-card">
                <div class="editor-card-header">
                    <h2>3. GESTÃO DE EMISSOR (ISSUER)</h2>
                    <a href="{{ route('editor.emissores.create') }}" class="btn-panel-teal">ADICIONAR EMISSOR</a>
                </div>

                <div class="crud-row">
                    <label>VER:</label>
                    <select class="crud-select">
                        <option>Ordem de Santiago</option>
                    </select>
                    <button type="button" class="btn-teal-sm">VER</button>
                </div>

                <div class="crud-row">
                    <label>EDITAR:</label>
                    <select class="crud-select">
                        <option>Selecionar emissor (issuer)...</option>
                    </select>
                    <button type="button" class="btn-gold-sm">EDITAR</button>
                </div>

                <div class="crud-row">
                    <label>APAGAR:</label>
                    <select class="crud-select">
                        <option>Selecionar emissor (issuer)...</option>
                    </select>
                    <button type="button" class="btn-crimson-sm">APAGAR</button>
                </div>

                <div class="ficha-box">
                    <div class="ficha-title">EMISSOR: ORDEM DE SANTIAGO</div>
                    <div class="ficha-meta"><strong>Tipologia: Ordens Militares</strong></div>
                    <div class="ficha-foot">Total de cartas outorgadas na base: 14 forais</div>
                </div>
            </section>
        </div>

        {{-- Histórico Recente das Minhas Edições --}}
        <section class="editor-card">
            <h2 class="history-title">HISTÓRICO RECENTE DAS MINHAS EDIÇÕES</h2>

            <div class="history-list">
                <div class="edit-history-item">
                    <div class="edit-history-left">
                        <span class="badge-update">ATUALIZAÇÃO</span>
                        <span>Foral de Coimbra -- 1179 — Corrigidas coordenadas geográficas e transcrição diplomática</span>
                    </div>
                    <span class="edit-history-time">Hoje, 11:42</span>
                </div>

                <div class="edit-history-item">
                    <div class="edit-history-left">
                        <span class="badge-create">CRIAÇÃO</span>
                        <span>Localidade: Montemor-o-Velho (Distrito de Coimbra)</span>
                    </div>
                    <span class="edit-history-time">Ontem, 17:15</span>
                </div>

                <div class="edit-history-item">
                    <div class="edit-history-left">
                        <span class="badge-update">ATUALIZAÇÃO</span>
                        <span>Emissor: Ordem de Santiago — Atualizada tipologia institucional</span>
                    </div>
                    <span class="edit-history-time">18/11/2026</span>
                </div>
            </div>
        </section>
    </div>
@endsection
