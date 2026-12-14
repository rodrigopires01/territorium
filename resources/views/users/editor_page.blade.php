@extends('layouts.main')

@section('content')
    @vite('resources/css/user_page.css')
    @vite('resources/css/editor_page.css')

    @php
        $role = strtolower(trim((string) (Auth::user()?->role ?? 'researcher')));
    @endphp

    <div class="area-wrap">
        <div class="area-top-bar">
            <div>
                <h1>ÁREA PESSOAL DO EDITOR</h1>
                <p class="area-subtitle">
                    Sessão iniciada como {{ Auth::user()->firstname ?? Auth::user()->username ?? 'Editor' }} {{ Auth::user()->lastname ?? '' }}
                </p>
            </div>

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
            <div class="admin-feedback-ok" style="margin-bottom: 1rem;">{{ session('status') }}</div>
        @endif

        {{-- 4 Cartões de Estatísticas --}}
        <div class="editor-stats-grid">
            <div class="stat-card">
                <strong class="stat-number">{{ number_format($totalForais ?? 0, 0, ',', '.') }}</strong>
                <span class="stat-label">FORAIS REGISTADOS</span>
            </div>
            <div class="stat-card">
                <strong class="stat-number">{{ number_format($totalLocalidades ?? 0, 0, ',', '.') }}</strong>
                <span class="stat-label">LOCALIDADES</span>
            </div>
            <div class="stat-card">
                <strong class="stat-number">{{ number_format($totalEmissores ?? 0, 0, ',', '.') }}</strong>
                <span class="stat-label">EMISSORES (ISSUERS)</span>
            </div>
            <div class="stat-card">
                <strong class="stat-number">{{ number_format($minhasEdicoes ?? 0, 0, ',', '.') }}</strong>
                <span class="stat-label">AS MINHAS EDIÇÕES</span>
            </div>
        </div>

        {{-- 1. GESTÃO DE FORAIS --}}
        <section class="editor-card">
            <div class="editor-card-header">
                <h2>1. GESTÃO DE FORAIS (TITLE -- YEAR)</h2>
                <a href="{{ route('editor.forais.create') }}" class="btn-panel-crimson">ADICIONAR FORAL</a>
            </div>

            <form method="GET" action="{{ route('editor.page') }}" class="crud-row">
                @if($selectedLocality)<input type="hidden" name="locality_id" value="{{ $selectedLocality->id }}">@endif
                @if($selectedIssuer)<input type="hidden" name="issuer_id" value="{{ $selectedIssuer->id }}">@endif

                <label for="ver_foral_id">FORAL:</label>
                <select id="ver_foral_id" name="foral_id" class="crud-select" onchange="this.form.submit()" @disabled($forais->isEmpty())>
                    <option value="">Selecionar foral (title -- year)...</option>
                    @foreach($forais as $f)
                        <option value="{{ $f->id }}" @selected($selectedForal?->id === $f->id)>
                            {{ $f->title ?? 'Foral #' . $f->id }} -- {{ $f->year ?? 's/d' }}
                        </option>
                    @endforeach
                </select>
            </form>

            @if($selectedForal)
                @php
                    $ultimoAutor = $selectedForal->editedUser ?? $selectedForal->createdUser;
                    $nomeAutor = $ultimoAutor
                        ? trim("{$ultimoAutor->firstname} {$ultimoAutor->lastname}")
                        : 'Sistema';

                    $textoLocalidades = $selectedForal->localities->isNotEmpty()
                        ? $selectedForal->localities->map(fn ($l) => "{$l->locality} ({$l->current_district})")->join('; ')
                        : '—';

                    $textoEmissores = $selectedForal->issuers->isNotEmpty()
                        ? $selectedForal->issuers->map(fn ($e) => "{$e->name} ({$e->type})")->join('; ')
                        : '—';

                    $textoCoordenadas = $selectedForal->localities->isNotEmpty()
                        ? $selectedForal->localities->map(fn ($l) => "{$l->locality}: {$l->latitude}, {$l->longitude}")->join(' | ')
                        : '—';
                @endphp
                <div class="ficha-box">
                    <div class="ficha-title">
                        FICHA SELECIONADA: {{ mb_strtoupper($selectedForal->title ?? 'Foral #' . $selectedForal->id) }} -- {{ $selectedForal->year ?? 's/d' }}
                    </div>
                    <div class="ficha-meta">
                        <strong>Localidades ({{ $selectedForal->localities->count() }}): {{ $textoLocalidades }}</strong> |
                        <strong>Emissores ({{ $selectedForal->issuers->count() }}): {{ $textoEmissores }}</strong> |
                        <strong>Data: {{ $selectedForal->date ?? $selectedForal->year ?? '—' }}</strong>
                    </div>
                    <div class="ficha-sub">
                        Fonte Documental: {{ $selectedForal->source ?: 'Não especificada' }}
                        @if($selectedForal->summary || $selectedForal->transcription)
                            • {{ \Illuminate\Support\Str::limit($selectedForal->summary ?: $selectedForal->transcription, 130) }}
                        @endif
                    </div>
                    <div class="ficha-foot">
                        Coordenadas: {{ $textoCoordenadas }}
                        • Última revisão: {{ $selectedForal->updated_at?->format('d/m/Y H:i') ?? '—' }} por {{ $nomeAutor }}
                    </div>

                    <div style="display: flex; gap: 10px; margin-top: 14px; justify-content: flex-end;">
                        <a href="{{ route('editor.forais.edit', $selectedForal) }}" class="btn-gold-sm" style="text-decoration: none;">
                            EDITAR
                        </a>
                        <a href="{{ route('editor.forais.delete', $selectedForal) }}" class="btn-crimson-sm" style="text-decoration: none;">
                            APAGAR
                        </a>
                    </div>
                </div>
            @endif
        </section>

        {{-- 2. GESTÃO DE LOCALIDADES e 3. GESTÃO DE EMISSOR --}}
        <div class="editor-two-cols">
            {{-- 2. LOCALIDADES --}}
            <section class="editor-card">
                <div class="editor-card-header">
                    <h2>2. GESTÃO DE LOCALIDADES (NAME)</h2>
                    <a href="{{ route('editor.localidades.create') }}" class="btn-panel-amber">ADICIONAR LOCALIDADE</a>
                </div>

                <form method="GET" action="{{ route('editor.page') }}" class="crud-row">
                    @if($selectedForal)<input type="hidden" name="foral_id" value="{{ $selectedForal->id }}">@endif
                    @if($selectedIssuer)<input type="hidden" name="issuer_id" value="{{ $selectedIssuer->id }}">@endif

                    <label for="ver_locality_id">LOCALIDADE:</label>
                    <select id="ver_locality_id" name="locality_id" class="crud-select" onchange="this.form.submit()" @disabled($localidades->isEmpty())>
                        <option value="">Selecionar localidade (name)...</option>
                        @foreach($localidades as $loc)
                            <option value="{{ $loc->id }}" @selected($selectedLocality?->id === $loc->id)>
                                {{ $loc->locality }}
                            </option>
                        @endforeach
                    </select>
                </form>

                @if($selectedLocality)
                    <div class="ficha-box">
                        <div class="ficha-title">LOCALIDADE: {{ mb_strtoupper($selectedLocality->locality) }}</div>
                        <div class="ficha-meta">
                            <strong>Distrito Atual: {{ $selectedLocality->current_district }}</strong>
                            @if($selectedLocality->current_municipality && $selectedLocality->current_municipality !== $selectedLocality->locality)
                                • Concelho: {{ $selectedLocality->current_municipality }}
                            @endif
                        </div>
                        <div class="ficha-foot">
                            Coordenadas GPS: {{ $selectedLocality->latitude }}, {{ $selectedLocality->longitude }}
                            • {{ $selectedLocality->forais_count }} {{ $selectedLocality->forais_count === 1 ? 'Foral associado' : 'Forais associados' }}
                        </div>

                        <div style="display: flex; gap: 10px; margin-top: 14px; justify-content: flex-end;">
                            <a href="{{ route('editor.localidades.edit', $selectedLocality) }}" class="btn-gold-sm" style="text-decoration: none;">
                                EDITAR
                            </a>
                            <a href="{{ route('editor.localidades.delete', $selectedLocality) }}" class="btn-crimson-sm" style="text-decoration: none;">
                                APAGAR
                            </a>
                        </div>
                    </div>
                @endif
            </section>

            {{-- 3. EMISSORES --}}
            <section class="editor-card">
                <div class="editor-card-header">
                    <h2>3. GESTÃO DE EMISSOR (ISSUER)</h2>
                    <a href="{{ route('editor.emissores.create') }}" class="btn-panel-teal">ADICIONAR EMISSOR</a>
                </div>

                <form method="GET" action="{{ route('editor.page') }}" class="crud-row">
                    @if($selectedForal)<input type="hidden" name="foral_id" value="{{ $selectedForal->id }}">@endif
                    @if($selectedLocality)<input type="hidden" name="locality_id" value="{{ $selectedLocality->id }}">@endif

                    <label for="ver_issuer_id">EMISSOR:</label>
                    <select id="ver_issuer_id" name="issuer_id" class="crud-select" onchange="this.form.submit()" @disabled($emissores->isEmpty())>
                        <option value="">Selecionar emissor (issuer)...</option>
                        @foreach($emissores as $em)
                            <option value="{{ $em->id }}" @selected($selectedIssuer?->id === $em->id)>
                                {{ $em->name }}
                            </option>
                        @endforeach
                    </select>
                </form>

                @if($selectedIssuer)
                    <div class="ficha-box">
                        <div class="ficha-title">EMISSOR: {{ mb_strtoupper($selectedIssuer->name) }}</div>
                        <div class="ficha-meta"><strong>Tipologia: {{ $selectedIssuer->type }}</strong></div>
                        <div class="ficha-foot">
                            Total de cartas outorgadas na base: {{ $selectedIssuer->forais_count }} {{ $selectedIssuer->forais_count === 1 ? 'foral' : 'forais' }}
                        </div>

                        <div style="display: flex; gap: 10px; margin-top: 14px; justify-content: flex-end;">
                            <a href="{{ route('editor.emissores.edit', $selectedIssuer) }}" class="btn-gold-sm" style="text-decoration: none;">
                                EDITAR
                            </a>
                            <a href="{{ route('editor.emissores.delete', $selectedIssuer) }}" class="btn-crimson-sm" style="text-decoration: none;">
                                APAGAR
                            </a>
                        </div>
                    </div>
                @endif
            </section>
        </div>

        {{-- Histórico Recente das Minhas Edições --}}
        <section class="editor-card">
            <h2 class="history-title">HISTÓRICO RECENTE DAS MINHAS EDIÇÕES</h2>

            <div class="history-list">
                @forelse($minhasEdicoesLista as $item)
                    @php
                        $foiAtualizado = $item->edited_user_id !== null
                            || ($item->updated_at && $item->created_at && $item->updated_at->gt($item->created_at));
                        $nomesLocalidades = $item->localities->pluck('locality')->join(', ');
                    @endphp
                    <div class="edit-history-item">
                        <div class="edit-history-left">
                            @if($foiAtualizado)
                                <span class="badge-update">ATUALIZAÇÃO</span>
                            @else
                                <span class="badge-create">CRIAÇÃO</span>
                            @endif
                            <span>
                                {{ $item->title ?? 'Foral #' . $item->id }} -- {{ $item->year ?? 's/d' }}
                                @if($nomesLocalidades !== '')
                                    ({{ $nomesLocalidades }})
                                @endif
                            </span>
                        </div>
                        <span class="edit-history-time">{{ $item->updated_at?->format('d/m/Y H:i') ?? '—' }}</span>
                    </div>
                @empty
                    <div class="edit-history-item">
                        <div class="edit-history-left">
                            <span>Ainda não tens edições ou criações registadas.</span>
                        </div>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
