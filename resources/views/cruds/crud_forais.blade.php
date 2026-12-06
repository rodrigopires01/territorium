@extends('layouts.main')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/crud.css') }}" />

    <div class="area-wrap">
        <section class="crud-sheet-card">
            <h1 class="crud-sheet-title">ADICIONAR NOVO FORAL</h1>
            <p class="crud-sheet-subtitle">
                Preencha os dados diplomáticos e geográficos da carta de foral:
            </p>

            {{-- Esqueleto visual: sem ligação real à BD nem rotas de guardar --}}
            <form method="POST" action="#">
                @csrf

                <div class="crud-field">
                    <label for="title" class="crud-label">TÍTULO / DESIGNAÇÃO DO FORAL (TITLE) *</label>
                    <input id="title" name="title" type="text" class="crud-input"
                           placeholder="Ex.: Foral de Montemor-o-Velho" />
                </div>

                <div class="crud-two-cols">
                    <div class="crud-field">
                        <label for="locality_id" class="crud-label">LOCALIDADE ASSOCIADA (NAME) *</label>
                        <select id="locality_id" name="locality_id" class="crud-select">
                            <option value="">Selecionar Localidade (scroll down)...</option>
                        </select>
                        <a href="{{ url('/crud_localities') }}" class="crud-helper-banner">
                            Não existe na lista? Criar Localidade primeiro →
                        </a>
                    </div>

                    <div class="crud-field">
                        <label for="issuer_id" class="crud-label">EMISSOR / OUTORGANTE (ISSUER) *</label>
                        <select id="issuer_id" name="issuer_id" class="crud-select">
                            <option value="">Selecionar Emissor (scroll down)...</option>
                        </select>
                        <a href="{{ url('/crud_issuers') }}" class="crud-helper-banner">
                            Não existe na lista? Criar Emissor primeiro →
                        </a>
                    </div>
                </div>

                <div class="crud-two-cols">
                    <div class="crud-field">
                        <label for="year" class="crud-label">ANO DE OUTORGA (YEAR) *</label>
                        <input id="year" name="year" type="text" class="crud-input"
                               placeholder="Ex.: 1212 (ou 1212-03-01)" />
                    </div>

                    <div class="crud-field">
                        <label for="source" class="crud-label">FONTE DOCUMENTAL</label>
                        <input id="source" name="source" type="text" class="crud-input"
                               placeholder="Ex.: ANTT, Chancelaria de D. Afonso II..." />
                    </div>
                </div>

                <div class="crud-field">
                    <label for="transcription" class="crud-label">TRANSCRIÇÃO</label>
                    <textarea id="transcription" name="transcription" rows="7" class="crud-textarea"
                              placeholder="Insira excerto diplomático ou termos relevantes para pesquisa..."></textarea>
                </div>

                <div class="crud-form-actions">
                    <a href="{{ route('editor.page') }}" class="btn-crud-cancel">CANCELAR</a>
                    <button type="submit" class="btn-crud-submit-crimson">GUARDAR FORAL</button>
                </div>
            </form>
        </section>
    </div>
@endsection
