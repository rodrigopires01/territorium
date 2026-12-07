@extends('layouts.main')

@section('content')
    @php
        $tipologias = [
            'Rei',
            'Ordens Militares',
            'Clero',
            'Nobreza',
        ];
    @endphp

    <link rel="stylesheet" href="{{ asset('css/crud.css') }}" />

    <div class="area-wrap">
        <section class="crud-sheet-card">
            <h1 class="crud-sheet-title">ADICIONAR NOVO EMISSOR</h1>
            <p class="crud-sheet-subtitle">
                Registe um novo outorgante (issuer) régio, eclesiástico, nobiliárquico ou de ordem militar:
            </p>

            {{-- Esqueleto visual: sem ligação real à BD nem rotas de guardar --}}
            <form method="POST" action="#">
                @csrf

                <div class="crud-field">
                    <label for="issuer" class="crud-label">NOME DO EMISSOR / OUTORGANTE (ISSUER) *</label>
                    <input id="issuer" name="issuer" type="text" class="crud-input"
                           placeholder="Ex.: Ordem de Cristo / D. Afonso III" />
                </div>

                <div class="crud-field">
                    <label for="issuer_type" class="crud-label">TIPOLOGIA DE OUTORGANTE *</label>
                    <select id="issuer_type" name="issuer_type" class="crud-select">
                        <option value="">Selecionar Tipo (Rei / Ordens Militares / Clero / Nobreza)</option>
                        @foreach($tipologias as $tipo)
                            <option value="{{ $tipo }}">{{ $tipo }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="crud-field">
                    <label for="description" class="crud-label">PERÍODO DE ATUAÇÃO / BIOGRAFIA BREVE</label>
                    <textarea id="description" name="description" rows="6" class="crud-textarea"></textarea>
                </div>

                <div class="crud-form-actions">
                    <a href="{{ route('editor.page') }}" class="btn-crud-cancel">CANCELAR</a>
                    <button type="submit" class="btn-crud-submit-teal">GUARDAR EMISSOR</button>
                </div>
            </form>
        </section>
    </div>
@endsection
