@extends('layouts.main')

@section('content')
    <link href="https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.css" rel="stylesheet" />
    @vite('resources/css/map.css')

    <div class="builder-wrap">
        <div class="builder-header">
            <h1>GERADOR DE MAPAS HISTÓRICOS</h1>
            <p>Configure os filtros à esquerda e passe o rato sobre os pontos para consultar o foral.</p>
        </div>

        <div class="builder-grid">
            <!-- COLUNA 1: FILTROS -->
            <aside class="panel">
                <div class="panel-title">FILTROS DO MAPA</div>

                <div class="filter-block">
                    <span class="filter-label">1. OUTORGANTE — TIPO (Múltipla Escolha)</span>
                    <div id="listaTiposOutorgante" class="check-list two-cols"></div>
                </div>

                <div class="filter-block">
                    <span class="filter-label">2. OUTORGANTE — NOME (Exclusivo com TIPO)</span>
                    <div id="ddOutorganteNome" class="multi-dd">
                        <button type="button" id="btnDdOutorganteNome" class="multi-dd-btn">
                            <span id="txtDdOutorganteNome">Todos</span>
                            <span>▾</span>
                        </button>
                        <div id="menuDdOutorganteNome" class="multi-dd-menu"></div>
                    </div>
                </div>

                <div class="filter-block">
                    <span class="filter-label">3. DISTRITOS ATUAIS (Exclusivo com Município)</span>
                    <div id="listaDistritos" class="grid grid-cols-2 max-[650px]:grid-cols-1 gap-y-[6px] gap-x-[10px] text-[12.5px]"></div>
                    <label class="mt-2.5 pt-2.5 border-t border-solid border-territorium-border flex items-center gap-[6px] text-[12.5px] leading-[1.25] text-territorium-ink cursor-pointer">
                        <input type="checkbox" id="incluirEspanha" class="cursor-pointer accent-territorium-teal" />
                        <span>Incluir distritos atualmente em Espanha</span>
                    </label>
                </div>

                <div class="filter-block">
                    <span class="filter-label">4. MUNICÍPIOS ATUAIS (Exclusivo com Distritos)</span>
                    <div id="ddMunicipio" class="multi-dd">
                        <button type="button" id="btnDdMunicipio" class="multi-dd-btn">
                            <span id="txtDdMunicipio">Todos</span>
                            <span>▾</span>
                        </button>
                        <div id="menuDdMunicipio" class="multi-dd-menu"></div>
                    </div>
                </div>

                <div class="filter-block">
                    <span class="filter-label">5. PERÍODO CRONOLÓGICO</span>
                    <div class="year-row">
                        <input type="number" id="anoInicial" class="field-input" placeholder="1150" />
                        <span>–</span>
                        <input type="number" id="anoFinal" class="field-input" placeholder="1520" />
                    </div>
                </div>

                <div class="filter-block">
                    <span class="filter-label">6. FORAIS (Exclusivo com as opções anteriores)</span>
                    <div id="ddNomeForal" class="multi-dd">
                        <button type="button" id="btnDdNomeForal" class="multi-dd-btn">
                            <span id="txtDdNomeForal">Todos</span>
                            <span>▾</span>
                        </button>
                        <div id="menuDdNomeForal" class="multi-dd-menu"></div>
                    </div>
                </div>

                <div class="filter-block">
                    <label for="filtroPalavras" class="filter-label">7. CONTENDO AS PALAVRAS</label>
                    <input type="text" id="filtroPalavras" class="field-input" placeholder='Ex.: "fossado", "relego"...' />
                </div>

                <div class="filter-block">
                    <label class="check-item text-[13px]">
                        <input type="checkbox" id="numerarPontos" />
                        <span>Numerar pontos de ocorrência</span>
                    </label>
                </div>

                <button type="button" id="btnLimparFiltros" class="btn-clear-filters">LIMPAR FILTROS</button>
                <div id="contadorFiltros" class="filter-occurrences-count">0 OCORRÊNCIAS ENCONTRADAS</div>
            </aside>

            <!-- COLUNA 2: MAPA VERTICAL + EXPORTAÇÃO -->
            <div class="map-card">
                <div class="map-viewport">
                    <div class="north-arrow" aria-label="Norte">
                        <span>N</span>
                        <svg viewBox="0 0 24 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2L21 26L12 20L3 26L12 2Z" fill="#2B2523"/>
                        </svg>
                    </div>

                    <div id="foralHoverCard" class="foral-hover-card"></div>
                    <div id="map"></div>

                    <div class="map-brand-stamp" aria-hidden="true">
                        <img src="{{ asset('assets/territorium_logo.png') }}" alt="Territorium" class="map-brand-logo" onerror="this.style.display='none'">
                        <span class="map-brand-name">TERRITORIUM</span>
                    </div>
                </div>

                <div class="export-card">
                    <div class="export-card-title">EXPORTAR RESULTADOS</div>
                    <p class="export-card-desc">
                        Exporte o mapa ou a tabela de dados gerados pelos filtros selecionados:
                    </p>

                    <div class="export-grid">
                        <div class="export-group">
                            <span class="export-group-label">MAPA (PNG / SVG)</span>
                            <div class="export-btn-row">
                                <button type="button" id="btnExportPngColor" class="btn-export-pill">
                                    PNG · CORES
                                </button>
                                <button type="button" id="btnExportPngBw" class="btn-export-pill">
                                    PNG · PRETO E BRANCO
                                </button>
                                <button type="button" id="btnExportSvg" class="btn-export-pill">
                                    SVG
                                </button>
                            </div>
                        </div>

                        <div class="export-group">
                            <span class="export-group-label">TABELA DE DADOS</span>
                            <div class="export-btn-row">
                                <button type="button" id="btnExportCsv" class="btn-export-pill">
                                    CSV
                                </button>
                                <button type="button" id="btnExportXls" class="btn-export-pill">
                                    XLS
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- COLUNA 3: LEGENDA -->
            <section class="legend-panel">
                <div id="colorLegendBox" class="color-legend-box" style="display: none;">
                    <div id="colorLegendTitle" class="color-legend-title">LEGENDA DE CORES</div>
                    <ul id="listaCoresLegenda" class="color-legend-list"></ul>
                </div>

                <div class="legend-top">
                    <div class="legend-count" id="contadorLegenda">LISTA DE OCORRÊNCIAS</div>
                </div>
                <ul id="listaLegenda" class="legend-list"></ul>
            </section>
        </div>
    </div>

    <script>
        window.MAP_CONFIG = {
            csrfToken: "{{ csrf_token() }}",
            urls: {
                distritos: "/data/districts_iberia.geojson",
                municipios: "/data/municipalities_iberia.geojson",
                riosPrincipais: "/data/main_rivers_iberia.geojson",
                riosSecundarios: "/data/secondary_rivers_iberia.geojson",
                forais: "{{ route('api.forais') }}",
                registarDownload: "/downloads"
            }
        };
    </script>

    <script src="https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.js"></script>
    <script src="{{ asset('js/create_map.js') }}"></script>
    <script src="{{ asset('js/map_downloads.js') }}"></script>
@endsection
