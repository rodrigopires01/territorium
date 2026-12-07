@extends('layouts.main')

@section('content')
    <div class="home-grid">
        <div class="esquerda">
            <h1>MAPEAMENTO DE FORAIS MEDIEVAIS PORTUGUESES</h1>

            <p class="subtitulo">Plataforma de Humanidades Digitais para geração de mapas históricos e consulta de dados.</p>

            <div class="cards">
                <div class="card">
                    <strong>428</strong>
                    <span>FORAIS<br>GEORREFERENCIADOS</span>
                </div>
                <div class="card">
                    <strong>312</strong>
                    <span>LOCALIDADES<br>MAPEADAS</span>
                </div>
                <div class="card">
                    <strong>46</strong>
                    <span>OUTORGANTES<br>REGIÕES &amp; ORDENS</span>
                </div>
                <div class="card">
                    <strong>1.240</strong>
                    <span>MAPAS GERADOS</span>
                </div>
            </div>

            @auth
                <a href="{{ url('/create_map') }}" class="btn-cta">CRIAR MAPA</a>
            @else
                <a href="{{ url('/login') }}" class="btn-cta">CRIAR MAPA</a>
            @endauth

        </div>

        <div class="direita">
            <div id="mapa" class="mapa-placeholder">
                Espaço reservado para o mapa interativo
            </div>
        </div>
    </div>
@endsection
