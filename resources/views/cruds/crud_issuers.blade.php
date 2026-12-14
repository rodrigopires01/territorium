@extends('layouts.main')

@section('content')
    @php
        $isDelete = $isDelete ?? false;
        $isEdit = isset($issuer) && !$isDelete;
        $tipologias = [
            'Condes de Portucale'   => 'Condes de Portucale',
            'Reis de Portugal'      => 'Reis de Portugal',
            'Ordens Militares'      => 'Ordens Militares',
            'Clero'                 => 'Clero',
            'Nobreza'               => 'Nobreza',
        ];
    @endphp

    <link rel="stylesheet" href="{{ asset('css/crud.css') }}" />

    <div class="area-wrap">
        <section class="crud-sheet-card">
            <h1 class="crud-sheet-title">
                {{ $isDelete ? 'APAGAR EMISSOR' : ($isEdit ? 'EDITAR EMISSOR' : 'ADICIONAR NOVO EMISSOR') }}
            </h1>
            <p class="crud-sheet-subtitle">
                {{ $isDelete
                    ? 'Atenção: apagar este emissor também removerá os forais associados.'
                    : 'Registe um novo outorgante (issuer) régio, eclesiástico, nobiliárquico ou de ordem militar:' }}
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

            <form method="POST" action="{{ $isDelete ? route('editor.emissores.destroy', $issuer) : ($isEdit ? route('editor.emissores.update', $issuer) : route('editor.emissores.store')) }}">
                @csrf
                @if($isDelete) @method('DELETE') @elseif($isEdit) @method('PUT') @endif

                <div class="crud-field">
                    <label for="issuer" class="crud-label">NOME DO EMISSOR / OUTORGANTE (ISSUER) *</label>
                    <input id="issuer" name="issuer" type="text" class="crud-input"
                           value="{{ old('issuer', $issuer->name ?? '') }}"
                           placeholder="Ex.: Ordem de Cristo / D. Afonso III" @disabled($isDelete) required />
                </div>

                <div class="crud-field">
                    <label for="issuer_type" class="crud-label">TIPOLOGIA DE OUTORGANTE *</label>
                    <select id="issuer_type" name="issuer_type" class="crud-select" @disabled($isDelete) required>
                        <option value="">Selecionar Tipo (Condes de Portucale / Reis de Portugal / Ordens Militares / Clero / Nobreza)</option>
                        @foreach($tipologias as $valorDb => $label)
                            <option value="{{ $valorDb }}" @selected(old('issuer_type', $issuer->type ?? '') === $valorDb)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="crud-form-actions">
                    <a href="{{ route('editor.page', isset($issuer) ? ['issuer_id' => $issuer->id] : []) }}" class="btn-crud-cancel">CANCELAR</a>
                    <button type="submit" class="{{ $isDelete ? 'btn-crud-submit-crimson' : 'btn-crud-submit-teal' }}">
                        {{ $isDelete ? 'CONFIRMAR ELIMINAÇÃO' : ($isEdit ? 'ATUALIZAR EMISSOR' : 'GUARDAR EMISSOR') }}
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
