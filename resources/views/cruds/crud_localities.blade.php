@extends('layouts.main')

@section('content')
    @php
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
            <h1 class="crud-sheet-title">ADICIONAR NOVA LOCALIDADE</h1>
            <p class="crud-sheet-subtitle">
                Defina a designação atual (name), o distrito e as coordenadas geográficas (WGS 84):
            </p>

            {{-- Esqueleto visual: sem ligação real à BD nem rotas de guardar --}}
            <form method="POST" action="#">
                @csrf

                <div class="crud-field">
                    <label for="name" class="crud-label">NOME DA LOCALIDADE (NAME) *</label>
                    <input id="name" name="name" type="text" class="crud-input"
                           placeholder="Ex.: Montemor-o-Velho" />
                </div>

                <div class="crud-field">
                    <label for="current_district" class="crud-label">DISTRITO ATUAL *</label>
                    <select id="current_district" name="current_district" class="crud-select">
                        <option value="">Selecionar Distrito (Coimbra, Évora, Braga...)</option>
                        @foreach($distritos as $distrito)
                            <option value="{{ $distrito }}">{{ $distrito }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="crud-two-cols">
                    <div class="crud-field">
                        <label for="lat" class="crud-label">LATITUDE (DECIMAL) *</label>
                        <input id="lat" name="lat" type="text" class="crud-input"
                               placeholder="Ex.: 40.1758" />
                    </div>

                    <div class="crud-field">
                        <label for="lon" class="crud-label">LONGITUDE (DECIMAL) *</label>
                        <input id="lon" name="lon" type="text" class="crud-input"
                               placeholder="Ex.: -8.6836" />
                    </div>
                </div>

                <div class="crud-field">
                    <label for="notes" class="crud-label">NOTAS TOPONÍMICAS / HISTÓRICAS</label>
                    <textarea id="notes" name="notes" rows="6" class="crud-textarea"></textarea>
                </div>

                <div class="crud-form-actions">
                    <a href="{{ route('editor.page') }}" class="btn-crud-cancel">CANCELAR</a>
                    <button type="submit" class="btn-crud-submit-amber">GUARDAR LOCALIDADE</button>
                </div>
            </form>
        </section>
    </div>
@endsection
