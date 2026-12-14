@extends('layouts.main')

@section('content')
    @php
        $isDelete = $isDelete ?? false;
        $isEdit = isset($locality) && !$isDelete;
        $distritos = [
            'Aveiro', 'Beja', 'Braga', 'Bragança', 'Castelo Branco',
            'Coimbra', 'Évora', 'Faro', 'Guarda', 'Leiria',
            'Lisboa', 'Portalegre', 'Porto', 'Santarém', 'Setúbal',
            'Viana do Castelo', 'Vila Real', 'Viseu',
            'Região Autónoma dos Açores', 'Região Autónoma da Madeira',
        ];
    @endphp

    <link rel="stylesheet" href="{{ asset('css/crud.css') }}" />

    <div class="area-wrap">
        <section class="crud-sheet-card">
            <h1 class="crud-sheet-title">
                {{ $isDelete ? 'APAGAR LOCALIDADE' : ($isEdit ? 'EDITAR LOCALIDADE' : 'ADICIONAR NOVA LOCALIDADE') }}
            </h1>
            <p class="crud-sheet-subtitle">
                {{ $isDelete
                    ? 'Atenção: apagar esta localidade também removerá os forais associados.'
                    : 'Defina a designação atual (name), o distrito e as coordenadas geográficas (WGS 84):' }}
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

            <form method="POST" action="{{ $isDelete ? route('editor.localidades.destroy', $locality) : ($isEdit ? route('editor.localidades.update', $locality) : route('editor.localidades.store')) }}">
                @csrf
                @if($isDelete) @method('DELETE') @elseif($isEdit) @method('PUT') @endif

                <div class="crud-field">
                    <label for="name" class="crud-label">NOME DA LOCALIDADE *</label>
                    <input id="name" name="name" type="text" class="crud-input"
                           value="{{ old('name', $locality->locality ?? '') }}"
                           placeholder="Ex.: Montemor-o-Velho" @disabled($isDelete) required />
                </div>

                <div class="crud-two-cols">
                    <div class="crud-field">
                        <label for="current_municipality" class="crud-label">CONCELHO ATUAL</label>
                        <input id="current_municipality" name="current_municipality" type="text" class="crud-input"
                               value="{{ old('current_municipality', $locality->current_municipality ?? '') }}"
                               placeholder="Ex.: Montemor-o-Velho" @disabled($isDelete) />
                    </div>

                    <div class="crud-field">
                        <label for="current_district" class="crud-label">DISTRITO ATUAL *</label>
                        <select id="current_district" name="current_district" class="crud-select" @disabled($isDelete) required>
                            <option value="">Selecionar Distrito (Coimbra, Évora, Braga...)</option>
                            @foreach($distritos as $distrito)
                                <option value="{{ $distrito }}" @selected(old('current_district', $locality->current_district ?? '') === $distrito)>
                                    {{ $distrito }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="crud-two-cols">
                    <div class="crud-field">
                        <label for="lat" class="crud-label">LATITUDE (DECIMAL) *</label>
                        <input id="lat" name="lat" type="text" class="crud-input"
                               value="{{ old('lat', $locality->latitude ?? '') }}"
                               placeholder="Ex.: 40.1758" @disabled($isDelete) required />
                    </div>

                    <div class="crud-field">
                        <label for="lon" class="crud-label">LONGITUDE (DECIMAL) *</label>
                        <input id="lon" name="lon" type="text" class="crud-input"
                               value="{{ old('lon', $locality->longitude ?? '') }}"
                               placeholder="Ex.: -8.6836" @disabled($isDelete) required />
                    </div>
                </div>

                <div class="crud-form-actions">
                    <a href="{{ route('editor.page', isset($locality) ? ['locality_id' => $locality->id] : []) }}" class="btn-crud-cancel">CANCELAR</a>
                    <button type="submit" class="{{ $isDelete ? 'btn-crud-submit-crimson' : 'btn-crud-submit-amber' }}">
                        {{ $isDelete ? 'CONFIRMAR ELIMINAÇÃO' : ($isEdit ? 'ATUALIZAR LOCALIDADE' : 'GUARDAR LOCALIDADE') }}
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
