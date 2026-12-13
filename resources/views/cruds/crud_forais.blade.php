@extends('layouts.main')

@section('content')
    @php
        $isDelete = $isDelete ?? false;
        $isEdit = isset($foral) && !$isDelete;
    @endphp
    <link rel="stylesheet" href="{{ asset('css/crud.css') }}" />

    <div class="area-wrap">
        <section class="crud-sheet-card">
            <h1 class="crud-sheet-title">
                {{ $isDelete ? 'APAGAR FORAL' : ($isEdit ? 'EDITAR FORAL' : 'ADICIONAR NOVO FORAL') }}
            </h1>
            <p class="crud-sheet-subtitle">
                {{ $isDelete
                    ? 'Confirme os dados abaixo antes de remover definitivamente esta carta de foral:'
                    : 'Preencha os dados diplomáticos e geográficos da carta de foral:' }}
            </p>

            @if($errors->any())
                <div class="admin-feedback-err" style="margin-bottom: 1rem; color: #8b1e24;">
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

                <div class="crud-field">
                    <label for="title" class="crud-label">TÍTULO / DESIGNAÇÃO DO FORAL (TITLE) *</label>
                    <input id="title" name="title" type="text" class="crud-input"
                           value="{{ old('title', $foral->title ?? '') }}"
                           placeholder="Ex.: Foral de Montemor-o-Velho" @disabled($isDelete) required />
                </div>

                <div class="crud-two-cols">
                    <div class="crud-field">
                        <label for="locality_id" class="crud-label">LOCALIDADE ASSOCIADA (NAME) *</label>
                        <select id="locality_id" name="locality_id" class="crud-select" @disabled($isDelete) required>
                            <option value="">Selecionar Localidade (scroll down)...</option>
                            @foreach($localidades as $loc)
                                <option value="{{ $loc->id }}" @selected((int) old('locality_id', $foral->locality_id ?? 0) === $loc->id)>
                                    {{ $loc->locality }} ({{ $loc->current_district }})
                                </option>
                            @endforeach
                        </select>
                        @unless($isDelete)
                            <a href="{{ route('editor.localidades.create') }}" class="crud-helper-banner">
                                Não existe na lista? Criar Localidade primeiro →
                            </a>
                        @endunless
                    </div>

                    <div class="crud-field">
                        <label for="issuer_id" class="crud-label">EMISSOR / OUTORGANTE (ISSUER) *</label>
                        <select id="issuer_id" name="issuer_id" class="crud-select" @disabled($isDelete) required>
                            <option value="">Selecionar Emissor (scroll down)...</option>
                            @foreach($emissores as $em)
                                <option value="{{ $em->id }}" @selected((int) old('issuer_id', $foral->issuer_id ?? 0) === $em->id)>
                                    {{ $em->name }} ({{ $em->type }})
                                </option>
                            @endforeach
                        </select>
                        @unless($isDelete)
                            <a href="{{ route('editor.emissores.create') }}" class="crud-helper-banner">
                                Não existe na lista? Criar Emissor primeiro →
                            </a>
                        @endunless
                    </div>
                </div>

                <div class="crud-two-cols">
                    <div class="crud-field">
                        <label for="year" class="crud-label">ANO DE OUTORGA (YEAR) *</label>
                        <input id="year" name="year" type="text" class="crud-input"
                               value="{{ old('year', $foral->year ?? '') }}"
                               placeholder="Ex.: 1212 (ou 1212-03-01)" @disabled($isDelete) required />
                    </div>

                    <div class="crud-field">
                        <label for="source" class="crud-label">FONTE DOCUMENTAL</label>
                        <input id="source" name="source" type="text" class="crud-input"
                               value="{{ old('source', $foral->source ?? '') }}"
                               placeholder="Ex.: ANTT, Chancelaria de D. Afonso II..." @disabled($isDelete) />
                    </div>
                </div>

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
@endsection
