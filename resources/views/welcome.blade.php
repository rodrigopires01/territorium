@extends('layouts.main')

@section('content')
    <div class="home-grid">
        <div class="esquerda">
            <h1>MAPEAMENTO DE FORAIS MEDIEVAIS PORTUGUESES</h1>

            <p class="subtitulo">Plataforma de Humanidades Digitais para geração de mapas históricos e consulta de dados.</p>

            <div class="cards">
                <div class="card">
                    <strong>{{ number_format($totalForais ?? 0, 0, ',', '.') }}</strong>
                    <span>FORAIS<br>GEORREFERENCIADOS</span>
                </div>
                <div class="card">
                    <strong>{{ number_format($totalLocalidades ?? 0, 0, ',', '.') }}</strong>
                    <span>LOCALIDADES<br>MAPEADAS</span>
                </div>
                <div class="card">
                    <strong>{{ number_format($totalEmissores ?? 0, 0, ',', '.') }}</strong>
                    <span>OUTORGANTES<br>REGIÕES &amp; ORDENS</span>
                </div>
                <div class="card">
                    <strong>{{ number_format($totalMapas ?? 0, 0, ',', '.') }}</strong>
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
            <div id="mapa" class="hero-carousel" aria-label="Galeria de mapas históricos">
                @for($i = 1; $i <= 4; $i++)
                    @php
                        $delay = ($i - 1) * 4 - 0.8;
                    @endphp
                    <img
                        src="{{ asset("assets/carrossel_{$i}.webp") }}"
                        alt="Mapa histórico Territorium {{ $i }}"
                        class="hero-carousel-slide"
                        style="animation-delay: {{ $delay }}s;"
                    />
                @endfor

                <div class="hero-carousel-dots" aria-hidden="true">
                    @for($i = 1; $i <= 4; $i++)
                        @php
                            $delay = ($i - 1) * 4 - 0.8;
                        @endphp
                        <span class="hero-carousel-dot" style="animation-delay: {{ $delay }}s;"></span>
                    @endfor
                </div>
            </div>
        </div>
    </div>
@endsection
