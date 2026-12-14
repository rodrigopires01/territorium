@extends('layouts.main')

@section('content')
    @php
        $isDelete = $isDelete ?? false;
        $isEdit = isset($foral) && !$isDelete;

        $selectedLocalityIds = collect(
            old('locality_ids', isset($foral) ? $foral->localities->pluck('id')->all() : [])
        )->map(fn ($id) => (int) $id)->all();

        $selectedIssuerIds = collect(
            old('issuer_ids', isset($foral) ? $foral->issuers->pluck('id')->all() : [])
        )->map(fn ($id) => (int) $id)->all();
    @endphp
    @vite('resources/css/crud.css')

    <div class="crud-wrap">
        <section class="crud-sheet-card">
            <h1 class="crud-sheet-title">
                {{ $isDelete ? 'APAGAR FORAL' : ($isEdit ? 'EDITAR FORAL' : 'ADICIONAR NOVO FORAL') }}
            </h1>
            <p class="crud-sheet-subtitle">
                {{ $isDelete
                    ? 'Confirme os dados abaixo antes de remover definitivamente esta carta de foral:'
                    : 'Preencha os dados diplomáticos e geográficos da carta de foral (pode associar várias localidades e vários outorgantes):' }}
            </p>

            @if($errors->any())
                <div class="crud-feedback-err">
                    <ul>
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ $isDelete ? route('editor.forais.destroy', $foral) : ($isEdit ? route('editor.forais.update', $foral) : route('editor.forais.store')) }}">
                @csrf
                @if($isDelete) @method('DELETE') @elseif($isEdit) @method('PUT') @endif

                {{-- 1. Título --}}
                <div class="crud-field">
                    <label for="title" class="crud-label">DESIGNAÇÃO DO FORAL *</label>
                    <input id="title" name="title" type="text" class="crud-input"
                           value="{{ old('title', $foral->title ?? '') }}"
                           placeholder="Ex.: Foral de Montemor-o-Velho" @disabled($isDelete) required />
                </div>

                {{-- 2. Localidades Associadas (N:N) | Outorgantes (N:N) --}}
                <div class="crud-two-cols">
                    <div class="crud-field">
                        <div class="crud-label-row">
                            <span class="crud-label">LOCALIDADES ASSOCIADAS *</span>
                            <span id="countLocalities" class="crud-count-badge">{{ count($selectedLocalityIds) }} selecionada(s)</span>
                        </div>

                        <div class="crud-multi-box {{ $isDelete ? 'is-disabled' : '' }}" data-multi-box="locality_ids[]" data-counter="countLocalities">
                            @unless($isDelete)
                                <input type="text" class="crud-multi-search" placeholder="Filtrar localidades..." aria-label="Filtrar localidades" />
                            @endunless
                            <div class="crud-multi-list">
                                @forelse($localidades as $loc)
                                    <label class="crud-multi-item" data-search-text="{{ mb_strtolower($loc->locality . ' ' . $loc->current_district) }}">
                                        <input type="checkbox"
                                               name="locality_ids[]"
                                               value="{{ $loc->id }}"
                                            @checked(in_array($loc->id, $selectedLocalityIds, true))
                                            @disabled($isDelete) />
                                        <span>{{ $loc->locality }} ({{ $loc->current_district }})</span>
                                    </label>
                                @empty
                                    <div class="crud-multi-empty">Nenhuma localidade registada.</div>
                                @endforelse
                            </div>
                        </div>

                        @unless($isDelete)
                            <a href="{{ route('editor.localidades.create') }}" class="crud-helper-banner">
                                Não existe na lista? Criar Localidade primeiro →
                            </a>
                        @endunless
                    </div>

                    <div class="crud-field">
                        <div class="crud-label-row">
                            <span class="crud-label">OUTORGANTES *</span>
                            <span id="countIssuers" class="crud-count-badge">{{ count($selectedIssuerIds) }} selecionado(s)</span>
                        </div>

                        <div class="crud-multi-box {{ $isDelete ? 'is-disabled' : '' }}" data-multi-box="issuer_ids[]" data-counter="countIssuers">
                            @unless($isDelete)
                                <input type="text" class="crud-multi-search" placeholder="Filtrar outorgantes..." aria-label="Filtrar outorgantes" />
                            @endunless
                            <div class="crud-multi-list">
                                @forelse($emissores as $em)
                                    <label class="crud-multi-item" data-search-text="{{ mb_strtolower($em->name . ' ' . $em->type) }}">
                                        <input type="checkbox"
                                               name="issuer_ids[]"
                                               value="{{ $em->id }}"
                                            @checked(in_array($em->id, $selectedIssuerIds, true))
                                            @disabled($isDelete) />
                                        <span>{{ $em->name }} ({{ $em->type }})</span>
                                    </label>
                                @empty
                                    <div class="crud-multi-empty">Nenhum emissor registado.</div>
                                @endforelse
                            </div>
                        </div>

                        @unless($isDelete)
                            <a href="{{ route('editor.emissores.create') }}" class="crud-helper-banner">
                                Não existe na lista? Criar Emissor primeiro →
                            </a>
                        @endunless
                    </div>
                </div>

                {{-- 3. Data | Ano --}}
                <div class="crud-two-cols">
                    <div class="crud-field">
                        <label for="date" class="crud-label">DATA</label>
                        <input id="date" name="date" type="text" class="crud-input"
                               value="{{ old('date', $foral->date ?? '') }}"
                               placeholder="Ex.: 1212-03-01 ou Era de 1250" @disabled($isDelete) />
                    </div>

                    <div class="crud-field">
                        <label for="year" class="crud-label">ANO *</label>
                        <input id="year" name="year" type="number" class="crud-input"
                               value="{{ old('year', $foral->year ?? '') }}"
                               placeholder="Ex.: 1212" @disabled($isDelete) required />
                    </div>
                </div>

                {{-- 4. Fonte | Volume --}}
                <div class="crud-two-cols">
                    <div class="crud-field">
                        <label for="source" class="crud-label">FONTE DOCUMENTAL</label>
                        <input id="source" name="source" type="text" class="crud-input"
                               value="{{ old('source', $foral->source ?? '') }}"
                               placeholder="Ex.: PMH - Leges et Consuetudines / ANTT..." @disabled($isDelete) />
                    </div>

                    <div class="crud-field">
                        <label for="volume" class="crud-label">VOLUME</label>
                        <input id="volume" name="volume" type="number" class="crud-input"
                               value="{{ old('volume', $foral->volume ?? '') }}"
                               placeholder="Ex.: 1" @disabled($isDelete) />
                    </div>
                </div>

                {{-- 5. Item | Página --}}
                <div class="crud-two-cols">
                    <div class="crud-field">
                        <label for="item" class="crud-label">ITEM</label>
                        <input id="item" name="item" type="number" class="crud-input"
                               value="{{ old('item', $foral->item ?? '') }}"
                               placeholder="Ex.: 45" @disabled($isDelete) />
                    </div>

                    <div class="crud-field">
                        <label for="page" class="crud-label">PÁGINA</label>
                        <input id="page" name="page" type="number" class="crud-input"
                               value="{{ old('page', $foral->page ?? '') }}"
                               placeholder="Ex.: 512" @disabled($isDelete) />
                    </div>
                </div>

                {{-- Metadados complementares de edição e diplomática --}}
                <div class="crud-two-cols">
                    <div class="crud-field">
                        <label for="ini_page" class="crud-label">PÁGINA INICIAL</label>
                        <input id="ini_page" name="ini_page" type="number" class="crud-input"
                               value="{{ old('ini_page', $foral->ini_page ?? '') }}"
                               placeholder="Ex.: 512" @disabled($isDelete) />
                    </div>

                    <div class="crud-field">
                        <label for="end_page" class="crud-label">PÁGINA FINAL</label>
                        <input id="end_page" name="end_page" type="number" class="crud-input"
                               value="{{ old('end_page', $foral->end_page ?? '') }}"
                               placeholder="Ex.: 515" @disabled($isDelete) />
                    </div>
                </div>

                <div class="crud-two-cols">
                    <div class="crud-field">
                        <label for="diploma_family" class="crud-label">FAMÍLIA DE DIPLOMA</label>
                        <input id="diploma_family" name="diploma_family" type="text" class="crud-input"
                               value="{{ old('diploma_family', $foral->diploma_family ?? '') }}"
                               placeholder="Ex.: Família de Évora / Ávila" @disabled($isDelete) />
                    </div>

                    <div class="crud-field">
                        <label for="handwritten_source" class="crud-label">FONTE MANUSCRITA</label>
                        <input id="handwritten_source" name="handwritten_source" type="text" class="crud-input"
                               value="{{ old('handwritten_source', $foral->handwritten_source ?? '') }}"
                               placeholder="Ex.: Livro 1 de Doações, fl. 12v" @disabled($isDelete) />
                    </div>
                </div>

                {{-- 6. Notas --}}
                <div class="crud-field">
                    <label for="notes" class="crud-label">NOTAS</label>
                    <textarea id="notes" name="notes" rows="3" class="crud-textarea"
                              placeholder="Observações historiográficas ou notas de validação..." @disabled($isDelete)>{{ old('notes', $foral->notes ?? '') }}</textarea>
                </div>

                {{-- 7. Resumo --}}
                <div class="crud-field">
                    <label for="summary" class="crud-label">RESUMO</label>
                    <textarea id="summary" name="summary" rows="3" class="crud-textarea"
                              placeholder="Síntese do conteúdo jurídico e histórico do foral..." @disabled($isDelete)>{{ old('summary', $foral->summary ?? '') }}</textarea>
                </div>

                {{-- 8. Transcrição --}}
                <div class="crud-field">
                    <label for="transcription" class="crud-label">TRANSCRIÇÃO</label>
                    <textarea id="transcription" name="transcription" rows="7" class="crud-textarea"
                              placeholder="Insira excerto diplomático ou termos relevantes para pesquisa..." @disabled($isDelete)>{{ old('transcription', $foral->transcription ?? '') }}</textarea>
                </div>

                <div class="crud-form-actions">
                    <a href="{{ route('editor.page', isset($foral) ? ['foral_id' => $foral->id] : []) }}" class="btn-crud-cancel">CANCELAR</a>
                    <button type="submit" class="btn-crud-submit-crimson">
                        {{ $isDelete ? 'CONFIRMAR ELIMINAÇÃO' : ($isEdit ? 'ATUALIZAR FORAL' : 'GUARDAR FORAL') }}
                    </button>
                </div>
            </form>
        </section>
    </div>

    <script>
        document.querySelectorAll('[data-multi-box]').forEach((box) => {
            const searchInput = box.querySelector('.crud-multi-search');
            const items = [...box.querySelectorAll('.crud-multi-item')];
            const counterEl = document.getElementById(box.dataset.counter);

            const atualizarContador = () => {
                if (!counterEl) return;
                const total = box.querySelectorAll('input[type="checkbox"]:checked').length;
                const sufixo = box.dataset.counter === 'countLocalities' ? 'selecionada(s)' : 'selecionado(s)';
                counterEl.textContent = `${total} ${sufixo}`;
            };

            box.addEventListener('change', (e) => {
                if (e.target.matches('input[type="checkbox"]')) {
                    atualizarContador();
                }
            });

            if (searchInput) {
                searchInput.addEventListener('input', () => {
                    const termo = searchInput.value.toLowerCase().trim();
                    items.forEach((item) => {
                        const texto = item.dataset.searchText || '';
                        item.style.display = texto.includes(termo) ? '' : 'none';
                    });
                });
            }
        });
    </script>
@endsection
